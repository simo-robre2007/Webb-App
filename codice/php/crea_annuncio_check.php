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






$id_prodotto = $conn->insert_id; // prende l'ID appena creato

// Gestione upload immagini
if (!empty($_FILES['immagini']['name'][0])) {
    $dir = "../img/prodotti/$id_prodotto/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $count = 1;
    foreach ($_FILES['immagini']['tmp_name'] as $i => $tmp) {
        if ($_FILES['immagini']['error'][$i] !== UPLOAD_ERR_OK) continue;

        $ext = strtolower(pathinfo($_FILES['immagini']['name'][$i], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allowed)) continue;
        if ($_FILES['immagini']['size'][$i] > 5 * 1024 * 1024) continue; // max 5MB

        move_uploaded_file($tmp, $dir . $count . ".png");
        $count++;
        if ($count > 5) break; // massimo 5 immagini
    }
}




header("Location: ./annunci.php");
?>