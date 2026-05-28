<?php
session_start();
include('../conf/db_config.php');
include('funzioni_moderazione.php');

if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_utente = (int)$_SESSION['id_utente'];
$id_prodotto = (int)($_GET['id'] ?? 0);

// Limito la lunghezza dei testi
$_POST['nome_prodotto'] = limitaLunghezza($_POST['nome_prodotto'] ?? '', 100);
$_POST['descrizione']   = limitaLunghezza($_POST['descrizione']   ?? '', 1000);

// Moderazione testi: blocco prima di toccare il DB
if (!moderaTesto($_POST['nome_prodotto']) || !moderaTesto($_POST['descrizione'])) {
    header("Location: ./modifica_annuncio.php?id=$id_prodotto&msg=testoVietato");
    exit;
}

// Moderazione immagini: le controllo PRIMA di cancellare le vecchie,
// così se una è vietata non perdo le immagini gia' presenti
if (!empty($_FILES['immagini']['name'][0])) {
    foreach ($_FILES['immagini']['tmp_name'] as $i => $tmp) {
        if ($_FILES['immagini']['error'][$i] !== UPLOAD_ERR_OK) continue;
        $ext = strtolower(pathinfo($_FILES['immagini']['name'][$i], PATHINFO_EXTENSION));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) continue;
        if ($_FILES['immagini']['size'][$i] > 10 * 1024 * 1024) continue;
        if (!moderaImmagine($tmp)) {
            header("Location: ./modifica_annuncio.php?id=$id_prodotto&msg=immagineVietata");
            exit;
        }
    }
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

$stmt = $conn->prepare("UPDATE prodotti SET nome_prodotto = ?, prezzo = ?, descrizione = ?, categoria = ?, condizione = ? WHERE id_prodotto = ? AND id_utente_owner = ?");
$stmt->bind_param("sdsssii", $_POST["nome_prodotto"], $_POST["prezzo"], $_POST["descrizione"], $categoria, $condizione, $id_prodotto, $id_utente);
$stmt->execute();






if (!empty($_FILES['immagini']['name'][0])) {
    // Usa il percorso assoluto garantito dalla costante DIR_BASE
    $dir = DIR_BASE . "img/prodotti/$id_prodotto/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    // Cancella le vecchie immagini
    foreach (glob($dir . "*.png") as $f) unlink($f);

    $count = 1;
    foreach ($_FILES['immagini']['tmp_name'] as $i => $tmp) {
        if ($_FILES['immagini']['error'][$i] !== UPLOAD_ERR_OK) continue;
        $ext = strtolower(pathinfo($_FILES['immagini']['name'][$i], PATHINFO_EXTENSION));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) continue;
        if ($_FILES['immagini']['size'][$i] > 10 * 1024 * 1024) continue;
        // Converte qualsiasi formato in PNG
        if (salvaImmaginePng($tmp, $dir . $count . ".png")) {
            $count++;
        }
        if ($count > 3) break; // Massimo 3 immagini
    }
}





header("Location: ./annunci.php");
?>