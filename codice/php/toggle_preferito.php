<?php
session_start();
include('../conf/db_config.php');

// 1. Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_utente   = (int)$_SESSION['id_utente'];
$id_prodotto = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$ritorna_a   = $_GET['return'] ?? $_POST['return'] ?? '/codice/home.php';

if ($id_prodotto <= 0) {
    header("Location: $ritorna_a");
    exit;
}

// 2. Controllo se il preferito esiste gia'
$stmt = $conn->prepare("SELECT id_utente FROM preferiti WHERE id_utente = ? AND id_prodotto = ?");
$stmt->bind_param("ii", $id_utente, $id_prodotto);
$stmt->execute();
$esiste = $stmt->get_result()->num_rows > 0;
$stmt->close();

// 3. Toggle: se c'e' lo elimino, se non c'e' lo aggiungo
if ($esiste) {
    $stmt = $conn->prepare("DELETE FROM preferiti WHERE id_utente = ? AND id_prodotto = ?");
} else {
    $stmt = $conn->prepare("INSERT INTO preferiti (id_utente, id_prodotto) VALUES (?, ?)");
}
$stmt->bind_param("ii", $id_utente, $id_prodotto);
$stmt->execute();
$stmt->close();

// 4. Torna da dove sono venuto
header("Location: $ritorna_a");
exit;
?>
