<?php
session_start();
include('../conf/db_config.php');
include('funzioni_moderazione.php');

// Controllo utente loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

// Limito la lunghezza dei testi per evitare flood del DB
$_POST['nome_prodotto'] = limitaLunghezza($_POST['nome_prodotto'] ?? '', 100);
$_POST['descrizione']   = limitaLunghezza($_POST['descrizione']   ?? '', 1000);

// Moderazione testi: blocca contenuti vietati nel titolo o descrizione
if (!moderaTesto($_POST['nome_prodotto']) || !moderaTesto($_POST['descrizione'])) {
    header("Location: ./crea_annuncio.php?msg=testoVietato");
    exit;
}

// Validazione categoria
$categorie_valide = ['Elettronica', 'Libri', 'Vestiti', 'Giochi', 'Eventi', 'Scuola', 'Appunti', 'Altro'];
$categoria = $_POST['categoria'] ?? '';
if (!in_array($categoria, $categorie_valide)) {
    $categoria = 'Scuola';
}

// Validazione condizione
$condizioni_valide = ['Nuovo', 'Ottimo', 'Buono', 'Discreto'];
$condizione = $_POST['condizione'] ?? '';
if (!in_array($condizione, $condizioni_valide)) {
    $condizione = 'Buono';
}

// 1. Inserimento dell'annuncio nel DB
$stmt = $conn->prepare(
    "INSERT INTO prodotti (id_utente_owner, nome_prodotto, prezzo, descrizione, categoria, condizione, data_pubblicazione, status)
     VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 1)"
);

$stmt->bind_param("isdsss", $_SESSION['id_utente'], $_POST['nome_prodotto'], $_POST['prezzo'], $_POST['descrizione'], $categoria, $condizione);

if ($stmt->execute()) {
    $id_prodotto = $conn->insert_id;
    
    // 2. Gestione upload immagini
    if (implode('', $_FILES['immagini']['tmp_name']) !== '') {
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

            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) continue; // formati accettati
            if ($_FILES['immagini']['size'][$i] > 10 * 1024 * 1024) continue; // Max 10MB

            // Moderazione immagine: se non passa, cancello tutto e blocco
            if (!moderaImmagine($tmp)) {
                for ($j = 1; $j < $count; $j++) @unlink($dir . $j . '.png');
                @rmdir($dir);
                $del = $conn->prepare("DELETE FROM prodotti WHERE id_prodotto = ?");
                $del->bind_param("i", $id_prodotto);
                $del->execute();
                header("Location: ./crea_annuncio.php?msg=immagineVietata");
                exit;
            }

            // Converte qualsiasi formato in PNG e salva come 1.png, 2.png...
            if (salvaImmaginePng($tmp, $dir . $count . ".png")) {
                $count++;
            }

            if ($count > 3) break; // Massimo 3 immagini
        }
    }
} else {
    die("Errore durante la creazione dell'annuncio.");
}

header("Location: ./annunci.php");
exit;
?>
