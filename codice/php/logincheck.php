<?php
include('../conf/db_config.php');

$stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ?");
$stmt->bind_param("s", $_POST['user']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if($row && password_verify($_POST['password'], $row['password'])){
    // CONTROLLO SE VERIFICATO
    if($row['status'] == 0) {
        session_start();
        $_SESSION['email_da_verificare'] = $row['email'];
        header("Location: ../verify.php?msg=nonVerificato");
        exit();
    }

    session_start();
    // 🔒 Anti session-fixation: rigenero l'ID di sessione al login,
    //    cosi' un eventuale ID rubato prima del login diventa inutile
    session_regenerate_id(true);

    $_SESSION['login'] = 'ok';
    $_SESSION['id_utente'] = $row['id_utente'];
    $_SESSION['nome'] = $row['nome'];
    $_SESSION['username'] = $row["username"];
    $_SESSION['email'] = $row["email"];

    header("Location: ../home.php");
    exit();
} else {
    header("Location: ../../index.php?msg=errlogin");
    exit();
}
$conn->close();
?>