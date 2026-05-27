<?php
session_start();
include('../conf/db_config.php');

// Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_utente   = (int)$_SESSION['id_utente'];
$id_prodotto = (int)($_GET['id'] ?? 0);

// Toggle status: se era 1 -> 0 (venduto), se era 0 -> 1 (di nuovo disponibile)
// Filtro su id_utente_owner = ownership check
$stmt = $conn->prepare(
    "UPDATE prodotti
     SET status = IF(status = 1, 0, 1)
     WHERE id_prodotto = ? AND id_utente_owner = ?"
);
$stmt->bind_param("ii", $id_prodotto, $id_utente);
$stmt->execute();
$stmt->close();

header("Location: ./annunci.php");
exit;
?>
