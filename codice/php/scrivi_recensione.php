<?php
session_start();
include('../conf/db_config.php');
include('funzioni_moderazione.php');

// Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_scrive  = (int)$_SESSION['id_utente'];
$id_riceve  = (int)($_POST['id_utente_riceve'] ?? 0);
$testo      = limitaLunghezza($_POST['recensione'] ?? '', 500);
$voto       = (int)($_POST['voto'] ?? 0);

// Il voto deve essere tra 1 e 5; testo non vuoto; niente auto-recensione
if ($id_riceve <= 0 || $id_riceve === $id_scrive || $testo === '' || $voto < 1 || $voto > 5) {
    header("Location: ./profilo_utente.php?id=$id_riceve&msg=errRecensione");
    exit;
}

// Moderazione del testo della recensione
if (!moderaTesto($testo)) {
    header("Location: ./profilo_utente.php?id=$id_riceve&msg=testoVietato");
    exit;
}

// Salvo la recensione con il voto
$stmt = $conn->prepare("INSERT INTO recensioni (id_utente_scrive, id_utente_riceve, recensione, voto) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iisi", $id_scrive, $id_riceve, $testo, $voto);
$stmt->execute();
$stmt->close();

header("Location: ./profilo_utente.php?id=$id_riceve&msg=recensito");
exit;
?>
