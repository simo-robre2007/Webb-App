# SwappITIS — Documentazione del Progetto

## 📌 Cos'è
SwappITIS è una web app simile a **Vinted**, dedicata esclusivamente agli studenti dell'ITIS.
Permette di **pubblicare, cercare, comprare e vendere** oggetti usati (libri, calcolatrici,
elettronica, vestiti, ecc.) tra studenti della stessa scuola.

Lo scambio avviene **dal vivo a scuola** (prodotto + contanti a mano): non ci sono pagamenti
online né commissioni. La piattaforma serve solo a far **incontrare** chi vende e chi compra,
e la fiducia tra utenti è garantita dalle **recensioni a stelle**.

🔗 Online su: **https://swappitis.up.railway.app**

---

## 🛠️ Tecnologie usate
- **Back-end**: PHP
- **Database**: MySQL (ospitato su Railway)
- **Front-end**: HTML, CSS, un po' di JavaScript
- **Hosting**: Railway (deploy automatico da GitHub)
- **Email**: Brevo API (invio mail via HTTPS)
- **Moderazione contenuti**: Sightengine API
- **Strumenti**: Visual Studio Code (Live Share), Git, GitHub

---

## 🗂️ Struttura del progetto e cosa fa ogni pagina

```
Webb-App/
├── index.php                     → Login + landing page
├── Dockerfile / Procfile         → Configurazione deploy Railway
└── codice/
    ├── conf/
    │   └── db_config.php          → Connessione DB, header sicurezza, funzioni helper
    ├── css/style.css              → Tutto il design del sito
    ├── img/                       → logo + cartella uploads (volume Railway)
    ├── template/
    │   ├── header.php             → Testata pagine pubbliche (login/registrazione)
    │   ├── header_riservato.php   → Navbar pagine private (dopo login)
    │   ├── footer.php             → Footer comune
    │   └── logo.php               → Logo SVG riutilizzabile
    └── php/                       → Tutte le pagine e gli "endpoint"
```

### Pagine pubbliche (accessibili senza login)
| File | Cosa fa |
|---|---|
| `index.php` | Pagina di **login**. Mostra anche statistiche reali (n. studenti/annunci/scuole). Distrugge la sessione (= logout). |
| `codice/php/register.php` | **Form di registrazione** (username, nome, cognome, email, password, scuola, anno, indirizzo). |
| `codice/php/registercheck.php` | Riceve il form: valida email istituzionale, modera username/nome/cognome, hasha la password, salva l'utente, invia mail di verifica. |
| `codice/php/verify.php` | **Verifica account**: legge il token (dal link mail o dal form) e attiva l'account. |

### Pagine private (richiedono login)
| File | Cosa fa |
|---|---|
| `codice/home.php` | **Bacheca principale**: griglia annunci disponibili, filtri per categoria, cuoricino preferiti. |
| `codice/php/dettaglio_prodotto.php` | **Pagina prodotto**: carosello immagini, prezzo, descrizione, condizione, card venditore cliccabile, form per contattarlo via mail. |
| `codice/php/annunci.php` | **"I tuoi annunci"**: lista dei propri prodotti con Modifica / Elimina / Segna venduto. |
| `codice/php/crea_annuncio.php` | Form per **pubblicare** un nuovo annuncio (con upload immagini). |
| `codice/php/modifica_annuncio.php` | Form per **modificare** un annuncio esistente. |
| `codice/php/profilo.php` | **Profilo personale**: dati utente, modifica dati, le proprie recensioni ricevute. |
| `codice/php/profilo_utente.php` | **Profilo pubblico** di un altro utente: recensioni ricevute + form per lasciarne una. |
| `codice/php/preferiti.php` | I prodotti salvati nei **preferiti**. |
| `codice/php/ricerca.php` | Risultati di **ricerca** (per nome o descrizione). |
| `codice/php/supporto.php` | Pagine informative: Come funziona / Regolamento / Privacy / Chi siamo. |
| `codice/php/gestione_immagini.php` | Pannello **admin** per vedere/cancellare le immagini sul server. |

### Endpoint (non hanno interfaccia, fanno un'azione e reindirizzano)
| File | Azione |
|---|---|
| `logincheck.php` | Verifica le credenziali e crea la sessione. |
| `crea_annuncio_check.php` | Salva il nuovo annuncio + immagini (con moderazione). |
| `modifica_annuncio_check.php` | Salva le modifiche (con moderazione). |
| `elimina_annuncio.php` | Cancella un annuncio + le sue immagini. |
| `toggle_venduto.php` | Cambia stato disponibile ↔ venduto. |
| `toggle_preferito.php` | Aggiunge/rimuove un prodotto dai preferiti. |
| `scrivi_recensione.php` | Salva una recensione (con moderazione). |
| `invia_messaggio.php` | Manda la mail al venditore (con Reply-To dell'acquirente). |
| `aggiorna_profilo.php` | Salva le modifiche al profilo. |

### File di supporto
| File | Contenuto |
|---|---|
| `funzioni_moderazione.php` | Funzioni `moderaTesto()` e `moderaImmagine()` (Sightengine). |
| `conf/db_config.php` | Connessione DB + funzioni `h()` (anti-XSS) e `limitaLunghezza()` + header di sicurezza. |

---

## 🔄 Come funziona il sito (flussi principali)

### 1. Registrazione e accesso
1. L'utente si registra con la mail istituzionale `@itiscuneo.edu.it`
2. Riceve una mail con un link/codice di verifica
3. Clicca il link → account attivato
4. Fa login → entra nella bacheca

### 2. Vendere un oggetto
1. "Crea annuncio" → inserisce nome, prezzo, descrizione, categoria, condizione, foto
2. I contenuti passano dalla moderazione automatica
3. L'annuncio appare nella bacheca di tutti

### 3. Comprare un oggetto
1. Sfoglia la bacheca o cerca/filtra per categoria
2. Apre il dettaglio del prodotto
3. Contatta il venditore tramite il form (gli arriva una mail)
4. Si accordano e si incontrano **a scuola** per lo scambio
5. Dopo lo scambio, lascia una **recensione a stelle** al venditore

---

## 💾 Schema Database

### Tabella `utenti`
| Campo | Tipo |
|---|---|
| id_utente | INT (PK) |
| username | VARCHAR |
| nome | VARCHAR |
| cognome | VARCHAR |
| email | VARCHAR |
| password | VARCHAR (hash bcrypt) |
| nome_scuola | VARCHAR |
| anno_scuola | INT |
| indirizzo | VARCHAR |
| token | TEXT (codice di verifica) |
| status | INT (`0` = non verificato, `1` = verificato, `2` = admin) |

### Tabella `prodotti`
| Campo | Tipo |
|---|---|
| id_prodotto | INT (PK) |
| id_utente_owner | INT (FK → utenti) |
| nome_prodotto | TEXT |
| prezzo | DECIMAL |
| descrizione | TEXT |
| categoria | VARCHAR(30) — Elettronica / Libri / Vestiti / Giochi / Eventi / Scuola / Appunti / Altro |
| condizione | VARCHAR(20) — Nuovo / Ottimo / Buono / Discreto |
| data_pubblicazione | DATE |
| status | INT (`0` = venduto, `1` = disponibile) |

### Tabella `recensioni`
| Campo | Tipo |
|---|---|
| id_recensione | INT (PK) |
| id_utente_scrive | INT (FK → utenti) |
| id_utente_riceve | INT (FK → utenti) |
| recensione | TEXT |
| voto | INT (1-5 stelle) |

### Tabella `preferiti`
| Campo | Tipo |
|---|---|
| id_utente | INT (FK → utenti) |
| id_prodotto | INT (FK → prodotti) |

> **Nota**: le immagini dei prodotti NON sono nel DB. Vengono salvate come file su un
> **Volume Railway** in `codice/img/prodotti/{id_prodotto}/1.png, 2.png, 3.png`.
> Il percorso si ricava dall'id del prodotto.
>
> **Nota**: la tabella `transazioni` è stata eliminata: lo scambio avviene dal vivo,
> non c'è nessuna transazione da tracciare in piattaforma.

---

## 👥 Ruoli del Gruppo

| Ruolo | Responsabile |
|---|---|
| Gestione utenti | |
| Gestione register/login | |
| Gestione DB | ROBRE |
| Gestione compravendita | |
| Grafica (HTML/CSS) | |
| Relazione/Presentazione | |
| Gestione Profilo | |

---

## 📧 Mail SwappITIS
```
swappitis.noreply@gmail.com
Swappitis89!
```

---

## 🚨 Operazioni da fare su Railway

### Variabili d'ambiente (Service → Variables)
```
MYSQLHOST, MYSQLPORT, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE   (DB, automatiche)
BREVO_API_KEY        → chiave API Brevo per invio mail
MAIL_FROM            → swappitis.noreply@gmail.com
SIGHTENGINE_USER     → 129878959
SIGHTENGINE_SECRET   → (la chiave segreta Sightengine)
```

### Volume per le immagini (Service → Volumes)
- Mount path: `/app/codice/img/prodotti` (file persistenti tra i deploy)

### Query SQL da eseguire sul DB
```sql
ALTER TABLE prodotti  ADD COLUMN condizione VARCHAR(20) DEFAULT NULL;
ALTER TABLE recensioni ADD COLUMN voto INT DEFAULT 5;
DROP TABLE IF EXISTS transizioni;
DROP TABLE IF EXISTS transazioni;

-- Tabella per il rate limiting del login (anti brute-force)
CREATE TABLE login_tentativi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45),
    momento DATETIME
);
```

---

# ✅ Funzionalità completate

- **Autenticazione**: login con `password_verify`, registrazione con hash bcrypt
- **Verifica account** via email (Brevo API) con link di attivazione
- **Annunci**: crea / modifica / elimina (con check login + ownership)
- **Immagini prodotto**: upload (max 3 PNG, 5MB) su Railway Volume + carosello con frecce nel dettaglio
- **Dettaglio prodotto** con form inline "contatta venditore" (mail con Reply-To)
- **Ricerca** per nome e descrizione
- **Categorie**: filtri sulla home + selezione in crea/modifica
- **Condizione** prodotto (Nuovo/Ottimo/Buono/Discreto)
- **Preferiti**: cuoricino sulle card + pagina dedicata
- **Segna come venduto / Riattiva**
- **Recensioni a stelle** (1-5) sul profilo del venditore + media voti
- **Profilo**: modifica completa di tutti i dati + visualizzazione recensioni ricevute
- **Moderazione automatica** (Sightengine) su testi e immagini di annunci, recensioni e registrazione
- **Counter dinamici** in homepage
- **Design responsive** con menu hamburger su mobile
- **Pagine informative** (Come funziona, Regolamento, Privacy, Chi siamo)
- **Pannello admin** per gestione immagini
- **Elimina account** (GDPR): l'utente cancella account + tutti i suoi dati (annunci, immagini, preferiti, recensioni), con conferma password
- **Rate limiting login**: max 5 tentativi falliti / 5 minuti per IP (anti brute-force)

---

# 🚧 Ancora da sistemare / migliorabile
- Niente di critico — il progetto è completo per lo scopo scolastico

---

# 💰 Idea futura: sostenibilità economica

Dato che il sito **non gestisce la compravendita** (avviene dal vivo tra studenti), non guadagna nulla
dalle vendite. Se il progetto dovesse "prendere il giro" nella scuola, un possibile modello per
coprire i costi (hosting, dominio, API) sarebbe una **piccola commissione per la pubblicazione degli annunci**.

**Attenzione**: una commissione di pochi centesimi per singolo annuncio NON è sostenibile, perché i
processori di pagamento (Stripe ~0,25€, PayPal ~0,35€ a transazione) si mangerebbero più del ricavato.
Modelli realistici:
- **Crediti / ricarica**: l'utente ricarica una volta (es. 5€) e pubblica scalando gettoni → una sola transazione
- **Abbonamento** mensile per annunci illimitati
- **Freemium**: primi annunci gratis, poi a pagamento

**Tecnicamente**: fattibile con Stripe Checkout (redirect → webhook di conferma → attivazione crediti),
funziona su Railway via HTTPS.

**Requisiti**: un titolare maggiorenne per l'account Stripe (gli sviluppatori sono maggiorenni ✓) e la
gestione fiscale dei ricavi. Da valutare con la scuola se il progetto diventa reale.

---

# 🔒 Note di sicurezza

### Protezione dati e accessi
- **Password hashate** con bcrypt (`password_hash` / `password_verify`), mai in chiaro
- **Prepared statements** in tutte le query → protezione da SQL injection
- **Check di login** su tutti gli endpoint sensibili
- **Check di ownership**: un utente può modificare/eliminare solo i propri annunci
- **Verifica email istituzionale** + conferma via token
- **Session regeneration** al login → anti session-fixation

### Protezione XSS e input
- **`h()`** (`htmlspecialchars`) su tutti gli output di dati degli utenti → anti XSS
- **`limitaLunghezza()`** sui campi di testo → anti-flood del DB
- **Validazione** di categoria, condizione, voto lato server

### Cookie e header HTTP
- Cookie di sessione `HttpOnly` + `Secure` + `SameSite=Strict`
- Header `Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`

### Moderazione contenuti
- **Sightengine API** modera testi (titolo, descrizione, recensioni, dati registrazione) e immagini. Fail-open se l'API non risponde.

### Credenziali
- Tutte le credenziali (DB, Brevo, Sightengine) in **variabili d'ambiente** Railway, mai nel codice

### Anti brute-force
- **Rate limiting** sul login: dopo 5 tentativi falliti in 5 minuti, l'IP viene bloccato temporaneamente (tabella `login_tentativi`)

### Aree riservate
- `gestione_immagini.php` accessibile solo agli **admin** (`status = 2`)
