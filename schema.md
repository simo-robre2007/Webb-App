# Schema del Progetto — Webb-App ITIS

Creazione di un sito web simile a **vinted.it**, dedicato esclusivamente agli studenti dell'ITIS.
Gli studenti possono pubblicare, acquistare e vendere oggetti all'interno della scuola.

---

## Requisiti Funzionali

### Autenticazione e Accesso
- Registrazione consentita solo con **mail istituzionale**
- Verifica account tramite **email di conferma**
- gli utenti potranno sia comprare sia mettere annunci dallo stesso account(niente ruoli)
- Account admin: `robre`, `boriz`, `fino`, `sara`, `gondy`, `eric` (con token 15234)

---

### Pagina: Home 
- Nav bar con: barra di **ricerca**, link ad **Annunci**, link a **Profilo** | Sara |
- Griglia di card dei prodotti disponibili, **4 per riga**; Ogni card mostra: immagine, nome prodotto, prezzo, venditore(username e info indirizzo)

### Pagina: Annunci | boriz |
- Titolo "I tuoi annunci" con lista degli annunci pubblicati dall'utente loggato
- Ogni annuncio ha affianco i pulsanti **Modifica** ed **Elimina**
- Pulsante **Crea** in basso a sinistra per pubblicare un nuovo annuncio

### Pagina: Profilo
- Visualizzazione dei dati utente (username, nome, cognome, email, anno scuola, indirizzo)
- Pulsante **Aggiorna dati** in fondo per modificare le informazioni del profilo

---

## Requisiti Aggiuntivi *(opzionali / futuri)*
- **Notifiche** — avvisi per nuove interazioni sugli annunci 
- **Trattative via mail** — acquirente e venditore si accordano tramite mail istituzionale

---

## Schema Database

### Tabella `utenti`
| Campo | Tipo |
|---|---|
| id_utente | INT (PK) |
| username | VARCHAR |
| nome | VARCHAR |
| cognome | VARCHAR |
| email | VARCHAR |
| password | VARCHAR |
| nome_scuola | VARCHAR |
| anno_scuola | INT |
| indirizzo | VARCHAR |
| token | TEXT |
| status | INT |

### Tabella `prodotti`
| Campo | Tipo |
|---|---|
| id_prodotto | INT (PK) |
| id_utente_owner | INT (FK) |
| nome_prodotto | TEXT |
| prezzo | DECIMAL |
| descrizione | TEXT |
| data_pubblicazione | DATE |
| status | INT (`0` = venduto, `1` = disponibile) |

### Tabella `transazioni`
| Campo | Tipo |
|---|---|
| id_transazione | INT (PK) |
| id_utente_compra | INT (FK) |
| id_utente_vende | INT (FK) |
| id_prodotto | INT (FK) |

### Tabella `recensioni`
| Campo | Tipo |
|---|---|
| id_recensione | INT (PK) |
| id_utente_scrive | INT (FK) |
| id_utente_riceve | INT (FK) |
| recensione | TEXT |

### Tabella `preferiti`
| Campo | Tipo |
|---|---|
| id_utente | INT (FK) |
| id_prodotto | INT (FK) |


---

## Ruoli del Gruppo

| Ruolo | Responsabile |
|---|---|
| Gestione utenti | GONDY - ROBRE |
| Gestione register/login | BORIZ |
| Gestione DB | ROBRE |
| Gestione compravendita | FINO - ROBRE |
| Grafica (HTML/CSS) | BERNARDI |
| Relazione/Presentazione | |
| Gestione Profilo | FINO - ERIC - BORIZ - BERNARDI |




# mail swappitis
swappitis.noreply@gmail.com
Swappitis89!



# COSE DA FARE

## ✅ Già fatto
- Login con `password_verify` e check status verificato
- Registrazione con `password_hash` + invio mail tramite **Brevo API (HTTPS)**
- Verifica account via link nella mail (auto-attivazione)
- Pagina dettaglio prodotto
- Crea / modifica / elimina annuncio (con check login + ownership)
- Counter dinamici nell'index (studenti / annunci / scuole)
- Design SwappITIS applicato

---

# 🖼️ GESTIONE IMMAGINI — guida completa

Questa è la prossima feature più importante. Va fatta in **3 step**: setup, codice upload, codice visualizzazione.

## 📐 Schema scelto (semplice)

Per tenerla semplice, **NESSUNA tabella separata**. Aggiungiamo solo colonne alle tabelle esistenti:

| Dove | Colonne da aggiungere | Tipo |
|---|---|---|
| `utenti` | `avatar` | VARCHAR(255) — nome file dell'avatar |
| `prodotti` | `immagine_1`, `immagine_2`, `immagine_3` | VARCHAR(255) per ognuna |

In tutte le colonne salviamo solo il **nome file** (es. `prod_12_a8f3.jpg`), non l'URL completo. L'URL si costruisce in PHP al volo: `/codice/img/prodotti/<filename>`.

### Query da eseguire su Railway
```sql
-- Avatar utente
ALTER TABLE utenti ADD COLUMN avatar VARCHAR(255) DEFAULT NULL;

-- Tre immagini prodotto
ALTER TABLE prodotti ADD COLUMN immagine_1 VARCHAR(255) DEFAULT NULL;
ALTER TABLE prodotti ADD COLUMN immagine_2 VARCHAR(255) DEFAULT NULL;
ALTER TABLE prodotti ADD COLUMN immagine_3 VARCHAR(255) DEFAULT NULL;
```

---

## 💾 Setup Railway Volume (file persistenti)

⚠️ **Senza questo step le immagini sparirebbero a ogni deploy** (filesystem effimero).

Su Railway → servizio web → **Settings** → scorri fino a **Volumes** → **+ New Volume**:
- **Mount path**: `/app/codice/img/uploads`
- **Size**: 0.5 GB (free tier, ~3000 immagini compresse)

Dopo aver creato il volume, **fai redeploy**. Il volume viene "montato" sopra la cartella `codice/img/uploads/`, quindi quello che scrivi lì sopravvive ai deploy futuri.

### Struttura cartelle finale
```
codice/img/
├── logo.png              ← già c'è, dentro il repo
├── uploads/              ← Volume Railway (vuoto all'inizio)
│   ├── avatar/           ← le foto profilo
│   └── prodotti/         ← le foto prodotti
```

---

## 📤 Codice di upload — modello riutilizzabile

### Funzione helper da mettere in un file nuovo `codice/php/funzioni_immagini.php`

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
```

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
```

---

## 📝 Modifiche ai form HTML

### `crea_annuncio.php` e `modifica_annuncio.php`
Aggiungere `enctype="multipart/form-data"` al `<form>` e 3 input file:

```html
<form method="POST" action="crea_annuncio_check.php" enctype="multipart/form-data">
    <!-- ... gli altri campi ... -->

    <label class="field">
        <span>Immagine principale</span>
        <input type="file" name="immagine_1" accept="image/*">
    </label>
    <label class="field">
        <span>Immagine 2 (opzionale)</span>
        <input type="file" name="immagine_2" accept="image/*">
    </label>
    <label class="field">
        <span>Immagine 3 (opzionale)</span>
        <input type="file" name="immagine_3" accept="image/*">
    </label>
</form>
```

### `profilo.php`
Aggiungere nel form di modifica:
```html
<form ... enctype="multipart/form-data">
    <label class="field">
        <span>Foto profilo</span>
        <input type="file" name="avatar" accept="image/*">
    </label>
</form>
```

---

## 👁️ Visualizzazione delle immagini

### Home — card prodotto
In `home.php`, sostituire il `.prod-vis-fallback` con:

```php
<div class="prod-vis">
    <?php if ($prodotto['immagine_1']): ?>
        <img src="/codice/img/uploads/prodotti/<?= $prodotto['immagine_1'] ?>"
             alt="<?= $prodotto['nome_prodotto'] ?>">
    <?php else: ?>
        <span class="prod-vis-fallback">
            <?= mb_substr($prodotto['nome_prodotto'], 0, 1) ?>
        </span>
    <?php endif; ?>
</div>
```

### Dettaglio prodotto — galleria 3 immagini
In `dettaglio_prodotto.php`:

```php
<?php $imgs = array_filter([$row['immagine_1'], $row['immagine_2'], $row['immagine_3']]); ?>

<div class="product-media">
    <?php if (!empty($imgs)): ?>
        <img src="/codice/img/uploads/prodotti/<?= reset($imgs) ?>" alt="">
        <div class="thumbs">
            <?php foreach ($imgs as $img): ?>
                <img src="/codice/img/uploads/prodotti/<?= $img ?>" class="thumb">
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="prod-vis">
            <span class="prod-vis-fallback"><?= mb_substr($row['nome_prodotto'], 0, 1) ?></span>
        </div>
    <?php endif; ?>
</div>
```

### Avatar utente — `header_riservato.php` e `profilo.php`
```php
<?php if ($utente['avatar']): ?>
    <img src="/codice/img/uploads/avatar/<?= $utente['avatar'] ?>" class="avatar-img">
<?php else: ?>
    <span class="avatar"><?= mb_substr($utente['username'], 0, 1) ?></span>
<?php endif; ?>
```

---

## 🗑️ Quando elimini un prodotto/utente
Modifica `elimina_annuncio.php` per cancellare anche i file dal disco prima del DELETE SQL:

```php
include('funzioni_immagini.php');

// Prima prendi i nomi file
$stmt = $conn->prepare("SELECT immagine_1, immagine_2, immagine_3 FROM prodotti WHERE id_prodotto=? AND id_utente_owner=?");
$stmt->bind_param("ii", $id, $id_utente);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    eliminaImmagine($row['immagine_1'], 'prodotti');
    eliminaImmagine($row['immagine_2'], 'prodotti');
    eliminaImmagine($row['immagine_3'], 'prodotti');
}

// Poi la DELETE
$stmt = $conn->prepare("DELETE FROM prodotti WHERE id_prodotto=? AND id_utente_owner=?");
$stmt->bind_param("ii", $id, $id_utente);
$stmt->execute();
```

---

# 🎨 Altre pagine da rifinire

### Profilo
- Permettere modifica anche di: nome, cognome, scuola, anno, indirizzo (per ora solo username/email/password in `aggiorna_profilo.php`)
- Aggiungere upload avatar (vedi sezione immagini)

### Annunci
- Aggiungere thumbnail dell'immagine principale (vedi sezione immagini)

### Home
- Aggiungere immagine prodotto sulla card (vedi sezione immagini)
- Barra di ricerca funzionante (`/codice/php/ricerca.php`)

---

# 🔍 Funzionalità mancanti (priorità bassa)

- **Ricerca**: pagina `codice/php/ricerca.php`
- **Filtri categoria** sulla home
- **Tag condizione** sulle card (Nuovo/Ottimo/Buono/Discreto)
- **Sistema preferiti**: la tabella esiste, manca UI
- **Sistema recensioni**: la tabella esiste, manca UI
- **Cronologia transazioni**

---

# 🔒 Note di sicurezza

Per semplicità non abbiamo usato `htmlspecialchars()` nelle stampe. Per un progetto in produzione vero tutti gli output di valori dal DB o dagli utenti andrebbero protetti contro attacchi XSS. Per il progetto scolastico va bene così.

---


categoria -> pulsanti
contatta venditore con e-mail
img utente
