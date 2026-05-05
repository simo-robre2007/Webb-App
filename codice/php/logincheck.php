<?php
include('../conf/db_config.php');

// Cerco l'utente solo per username (la password la verifico dopo con password_verify)
$stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ?");
$stmt->bind_param("s", $_POST['user']);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Login OK solo se l'utente esiste E la password corrisponde all'hash salvato
if($row && password_verify($_POST['password'], $row['password'])){
    session_start();

    $_SESSION['login'] = 'ok';
    $_SESSION['id_utente'] = $row['id_utente'];
    $_SESSION['nome'] = $row['nome'];
    $_SESSION['username'] = $row["username"];
    $_SESSION['cognome'] = $row["cognome"];
    $_SESSION['email'] = $row["email"];
    $_SESSION['nome_scuola'] = $row["nome_scuola"];
    $_SESSION['anno_scuola'] = $row["anno_scuola"];
    $_SESSION['token'] = $row["token"];
    $_SESSION['status'] = $row["status"];

    header("Location: ../home.php");

    //echo "<div>benvenuto ".$row['nome']."</div>";
}else{
    header("Location: ../../index.php?msg=errlogin");

    //echo "<div>utente non trovato</div>";
}

$stmt->close();
$conn->close();
?>