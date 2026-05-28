<?php
include('../conf/db_config.php');

// IP reale dell'utente (su Railway è dietro proxy → uso X-Forwarded-For)
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ip = trim(explode(',', $ip)[0]);  // X-Forwarded-For può avere più IP separati da virgola

// 🔒 RATE LIMITING: massimo 5 tentativi falliti negli ultimi 5 minuti per IP
$check = $conn->prepare("SELECT COUNT(*) AS n FROM login_tentativi WHERE ip = ? AND momento > (NOW() - INTERVAL 5 MINUTE)");
$check->bind_param("s", $ip);
$check->execute();
$n_tentativi = (int)$check->get_result()->fetch_assoc()['n'];
$check->close();

if ($n_tentativi >= 5) {
    header("Location: ../../index.php?msg=troppiTentativi");
    exit();
}

// Verifica credenziali
$stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ?");
$stmt->bind_param("s", $_POST['user']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && password_verify($_POST['password'], $row['password'])) {
    // CONTROLLO SE VERIFICATO
    if ($row['status'] == 0) {
        session_start();
        $_SESSION['email_da_verificare'] = $row['email'];
        header("Location: ../verify.php?msg=nonVerificato");
        exit();
    }

    // Login riuscito: pulisco i tentativi falliti di questo IP
    $clean = $conn->prepare("DELETE FROM login_tentativi WHERE ip = ?");
    $clean->bind_param("s", $ip);
    $clean->execute();
    $clean->close();

    session_start();
    // 🔒 Anti session-fixation: rigenero l'ID di sessione al login
    session_regenerate_id(true);

    $_SESSION['login'] = 'ok';
    $_SESSION['id_utente'] = $row['id_utente'];
    $_SESSION['nome'] = $row['nome'];
    $_SESSION['username'] = $row["username"];
    $_SESSION['email'] = $row["email"];

    header("Location: ../home.php");
    exit();
} else {
    // Login fallito: registro il tentativo (per il rate limiting)
    $log = $conn->prepare("INSERT INTO login_tentativi (ip, momento) VALUES (?, NOW())");
    $log->bind_param("s", $ip);
    $log->execute();
    $log->close();

    header("Location: ../../index.php?msg=errlogin");
    exit();
}
?>
