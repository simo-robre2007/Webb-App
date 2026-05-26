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
| categoria | VARCHAR(30) — Elettronica / Libri / Vestiti / Giochi / Eventi / Scuola |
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
- **Auth**: login con `password_verify` + check verifica via email (Brevo API)
- **Verifica account** via link nella mail (auto-attivazione)
- **Annunci**: crea / modifica / elimina (con check login + ownership)
- **Dettaglio prodotto** con galleria di immagini cliccabili + bottone "Contatta venditore" (mailto)
- **Immagini prodotto**: upload (max 3 PNG, 5MB l'una) su Railway Volume, visibili su home/annunci/dettaglio/ricerca
- **Ricerca** prodotti per nome (`ricerca.php` con immagini)
- **Categorie**: filtro chips sulla home + dropdown in crea/modifica annuncio
- **Counter dinamici** nell'index (studenti / annunci / scuole)
- Design SwappITIS applicato a tutte le pagine

---

# 🚨 OPERAZIONI DA FARE SU RAILWAY (DB)

⚠️ Prima di pushare le modifiche su categorie, eseguire questa query sul DB MySQL di Railway:

```sql
ALTER TABLE prodotti ADD COLUMN categoria VARCHAR(30) DEFAULT NULL;
```

Senza questa colonna, le query di home e crea/modifica annuncio falliscono.

**Opzionale**: popolare i prodotti esistenti con una categoria, ad esempio:
```sql
UPDATE prodotti SET categoria = 'Libri'       WHERE id_prodotto IN (1, 12);
UPDATE prodotti SET categoria = 'Elettronica' WHERE id_prodotto IN (3, 6, 7, 10);
UPDATE prodotti SET categoria = 'Vestiti'     WHERE id_prodotto IN (5, 9, 11);
UPDATE prodotti SET categoria = 'Scuola'      WHERE id_prodotto IN (2, 4, 8);
```
*(personalizza con i tuoi id reali)*

Categorie disponibili: **Elettronica · Libri · Vestiti · Giochi · Eventi · Scuola**

---

# 🚧 Ancora da fare

## 1. Foto profilo utente
Il pulsante "Aggiorna dati" del profilo punta a `aggiorna_profilo.php` che è **vuoto**.
Bisogna scriverlo: deve gestire modifica username/email/password + upload avatar.

- Aggiungere su Railway: `ALTER TABLE utenti ADD COLUMN avatar VARCHAR(255) DEFAULT NULL;`
- Oppure (semplice, come per i prodotti): salvare il file in `codice/img/utenti/{id_utente}.png` e ricavare il path dall'ID

## 2. Profilo: modifica completa
Per ora `aggiorna_profilo.php` non aggiorna niente. Quando lo si scrive, includere anche modifica di nome, cognome, scuola, anno, indirizzo (non solo username/email/password).

---

# 🔍 Funzionalità future (priorità bassa)

- **Tag condizione** sulle card (Nuovo / Ottimo / Buono / Discreto)
- **Sistema preferiti**: la tabella `preferiti` esiste, mancano i pulsanti "♥" nella UI
- **Sistema recensioni**: la tabella esiste, manca tutta la UI
- **Pagina venduti / cronologia transazioni**
- **Ricerca avanzata**: cercare anche nella descrizione, non solo nel nome

---

# 🔒 Note di sicurezza

Per semplicità non abbiamo usato `htmlspecialchars()` nelle stampe. Per un progetto in produzione vero, tutti gli output di valori dal DB o dagli utenti andrebbero protetti contro attacchi XSS. Per il progetto scolastico va bene così.

---