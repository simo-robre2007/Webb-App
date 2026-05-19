<?php
session_start();
include('../conf/db_config.php');

// Controllo utente loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

// 1. Inserimento dell'annuncio nel DB
$stmt = $conn->prepare(
    "INSERT INTO prodotti (id_utente_owner, nome_prodotto, prezzo, descrizione, data_pubblicazione, status)
     VALUES (?, ?, ?, ?, CURDATE(), 1)"
);

$stmt->bind_param("isds", (int)$_SESSION['id_utente'], $_POST['nome_prodotto'], $_POST['prezzo'], $_POST['descrizione']);

if ($stmt->execute()) {
    $id_prodotto = $conn->insert_id; // Prende l'ID appena creato dal database
    
    // 2. Gestione upload immagini
    if (implode('', $_FILES['immagini']['tmp_name']) !== '') {
        // Usa il percorso assoluto garantito dalla costante DIR_BASE
        $dir = DIR_BASE . "img/prodotti/$id_prodotto/";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // /app/codice/img/utenti/id_utente
        // /app/codice/img/prodotti/id_prodotto

        $count = 1;
        foreach ($_FILES['immagini']['tmp_name'] as $i => $tmp) {
            if ($_FILES['immagini']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $ext = strtolower(pathinfo($_FILES['immagini']['name'][$i], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            
            if (!in_array($ext, $allowed)) continue;
            if ($_FILES['immagini']['size'][$i] > 5 * 1024 * 1024) continue; // Max 5MB

            move_uploaded_file($tmp, $dir . $count . ".png");
            $count++;

            if ($count > 3) break; // Massimo 3 immagini
        }
    }
} else {
    die("Errore durante la creazione dell'annuncio.");
}

header("Location: ./annunci.php");
exit;
?>