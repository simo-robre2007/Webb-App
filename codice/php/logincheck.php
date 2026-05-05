<?php
include('../conf/db_config.php');

$stmt = $conn->prepare("SELECT * FROM utenti WHERE  username = ? AND password = ?");  //prepare la query
$stmt->bind_param("ss", $_POST['user'], $_POST['password']); //evita sequel injection (trasforma i caratteri speciali in stringa)
$stmt->execute();

//salvataggio dei dati di una singola riga
$result = $stmt->get_result();
$row = $result->fetch_assoc(); //crea la stessa struttura di POST e GET (array etichettato/dizionario)

//print_r($row);

if($row){   //se la query ha restituito una riga, $row è array; altrimenti è NULL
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
    header("Location: ../index.php?msg=errlogin");

    //echo "<div>utente non trovato</div>";
}

$stmt->close();
$conn->close();
?>