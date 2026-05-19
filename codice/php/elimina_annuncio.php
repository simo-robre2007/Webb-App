<?php
session_start();
include('../conf/db_config.php');

# controllo utente loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$id_utente = (int)$_SESSION['id_utente'];

// Verifico che l'annuncio sia DELL'UTENTE prima di cancellare qualcosa
$check = $conn->prepare("SELECT id_prodotto FROM prodotti WHERE id_prodotto = ? AND id_utente_owner = ?");
$check->bind_param("ii", $id, $id_utente);
$check->execute();

if ($check->get_result()->num_rows > 0) {

    // 1. Cancella le immagini dal volume
    $dir = DIR_BASE . "img/prodotti/$id/";
    if (is_dir($dir)) {
        foreach (glob($dir . "*") as $file) {
            unlink($file);          // elimina ogni file dentro la cartella
        }
        rmdir($dir);                // elimina la cartella ormai vuota
    }

    // 2. Cancella il prodotto dal DB
    $del = $conn->prepare("DELETE FROM prodotti WHERE id_prodotto = ? AND id_utente_owner = ?");
    $del->bind_param("ii", $id, $id_utente);
    $del->execute();
}

header("Location: ./annunci.php");
exit;
?>
