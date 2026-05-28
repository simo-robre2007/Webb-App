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
| categoria | VARCHAR(30) — Elettronica / Libri / Vestiti / Giochi / Eventi / Scuola / Appunti |
| condizione | VARCHAR(20) — Nuovo / Ottimo / Buono / Discreto |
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
| voto | INT (1-5 stelle) |

### Tabella `preferiti`
| Campo | Tipo |
|---|---|
| id_utente | INT (FK) |
| id_prodotto | INT (FK) |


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

---

# 🚨 OPERAZIONI DA FARE SU RAILWAY (DB)

Prima di pushare gli ultimi cambiamenti, eseguire sul DB MySQL di Railway:

```sql
-- Condizione prodotti (Nuovo/Ottimo/Buono/Discreto)
ALTER TABLE prodotti ADD COLUMN condizione VARCHAR(20) DEFAULT NULL;

-- Voto a stelle nelle recensioni (1-5)
ALTER TABLE recensioni ADD COLUMN voto INT DEFAULT 5;
```

Senza queste colonne i relativi form falliscono.
Per popolare la condizione dei prodotti esistenti, basta entrare in "Modifica" e selezionarla.

---

# 🔍 Funzionalità future (priorità bassa)

- **Ricerca avanzata**: cercare anche nella descrizione (in corso, lo fa un compagno)
- **Pagina venduti separata**: per ora i venduti restano in "I tuoi annunci" con etichetta "Venduto"
- **Cronologia transazioni**: tracciare chi ha comprato cosa (richiede flusso di acquisto in-app)
- **Sistema rating numerico** nelle recensioni (per ora solo testo)

---

# 🔒 Note di sicurezza

Per semplicità non abbiamo usato `htmlspecialchars()` nelle stampe. Per un progetto in produzione vero, tutti gli output di valori dal DB o dagli utenti andrebbero protetti contro attacchi XSS. Per il progetto scolastico va bene così.

---








allora ho provato ad aggiungere le recensioni, ma noi quando avevamo creato la tabella recensioni all'inizio avevamo messo che erano da utente a utente, quindi ora recensisci il venditore non il prodotto, secondo me va anche bene, dato che non siamo come amazon che vende il prodotto piu volte ma son cose singole. quindi bho secondo me va bene cosi, se il venditore è affidabile ti fidi. Ti va bene?
si ci sta, bisogna solo creare una nuova colonna  scisi ho gia il comando ora lo faccio :) top