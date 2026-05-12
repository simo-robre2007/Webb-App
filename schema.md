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

## 🚨 BLOCCANTI — da fare per primi

### 1. Implementare `dettaglio_prodotto.php`
Il file esiste ma è solo placeholder. Le istruzioni complete sono nei commenti del file stesso.
Deve mostrare: foto + nome + prezzo + descrizione + venditore + bottone "Contatta" (mailto).

### 2. Configurare invio email su Railway
In `registercheck.php` ci sono ancora le credenziali finte di Gmail SMTP:
```php
$mail->Username   = 'la-tua-mail@gmail.com';
$mail->Password   = 'la-tua-password-app-di-google';
```
Vanno spostate in **variabili d'ambiente Railway** (`MAIL_USER`, `MAIL_PASS`) e lette con `getenv()`.
Per generare la "App Password" Google: [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords)

---

## 🖼️ Gestione immagini prodotti (3 per prodotto)

### Modifiche al DB su Railway
```sql
CREATE TABLE immagini_prodotti (
    id_immagine  INT AUTO_INCREMENT PRIMARY KEY,
    id_prodotto  INT NOT NULL,
    percorso     VARCHAR(255) NOT NULL,
    ordine       INT DEFAULT 0,
    FOREIGN KEY (id_prodotto) REFERENCES prodotti(id_prodotto) ON DELETE CASCADE
);
```

### Setup Railway
⚠️ **IMPORTANTE**: il filesystem di Railway è effimero — i file caricati spariscono ad ogni deploy.
Bisogna aggiungere un **Volume**: Service → Settings → Volumes → + New Volume
- Mount path: `/app/codice/img/prodotti`
- Dimensione: 0.5 GB (free tier)

### Upload nei form
Aggiungere a `crea_annuncio.php` e `modifica_annuncio.php`:
- `enctype="multipart/form-data"` nel `<form>`
- `<input type="file" name="immagini[]" accept="image/*" multiple>`

### Logica server (in `*_check.php`)
- Validare estensione (jpg/jpeg/png/webp) e MIME type
- Generare nome file unico: `prod_{id}_{random}.{ext}`
- `move_uploaded_file()` nella cartella `codice/img/prodotti/`
- `INSERT INTO immagini_prodotti` con il nome file e l'ordine (1, 2, 3)
- Quando si elimina un prodotto, cancellare anche i file dal disco (oltre al CASCADE del DB)

### Visualizzazione
- Home/annunci: prendere solo `ORDER BY ordine ASC LIMIT 1` (immagine principale)
- Dettaglio prodotto: tutte e 3, con galleria/thumbnails
- Fallback: se nessuna immagine → usare `.prod-vis-fallback` (già nel CSS)

---

## 🎨 Pagine da rifinire

### Login
- Aggiungere validazione lato server per campi vuoti (anche se ora è coperto dall'`required` in HTML)

### Home
- ✅ JOIN con utenti per username/indirizzo
- ✅ Card cliccabile come bottone
- ❌ Aggiungere immagine prodotto (vedi sezione immagini)
- ❌ Eventuale barra di ricerca funzionante (`/codice/php/ricerca.php`)

### Profilo
- ✅ Layout con avatar/tag
- ❌ Permettere modifica anche di: nome, cognome, scuola, anno, indirizzo (per ora solo username/email/password in `aggiorna_profilo.php`)

### Annunci
- ✅ Lista con modifica/elimina + FAB
- ❌ Aggiungere thumbnail dell'immagine principale a sinistra (per ora c'è solo la prima lettera)

---

## 🔍 Funzionalità mancanti (priorità bassa)

- **Ricerca**: pagina `codice/php/ricerca.php` (la search bar in navbar punta lì)
- **Filtri categoria** sulla home (richiede campo `categoria` in `prodotti`)
- **Tag condizione** sulle card (Nuovo/Ottimo/Buono/Discreto, richiede campo `condizione` in `prodotti`)
- **Sistema preferiti**: la tabella `preferiti` esiste, mancano i pulsanti UI
- **Sistema recensioni**: la tabella esiste, manca tutta la UI
- **Pagina venduti / cronologia transazioni**

---

## 🔒 Note di sicurezza

Per semplicità, **non** abbiamo usato `htmlspecialchars()` nelle stampe. Per un progetto in produzione vero (es. Vinted reale), **tutti** gli output di valori dal DB o dagli utenti andrebbero protetti contro attacchi XSS. Per il progetto scolastico va bene così.

---
