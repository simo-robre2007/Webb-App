<?php
session_start();
include('../conf/db_config.php');
#controllo utente loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO prodotti (id_utente_owner, nome_prodotto, prezzo, descrizione, data_pubblicazione, status)
     VALUES (?, ?, ?, ?, CURDATE(), 1)"
);

$stmt->bind_param("isds", (int)$_SESSION['id_utente'], $_POST['nome_prodotto'], $_POST['prezzo'], $_POST['descrizione']);
$stmt->execute();

header("Location: ./annunci.php");
?>