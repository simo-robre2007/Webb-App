# 📦 SwappITIS — Riassunto completo del progetto (handoff)

> Documento per riprendere il progetto in una nuova conversazione, senza dover rileggere tutto.
> Aggiornato a fine sviluppo. Leggi anche `schema.md` (documentazione utente) e `presentazione.md`.

---

## 🎯 Cos'è
Web app **tipo Vinted per studenti dell'ITIS**: pubblicare/cercare/comprare/vendere oggetti usati.
Lo scambio avviene **dal vivo a scuola** (no pagamenti online). Il sito mette solo in contatto venditore e compratore.
Online su **https://swappitis.up.railway.app**

## 🛠️ Stack
- **PHP** (no framework) + **MySQL**
- **HTML/CSS** + un po' di JS vanilla
- Hosting **Railway** (deploy automatico da GitHub, repo privato `Simone-Robresco/...` / `simo-robre2007/...`)
- **Brevo API** per le email (NON SMTP — vedi sotto)
- **Sightengine API** per moderazione contenuti
- **GD** per conversione immagini

---

## 🗂️ Struttura
```
Webb-App/
├── index.php                    → login + landing (distrugge sessione)
├── Dockerfile                   → php:8.2-cli-alpine + mysqli + gd, flag upload, avvia php -S
├── Procfile                     → fallback avvio (stesso comando)
├── composer.json                → NON usato più (PHPMailer rimosso)
└── codice/
    ├── conf/db_config.php        → connessione DB + header sicurezza + cookie sessione + funzioni h(), limitaLunghezza(), salvaImmaginePng()
    ├── css/style.css             → tutto il design ("design system" cream/ink/verde fluo)
    ├── img/                      → logo.png + img/prodotti/{id}/1.png,2.png,3.png (VOLUME Railway)
    ├── lib/PHPMailer/            → resti di PHPMailer (NON più usato, si può cancellare)
    ├── template/
    │   ├── header.php            → testata pagine pubbliche
    │   ├── header_riservato.php  → navbar pagine private (session_start idempotente + check login)
    │   ├── footer.php            → footer (chiude .app + body)
    │   └── logo.php              → logo SVG inline
    └── php/                      → tutte le pagine + endpoint (vedi sotto)
```

### Pagine
- `register.php` / `registercheck.php` → registrazione (valida mail @itiscuneo.edu.it, modera dati, hash password, manda mail verifica, disclaimer obbligatorio)
- `verify.php` → verifica account via token (link mail o form)
- `logincheck.php` → login (username + password, rate limiting, session_regenerate)
- `home.php` → bacheca: griglia annunci, filtri categoria, cuoricino preferiti
- `dettaglio_prodotto.php` → carosello immagini (frecce + pallini), form contatta venditore, card venditore cliccabile → profilo
- `annunci.php` → "i tuoi annunci" (modifica/elimina/segna venduto)
- `crea_annuncio.php` / `crea_annuncio_check.php` → pubblica (upload + moderazione)
- `modifica_annuncio.php` / `modifica_annuncio_check.php` → modifica
- `elimina_annuncio.php` → cancella annuncio + immagini (check ownership)
- `toggle_venduto.php` → status venduto ↔ disponibile
- `profilo.php` → profilo personale + modifica completa + recensioni ricevute + elimina account
- `profilo_utente.php?id=X` → profilo pubblico altrui + recensioni + form per recensire (con stelle)
- `scrivi_recensione.php` / `elimina_recensione.php` → gestione recensioni
- `preferiti.php` / `toggle_preferito.php` → preferiti
- `ricerca.php` → ricerca per nome+descrizione
- `aggiorna_profilo.php` → salva modifiche profilo
- `invia_messaggio.php` → manda mail al venditore (Reply-To dell'acquirente)
- `supporto.php?sez=X` → pagine info (funzionamento/regolamento/privacy/chi_siamo)
- `gestione_immagini.php` → pannello ADMIN (solo status=2) per vedere/cancellare immagini
- `funzioni_moderazione.php` → moderaTesto() e moderaImmagine() (Sightengine)

---

## 💾 Database (MySQL su Railway)

**utenti**: id_utente(PK), username, nome, cognome, email, password(hash bcrypt), nome_scuola, anno_scuola, indirizzo, token, status(0=non verificato, 1=verificato, 2=admin)

**prodotti**: id_prodotto(PK), id_utente_owner(FK), nome_prodotto, prezzo, descrizione, categoria(Elettronica/Libri/Vestiti/Giochi/Eventi/Scuola/Appunti/Altro), condizione(Nuovo/Ottimo/Buono/Discreto), data_pubblicazione, status(0=venduto,1=disponibile)

**recensioni**: id_recensione(PK), id_utente_scrive(FK), id_utente_riceve(FK), recensione, voto(1-5)

**preferiti**: id_utente(FK), id_prodotto(FK)

**login_tentativi**: id(PK), ip, momento  ← per rate limiting

> Le **immagini NON sono nel DB**: stanno sul volume Railway in `codice/img/prodotti/{id}/1.png...`.
> Tabella `transazioni`/`transizioni` ELIMINATA (scambio dal vivo, niente da tracciare).

### Query SQL eseguite (storia)
```sql
ALTER TABLE utenti MODIFY password VARCHAR(255);          -- per gli hash bcrypt
ALTER TABLE prodotti ADD COLUMN categoria VARCHAR(30);
ALTER TABLE prodotti ADD COLUMN condizione VARCHAR(20) DEFAULT NULL;
ALTER TABLE recensioni ADD COLUMN voto INT DEFAULT 5;
DROP TABLE IF EXISTS transizioni; DROP TABLE IF EXISTS transazioni;
CREATE TABLE login_tentativi (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45), momento DATETIME);
```

---

## ⚙️ Config Railway (variabili d'ambiente)
```
MYSQLHOST, MYSQLPORT, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE  → automatiche (servizio MySQL)
BREVO_API_KEY        → invio mail
MAIL_FROM            → swappitis.noreply@gmail.com
SIGHTENGINE_USER     → 129878959
SIGHTENGINE_SECRET   → (chiave segreta)
```
- **Volume** montato su `/app/codice/img/prodotti` (immagini persistenti tra deploy)
- Account mail: `swappitis.noreply@gmail.com` / pass `Swappitis89!`

---

## 🧠 LEZIONI IMPARATE / GOTCHAS (importantissimi!)

1. **Railway BLOCCA le porte SMTP** (25/465/587). Per le mail NON si può usare SMTP (né Gmail né Brevo SMTP). Si usa **Brevo via HTTPS API** (porta 443). Stesso discorso vale per qualunque servizio: usare sempre API HTTP, mai SMTP.

2. **Filesystem Railway è effimero**: tutto ciò che gli utenti caricano sparisce a ogni deploy, TRANNE ciò che sta nel **Volume**. Per questo le immagini vanno nel volume montato su `codice/img/prodotti`.

3. **"Headers already sent"**: mai mettere `include header` PRIMA di un `header("Location:...")`. Tutti i redirect vanno fatti PRIMA di qualsiasi output HTML. `profilo_utente.php` fa db_config+logica+redirect e SOLO dopo include l'header.

4. **POST troppo grande**: foto da telefono superano il limite di default PHP (8MB). Alzato con flag `-d post_max_size=40M -d upload_max_filesize=10M` nel comando di avvio (Dockerfile + Procfile).

5. **GD non è di default** in php:8.2-cli-alpine: va installato nel Dockerfile (`docker-php-ext-install gd` con libpng/libjpeg/libwebp). Serve per convertire le immagini in PNG.

6. **Builder Railway**: usa il **Dockerfile**. Verificare nei build logs ("load build definition from Dockerfile"). Se mai usasse Railpack, GD/estensioni potrebbero mancare.

7. **Login usa lo USERNAME**, non la mail (errore comune degli utenti). Si potrebbe estendere a `WHERE username = ? OR email = ?` ma per ora è solo username.

8. **Le recensioni sono utente→utente** (recensisci il venditore, non il prodotto), perché è un marketplace di oggetti unici tipo Vinted.

9. **htmlspecialchars**: c'è la funzione `h()` in db_config, usata su tutti gli output di dati utente (anti-XSS).

---

## ✅ Tutto ciò che è implementato
Auth completo (registrazione + verifica email + login + rate limiting + session regen), annunci CRUD con ownership, upload immagini multi-formato (jpg/png/webp → convertite in png) max 3 su volume, carosello immagini, ricerca, categorie con filtri, condizione prodotto, preferiti, segna venduto, recensioni a stelle (media + elimina le proprie), profilo modifica completa, contatto venditore via mail con Reply-To, moderazione automatica (Sightengine: testi + immagini su annunci/recensioni/registrazione), elimina account (GDPR), disclaimer responsabilità, pannello admin immagini, design responsive con hamburger, pagine informative (supporto).

## 🔒 Sicurezza
bcrypt, prepared statements ovunque, check login+ownership, verifica email, session_regenerate (anti fixation), h() anti-XSS, limitaLunghezza anti-flood, cookie HttpOnly/Secure/SameSite, header HTTP sicurezza (HSTS/X-Frame/ecc.), rate limiting login, moderazione contenuti, credenziali in env vars.

## 🚧 NON implementato (idee future)
- Login anche con email (oltre username)
- Token CSRF nei form
- Supporto HEIC (foto iPhone: complicato, serve conversione lato client o librerie extra)
- Pagina "venduti" separata
- Notifiche in-app
- Esporta dati (GDPR completo)
- **Monetizzazione**: commissione via Stripe (modello a crediti/abbonamento, NON micro-pagamenti singoli che le fee mangiano). Sviluppatori maggiorenni → possono intestare Stripe. Serve gestione fiscale + accordo scuola.

## 👥 Gruppo
Robresco (ROBRE), Borello (BORIZ), Fino, Bernardi (sara), Gondolo (gondy), Giordano (eric).
Ruoli principali: ROBRE → DB + ricerca; gabo/BORELLO → grafica/login/registrazione/profilo/annunci.

---

## 📝 Note finali
- Repo GitHub **privato**
- Progetto fatto per il "capolavoro" di quinta (esame di stato)
- Presentato alla prof — feedback positivo, idea recensioni a stelle suggerita da lei
- Funziona tutto, testato dal vivo (login, registrazione, mail, upload, moderazione, preferiti, recensioni)
