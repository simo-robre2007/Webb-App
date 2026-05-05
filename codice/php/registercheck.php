<?php
include('../conf/db_config.php');

function isEmailIstituto($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) 
        && str_ends_with($email, '@itiscuneo.edu.it');
}

function genToken($conn) {
    $token = bin2hex(random_bytes(5));

    $stmt = $conn->prepare("SELECT * FROM utenti WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!isset($row)) {
        return $token;
    } else {
        return genToken($conn);
    }
}

// Controllo se l'username esiste già
$stmt = $conn->prepare("SELECT * FROM utenti WHERE email = ?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc(); 

if(isset($row)){
    header("Location: ./register.php?msg=errRegister");
} else {

    if (!isEmailIstituto($_POST['email'])) {
        header("Location: ./register.php?msg=errEmail");
        exit();
    }
    $email = $_POST['email'];
    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = genToken($conn);
    $stmt_insert = $conn->prepare("INSERT INTO utenti (username, nome, cognome, email, password, nome_scuola, anno_scuola, indirizzo, token, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    $stmt_insert->bind_param("sssssssss", $_POST['user'], $_POST['nome'], $_POST['cognome'], $_POST['email'], $hashed_password, $_POST['nome_scuola'], $_POST['anno_scuola'], $_POST['indirizzo'], $token);
    
    session_start();
    $_SESSION['email_da_verificare'] = $email;

    if($stmt_insert->execute()){
        $soggetto = "Conferma la tua registrazione";
        $messaggio = "Il codice per la conferma del tuo account è : ".$token ;

        mail($email, $soggetto, $messaggio, "From: no-reply@itiscuneo.edu.it");
        
        header("Location: ../verify.php?msg=controllaEmail");
    } else {
        header("Location: ./register.php?msg=errRegister");
    }
    
    $stmt_insert->close();
}

$stmt->close();
$conn->close();
?>
