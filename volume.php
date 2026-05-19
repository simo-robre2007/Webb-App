```php
<?php
/**
 * Carica un file immagine e ritorna il nome del file salvato.
 * Ritorna null se il caricamento fallisce.
 *
 * @param array  $file        l'elemento da $_FILES (es. $_FILES['avatar'])
 * @param string $cartella    'avatar' o 'prodotti'
 * @param string $prefisso    prefisso del nome file (es. "user_5" o "prod_12")
 */
function caricaImmagine($file, $cartella, $prefisso) {
    // 1. Verifica che non ci siano errori
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    // 2. Estensione: solo immagini consentite
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) return null;

    // 3. Limite dimensione: max 5 MB per file
    if ($file['size'] > 5 * 1024 * 1024) return null;

    // 4. Genera nome file unico (evita collisioni)
    $nome_file = $prefisso . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destinazione = __DIR__ . "/../img/uploads/$cartella/$nome_file";

    // 5. Crea la cartella se non esiste
    if (!is_dir(dirname($destinazione))) {
        mkdir(dirname($destinazione), 0775, true);
    }

    // 6. Sposta il file dal tmp alla destinazione finale
    if (!move_uploaded_file($file['tmp_name'], $destinazione)) return null;

    return $nome_file;
}

/**
 * Cancella un file immagine dal disco (se esiste).
 */
function eliminaImmagine($nome_file, $cartella) {
    if (!$nome_file) return;
    $path = __DIR__ . "/../img/uploads/$cartella/$nome_file";
    if (file_exists($path)) unlink($path);
}
?>


### Uso in `crea_annuncio_check.php` (esempio per le 3 immagini prodotto)

```php
include('funzioni_immagini.php');

// ... dopo l'INSERT del prodotto, prendi l'id appena creato:
$id_prodotto = $conn->insert_id;

// Carica le 3 immagini (se l'utente le ha caricate)
$img1 = isset($_FILES['immagine_1']) ? caricaImmagine($_FILES['immagine_1'], 'prodotti', "prod_$id_prodotto") : null;
$img2 = isset($_FILES['immagine_2']) ? caricaImmagine($_FILES['immagine_2'], 'prodotti', "prod_$id_prodotto") : null;
$img3 = isset($_FILES['immagine_3']) ? caricaImmagine($_FILES['immagine_3'], 'prodotti', "prod_$id_prodotto") : null;

// Aggiorna il record con i nomi file
$stmt = $conn->prepare("UPDATE prodotti SET immagine_1=?, immagine_2=?, immagine_3=? WHERE id_prodotto=?");
$stmt->bind_param("sssi", $img1, $img2, $img3, $id_prodotto);
$stmt->execute();
```

### Uso in `aggiorna_profilo.php` (per l'avatar utente)

```php
include('funzioni_immagini.php');

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    // Cancella il vecchio avatar (se c'era)
    eliminaImmagine($utente_vecchio['avatar'], 'avatar');

    // Carica il nuovo
    $nuovo_avatar = caricaImmagine($_FILES['avatar'], 'avatar', "user_$id_utente");

    $stmt = $conn->prepare("UPDATE utenti SET avatar=? WHERE id_utente=?");
    $stmt->bind_param("si", $nuovo_avatar, $id_utente);
    $stmt->execute();
}