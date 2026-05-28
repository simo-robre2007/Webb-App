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
| categoria | VARCHAR(30) — Elettronica / Libri / Vestiti / Giochi / Eventi / Scuola / Appunti |
| condizione | VARCHAR(20) — Nuovo / Ottimo / Buono / Discreto |
| data_pubblicazione | DATE |
| status | INT (`0` = venduto, `1` = disponibile) |

### Tabella `recensioni`
| Campo | Tipo |
|---|---|
| id_recensione | INT (PK) |
| id_utente_scrive | INT (FK) |
| id_utente_riceve | INT (FK) |
| recensione | TEXT |
| voto | INT (1-5 stelle) |

### Tabella `preferiti`
| Campo | Tipo |
|---|---|
| id_utente | INT (FK) |
| id_prodotto | INT (FK) |

> **Nota**: la tabella `transazioni` è stata eliminata. Su SwappITIS lo scambio
> avviene **dal vivo a scuola** (prodotto + contanti a mano), senza pagamenti in
> piattaforma, quindi non c'è nessuna transazione da tracciare nel database.
> La fiducia tra utenti è gestita tramite le **recensioni a stelle**.


---

## Ruoli del Gruppo

| Ruolo | Responsabile |
|---|---|
| Gestione utenti |
| Gestione register/login |
| Gestione DB | ROBRE |
| Gestione compravendita |
| Grafica (HTML/CSS) |
| Relazione/Presentazione | 
| Gestione Profilo | 




# mail swappitis
swappitis.noreply@gmail.com
Swappitis89!



# COSE DA FARE

## ✅ Già fatto
- **Auth**: login con `password_verify` + check verifica via email (Brevo API)
- **Verifica account** via link nella mail (auto-attivazione)
- **Annunci**: crea / modifica / elimina (con check login + ownership)
- **Dettaglio prodotto** con galleria immagini + **form inline** per contattare il venditore (mail con Reply-To)
- **Immagini prodotto**: upload (max 3 PNG, 5MB l'una) su Railway Volume
- **Ricerca** prodotti per nome (e descrizione, fatta da un compagno)
- **Categorie**: filtro chips sulla home + dropdown in crea/modifica annuncio
- **Tag condizione**: Nuovo/Ottimo/Buono/Discreto su card e dettaglio
- **Preferiti**: cuoricino sulle card, pagina `preferiti.php` dedicata
- **Segna come venduto / Riattiva** dall'elenco annunci
- **Recensioni**: profilo pubblico `profilo_utente.php?id=X` + form per scrivere recensioni
- **Profilo modifica completa**: username, email, nome, cognome, scuola, anno, indirizzo, password
- **Counter dinamici** nell'index (studenti / annunci / scuole)
- **Responsive**: hamburger menu mobile, search button circolare, filter bar scrollabile
- Design SwappITIS applicato a tutte le pagine
- **Ricerca avanzata**: cercare anche nella descrizione (in corso, lo fa un compagno)
- **Sistema rating numerico** nelle recensioni (per ora solo testo)
---

# 🔍 Funzionalità future (priorità bassa)


---

# 🔒 Note di sicurezza

Misure di sicurezza implementate nel progetto:

### Protezione dati e accessi
- **Password hashate** con bcrypt (`password_hash` / `password_verify`), mai in chiaro
- **Prepared statements** in tutte le query → protezione da SQL injection
- **Check di login** su tutti gli endpoint sensibili
- **Check di ownership**: un utente puo' modificare/eliminare solo i propri annunci
- **Verifica email istituzionale** (`@itiscuneo.edu.it`) + conferma via token alla registrazione
- **Session regeneration** al login → anti session-fixation

### Protezione XSS e input
- **Funzione `h()`** (`htmlspecialchars`) su tutti gli output di dati scritti dagli utenti (nome prodotto, descrizione, username, recensioni, ecc.) → anti Cross-Site Scripting
- **Funzione `limitaLunghezza()`** sui campi di testo → anti-flood del DB
- **Validazione** di categoria, condizione, voto (range 1-5) lato server

### Cookie e header HTTP (in `db_config.php`)
- Cookie di sessione `HttpOnly` + `Secure` + `SameSite=Strict`
- Header `Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`

### Credenziali
- Tutte le credenziali (DB, Brevo API) in **variabili d'ambiente** Railway, mai nel codice

### Aree di gestione
- `gestione_immagini.php` accessibile **solo agli admin** (`status = 2`)

### Possibili miglioramenti futuri (non implementati)
- Token CSRF nei form
- Rate limiting su login (anti brute-force)
- Funzioni GDPR: elimina account / esporta dati

---