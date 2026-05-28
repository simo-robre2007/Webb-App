<?php
session_start();
include('../conf/db_config.php');

// Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_rec    = (int)($_GET['id'] ?? 0);
$id_utente = (int)$_SESSION['id_utente'];

// Recupero a chi era destinata la recensione (per tornare al suo profilo)
// e verifico che sia stata scritta DA ME (ownership)
$stmt = $conn->prepare("SELECT id_utente_riceve FROM recensioni WHERE id_recensione = ? AND id_utente_scrive = ?");
$stmt->bind_param("ii", $id_rec, $id_utente);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($row) {
    $id_riceve = (int)$row['id_utente_riceve'];

    // Elimino solo se è davvero mia (doppio check con AND id_utente_scrive)
    $del = $conn->prepare("DELETE FROM recensioni WHERE id_recensione = ? AND id_utente_scrive = ?");
    $del->bind_param("ii", $id_rec, $id_utente);
    $del->execute();
    $del->close();

    header("Location: ./profilo_utente.php?id=$id_riceve");
} else {
    // Recensione non trovata o non tua
    header("Location: /codice/home.php");
}
exit;
?>
