<?php
session_start();
include('../conf/db_config.php');

// Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_scrive  = (int)$_SESSION['id_utente'];
$id_riceve  = (int)($_POST['id_utente_riceve'] ?? 0);
$testo      = limitaLunghezza($_POST['recensione'] ?? '', 500);

// Non puoi recensire te stesso o lasciare testo vuoto
if ($id_riceve <= 0 || $id_riceve === $id_scrive || $testo === '') {
    header("Location: /codice/home.php");
    exit;
}

// Salvo la recensione
$stmt = $conn->prepare("INSERT INTO recensioni (id_utente_scrive, id_utente_riceve, recensione) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $id_scrive, $id_riceve, $testo);
$stmt->execute();
$stmt->close();

header("Location: ./profilo_utente.php?id=$id_riceve&msg=recensito");
exit;
?>
