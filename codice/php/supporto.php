<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

// Determina la sezione attiva (default: funzionamento)
$sezione = $_GET['sez'] ?? 'funzionamento';
$sezioni_valide = ['funzionamento', 'regolamento', 'privacy', 'contatti'];
if (!in_array($sezione, $sezioni_valide)) {
    $sezione = 'funzionamento';
}


<div class="support-page">
    <header class="page-head">
        <div>
            <h1>Centro Supporto</h1>
            <p>Trova risposte alle tue domande o contatta lo staff di SwappITIS.</p>
        </div>
    </header>

    <div class="support-container">
        <aside class="support-sidebar">
            <a href="supporto.php?sez=funzionamento" class="nav-tab <?= $sezione === 'funzionamento' ? 'active' : '' ?>">
                📖 Come funziona
            </a>
            <a href="supporto.php?sez=regolamento" class="nav-tab <?= $sezione === 'regolamento' ? 'active' : '' ?>">
                ⚖️ Regolamento
            </a>
            <a href="supporto.php?sez=privacy" class="nav-tab <?= $sezione === 'privacy' ? 'active' : '' ?>">
                🔒 Privacy Policy
            </a>
            <a href="supporto.php?sez=contatti" class="nav-tab <?= $sezione === 'contatti' ? 'active' : '' ?>">
                ✉️ Contatta lo Staff
            </a>
        </aside>

        <main class="support-content">
            
            <?php if ($sezione === 'funzionamento'): ?>
                <h2>Come funziona SwappITIS?</h2>
                <p class="lead">SwappITIS è il mercatino a km zero pensato esclusivamente per gli studenti del nostro istituto.</p>
                
                <h3>1. Crea un annuncio</h3>
                <p>Hai libri dell'anno scorso, una calcolatrice che non usi più o uno zaino ancora in ottimo stato? Clicca su "Crea annuncio", scatta una foto in formato PNG, inserisci un prezzo onesto e seleziona la categoria corretta.</p>

                <h3>2. Fatti contattare</h3>
                <p>I tuoi compagni di scuola vedranno il tuo annuncio nella pagina di ricerca. Se sono interessati, potranno vedere il tuo account e cercarti direttamente nei corridoi della scuola o tramite i contatti previsti per concludere l'affare.</p>

                <h3>3. Consegna a mano e Status</h3>
                <p>Vi incontrate a scuola durante la ricreazione o prima delle lezioni, scambiate l'oggetto e ricevi il pagamento. Una volta venduto, ricordati di andare su "I miei annunci" e cliccare su "Modifica" per impostare lo stato del prodotto su <strong>Venduto</strong>.</p>
            <?php endif; ?>

            <?php if ($sezione === 'regolamento'): ?>
                <h2>Regolamento della Community</h2>
                <p>Per garantire una convivenza civile e sicura all'interno dell'istituto, tutti gli utenti devono rispettare le seguenti regole:</p>
                
                <ul class="support-list">
                    <li><strong>Solo materiale scolastico:</strong> È consentito vendere esclusivamente libri, dispense, cancelleria, dispositivi elettronici per lo studio (PC, calcolatrici, tablet) o abbigliamento della scuola.</li>
                    <li><strong>Prezzi onesti:</strong> SwappITIS nasce per aiutarci a vicenda. Evita speculazioni o prezzi superiori al valore commerciale del bene.</li>
                    <li><strong>Comportamento rispettoso:</strong> Gli incontri per lo scambio devono avvenire nel rispetto del regolamento d'istituto. Comportamenti scorretti verranno segnalati alla presidenza con conseguente ban permanente dalla piattaforma.</li>
                    <li><strong>Foto reali:</strong> È vietato caricare immagini finte, offensive o non corrispondenti al prodotto reale.</li>
                </ul>
            <?php endif; ?>

            <?php if ($sezione === 'privacy'): ?>
                <h2>Privacy Policy</h2>
                <p>La tua privacy è importante. Trattiamo i tuoi dati nel rispetto delle normative vigenti all'interno della nostra scuola.</p>
                
                <h3>Quali dati raccogliamo?</h3>
                <p>Raccogliamo il tuo username, il tuo indirizzo di specializzazione/indirizzo di studio e il tuo anno scolastico per permettere agli acquirenti di capire in quale plesso o classe rintracciarti più facilmente.</p>

                <h3>Condivisione dei dati</h3>
                <p>I tuoi dati non saranno mai venduti a terzi o utilizzati per scopi pubblicitari. Rimangono all'interno del database sicuro del container cloud e sono visibili solo agli utenti registrati alla piattaforma.</p>
            <?php endif; ?>

            <?php if ($sezione === 'contatti'): ?>
                <h2>Contatta lo Staff</h2>
                <p>Qualcosa non funziona o vuoi segnalare un comportamento scorretto? Invia un messaggio direttamente agli amministratori dello studentato.</p>

                <?php if ($messaggio_inviato): ?>
                    <div class="support-success">
                        🎉 <strong>Messaggio inviato con successo!</strong> Lo staff prenderà in carico la tua richiesta il prima possibile.
                    </div>
                <?php endif; ?>

                <form class="support-form" method="POST" action="supporto.php?sez=contatti">
                    <label class="field">
                        <span>Oggetto della richiesta</span>
                        <input type="text" name="oggetto" placeholder="Es. Segnalazione bug, Problema caricamento foto..." required>
                    </label>

                    <label class="field">
                        <span>Il tuo messaggio</span>
                        <textarea name="messaggio" rows="6" placeholder="Descrivi qui dettagliatamente la tua richiesta..." required></textarea>
                    </label>

                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Invia Segnalazione</button>
                </form>
            <?php endif; ?>

        </main>
    </div>
</div>

<?php include('../template/footer.php'); ?>