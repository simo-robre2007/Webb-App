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
| Grafica (HTML/CSS) | sara |
| Relazione/Presentazione | |
| Gestione Profilo | FINO - ERIC - BORIZ - BERNARDI |










# COSE DA FARE
- modificare card dei prodotti: - no data pubblicazione
                                - fare join con tabella utenti per nome e indirizzo *
                                - renderlo un grande button tutto cliccabile

- info prodotti: - immagine
                 - nome prdotto
                 - descizione
                 - prezzo
                 - utene owner

- aggiustare il login -> se non metti nulla non fa nulla

- modifica prodotti
- elimina prodotti
- crea prodotti

- profilo