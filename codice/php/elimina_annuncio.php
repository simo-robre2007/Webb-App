<?php
session_start();
include('../conf/db_config.php');

# controllo utente loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM prodotti WHERE id_prodotto = ? AND id_utente_owner = ?");
$stmt->bind_param("ii", (int)$_GET['id'], (int)$_SESSION['id_utente']);
$stmt->execute();

header("Location: ./annunci.php");
exit;
?>
