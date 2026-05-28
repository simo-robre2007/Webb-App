# 🎤 Scaletta presentazione SwappITIS

> Due presentatori. Prima parla **TU** (grafica, accesso, profilo, annunci),
> poi passi la parola a **ROBRE** (bacheca, ricerca, database, parte tecnica).

---

# 🟢 PARTE 1 — TU
### (grafica · login · registrazione · profilo utente · annunci)

## 1. Introduzione *(schermata login aperta)*
- "SwappITIS è un **mercatino online tipo Vinted**, ma solo per gli studenti del nostro ITIS"
- "Serve a comprare e vendere usato tra studenti: libri, calcolatrici, elettronica…"
- "Lo scambio avviene **dal vivo a scuola**, il sito mette solo in contatto le persone"
- "È **online davvero** su Railway: swappitis.up.railway.app"

## 2. Login e design *(mostra la pagina)*
- "Mi sono occupato della **grafica**: design pulito e moderno, stile Vinted"
- "Accesso riservato: solo chi ha la **mail istituzionale** può registrarsi"
- Fai notare i **contatori reali** in basso (studenti / annunci / scuole)
- "Il sito è anche **responsive**: funziona bene da telefono con menu a panino"

## 3. Registrazione + verifica email *(clicca 'Crea account')*
- Mostra il form (scuola, anno, indirizzo)
- "Quando ti registri ricevi una **vera email di conferma** con un link"
- "La password viene salvata **criptata**, mai in chiaro"
- Fai notare il **disclaimer di responsabilità** da accettare

## 4. Crea annuncio *(clicca '+ Crea annuncio')*
- Compila un annuncio dal vivo (nome, prezzo, descrizione, categoria, condizione)
- Carica 2-3 foto → mostra che funzionano
- **Effetto wow**: prova a scrivere una **parolaccia** → il sito la blocca con la moderazione automatica
- *(la parte tecnica della moderazione la spiega Robre dopo)*

## 5. Dettaglio prodotto *(apri un annuncio)*
- Mostra il **carosello immagini** con le frecce
- "Si può contattare il venditore: gli arriva una **mail**, e quando risponde la risposta torna direttamente a chi ha scritto"

## 6. I tuoi annunci *(vai su 'I tuoi annunci')*
- "Da qui gestisci i tuoi: **Modifica**, **Elimina**, o **Segna come venduto**"

## 7. Profilo + Recensioni a stelle *(vai sul profilo)*
- "Ogni utente ha un profilo con le **recensioni a stelle** (1-5)"
- "Dopo uno scambio lasci un voto: così sai di chi ti puoi fidare — idea della prof!"
- Mostra la media stelle in cima
- "C'è anche il pulsante **elimina account** che cancella tutti i dati (GDPR)"

### 👉 "Ora passo la parola a Robre per la parte di ricerca e tecnica"

---

# 🔵 PARTE 2 — ROBRE
### (bacheca · ricerca · database · sicurezza · chiusura)

## 8. Home / Bacheca *(torna alla home)*
- "Qui si vedono tutti gli annunci disponibili, 4 per riga"
- Mostra i **filtri per categoria** (clicca un paio di chip)
- Mostra il **cuoricino dei preferiti** e la pagina preferiti

## 9. Ricerca *(usa la barra in alto)*
- Cerca una parola → mostra i risultati
- "La ricerca cerca sia nei **titoli** che nelle **descrizioni**"

## 10. Database e struttura *(con schema.md sotto mano)*
- "Mi sono occupato del **database**: 4 tabelle — utenti, prodotti, recensioni, preferiti"
- "Le immagini non sono nel DB ma su un **volume persistente** di Railway; nel DB salviamo solo il percorso"
- "Tutte le query usano **prepared statements** → niente SQL injection"
- "Deploy automatico: ogni `git push` aggiorna il sito online da solo"

## 11. Sicurezza e moderazione *(parla)*
- "**Moderazione automatica** con l'API Sightengine: controlla testi e immagini di annunci, recensioni e registrazione (blocca volgarità, armi, droga, nudità…)"
- "Sicurezza: password con bcrypt, protezione anti-XSS, cookie sicuri, **rate limiting** contro i tentativi di accesso ripetuti"

## 12. Chiusura
- "Tecnologie: PHP, MySQL, HTML, CSS + API esterne (Brevo per le mail, Sightengine per la moderazione)"
- "Idea futura: una piccola commissione per sostenere i costi se il sito cresce"
- "Lavoro di squadra con **Git e GitHub**, ruoli divisi nel gruppo"

---

## ✅ Checklist tecnica PRIMA di iniziare
1. **Accedi con un account già pronto** prima di salire (non fare il login a freddo davanti a tutti)
2. Tieni pronti **2 account** (uno tuo, uno "venditore") per mostrare contatto/recensione tra utenti diversi
3. Verifica che ci siano **già annunci con foto** nella bacheca (se è vuota fa brutto)
4. Apri il sito **prima** così Railway è "sveglio" (sul free tier è lento al primo caricamento)
5. Prepara una **frase volgare** già pronta da testare nella moderazione dal vivo (effetto wow)

---

## 🗣️ Frasi jolly se la prof fa domande

- **"Come guadagnate?"** → "Per ora niente, ma abbiamo pensato a un modello a crediti/abbonamento via Stripe se il sito cresce."
- **"È sicuro?"** → "Password con bcrypt, prepared statements, moderazione automatica, rate limiting, cookie protetti."
- **"E i minorenni?"** → "Useremmo il sito previo accordo con la scuola per la parte privacy; gli sviluppatori sono maggiorenni."
- **"Le immagini dove finiscono?"** → "Su un volume persistente di Railway, non nel database; nel DB salviamo solo il percorso."
- **"Perché non gestite voi la vendita?"** → "Scelta voluta: scambio dal vivo a scuola, niente pagamenti online da gestire, meno responsabilità."
