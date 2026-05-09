<?php
session_start();
include('../conf/db_config.php');

if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_utente = (int)$_SESSION['id_utente'];
$id_prodotto = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("UPDATE prodotti SET nome_prodotto = ?, prezzo = ?, descrizione = ? WHERE id_prodotto = ? AND id_utente_owner = ?");
$stmt->bind_param("sdsii",$_POST["nome_prodotto"], $_POST["prezzo"], $_POST["descrizione"], $id_prodotto, $id_utente);
$stmt->execute();

header("Location: ./annunci.php");
?>