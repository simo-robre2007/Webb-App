<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

// Determina la sezione attiva (default: funzionamento)
$sezione = $_GET['sez'] ?? 'funzionamento';
$sezioni_valide = ['funzionamento', 'regolamento', 'privacy', 'chi_siamo'];

if (!in_array($sezione, $sezioni_valide)) {
    $sezione = 'funzionamento';
}
?>

<div class="support-page">
    <header class="page-head">
        <div>
            <h1>Centro Supporto</h1>
            <p>Tutto quello che devi sapere su SwappITIS.</p>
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
            <a href="supporto.php?sez=chi_siamo" class="nav-tab <?= $sezione === 'chi_siamo' ? 'active' : '' ?>">
                👋 Chi siamo
            </a>
        </aside>

        <main class="support-content">
            
            <?php if ($sezione === 'funzionamento'): ?>
                <h2>Come funziona SwappITIS?</h2>
                <p class="lead">SwappITIS è il mercatino a km zero pensato esclusivamente per gli studenti del nostro istituto.</p>
                
                <h3>1. Pubblica il tuo annuncio</h3>
                <p>Hai libri dell'anno scorso, una calcolatrice che non usi più o appunti preziosi? Clicca sul pulsante per creare un annuncio, scatta una foto chiara (in formato PNG), scegli un prezzo onesto e seleziona la categoria.</p>

                <h3>2. Trova un accordo</h3>
                <p>I tuoi compagni vedranno il tuo annuncio nella bacheca. Potranno vedere il tuo username, il tuo anno e il tuo indirizzo di studio per capire facilmente dove trovarti (ad esempio durante la ricreazione o al cambio dell'ora).</p>

                <h3>3. Scambio a mano, di persona</h3>
                <p>Su SwappITIS <strong>non si paga online</strong> e non ci sono commissioni: la piattaforma serve solo a far incontrare chi vende e chi compra. Una volta trovato l'accordo via email, vi vedete <strong>a scuola</strong> (durante la ricreazione, al cambio dell'ora o all'uscita), controllate l'oggetto dal vivo e vi scambiate <strong>prodotto e contanti direttamente a mano</strong>.</p>
                <p>Questo significa che è tutto basato sulla <strong>fiducia tra studenti</strong>: niente carte di credito, niente dati di pagamento salvati, nessun rischio di truffe online.</p>

                <h3>4. Lascia una recensione</h3>
                <p>Dopo lo scambio, vai sul profilo della persona con cui hai trattato e <strong>lasciale una recensione con un voto da 1 a 5 stelle</strong>. Più recensioni positive ha un utente, più gli altri si fideranno di lui. È così che costruiamo una community sicura e affidabile.</p>

                <h3>5. Segna come venduto</h3>
                <p>Quando hai venduto un oggetto, ricordati di aggiornare l'annuncio impostandolo su <strong>Venduto</strong> dalla tua area personale, così sparisce dalla bacheca e non ricevi più messaggi.</p>
            <?php endif; ?>

            <?php if ($sezione === 'regolamento'): ?>
                <h2>Regolamento della Community</h2>
                <p>Per mantenere un ambiente sicuro e utile per tutti, ti chiediamo di rispettare queste semplici regole scolastiche:</p>
                
                <ul class="support-list">
                    <li><strong>Solo materiale scolastico:</strong> È consentito scambiare esclusivamente libri, dispense, strumenti per il disegno, calcolatrici, PC, tablet o abbigliamento scolastico/sportivo.</li>
                    <li><strong>Prezzi equi:</strong> Questa piattaforma nasce per aiutarci a vicenda e risparmiare. Non sono ammesse speculazioni o vendite a scopo di lucro eccessivo.</li>
                    <li><strong>Rispetto reciproco:</strong> Gli scambi devono avvenire senza disturbare le lezioni. Qualsiasi comportamento scorretto, truffa o linguaggio offensivo comporterà l'esclusione dalla piattaforma.</li>
                    <li><strong>Nessun oggetto vietato:</strong> È severamente vietato pubblicare annunci di oggetti illegali, pericolosi o non conformi al regolamento d'istituto.</li>
                </ul>
            <?php endif; ?>

            <?php if ($sezione === 'privacy'): ?>
                <h2>Privacy Policy</h2>
                <p>La trasparenza è fondamentale. Ecco come gestiamo i tuoi dati all'interno della scuola.</p>
                
                <h3>Quali dati raccogliamo?</h3>
                <p>Per farti utilizzare SwappITIS salviamo solo le informazioni strettamente necessarie: il tuo username, il tuo anno di corso, l'indirizzo di specializzazione e, ovviamente, gli annunci che pubblichi.</p>

                <h3>Chi può vedere i miei dati?</h3>
                <p>I tuoi dati sono visibili solo agli altri studenti registrati e loggati sulla piattaforma. Nessuna informazione è indicizzata su Google o visibile all'esterno della scuola.</p>

                <h3>I tuoi dati sono al sicuro</h3>
                <p>Non vendiamo i tuoi dati a terzi e non li usiamo per mandarti pubblicità. Il database è ospitato su server sicuri e puoi richiedere l'eliminazione del tuo account e di tutti i tuoi annunci in qualsiasi momento contattando gli amministratori.</p>
            <?php endif; ?>

            <?php if ($sezione === 'chi_siamo'): ?>
                <h2>Chi siamo</h2>
                <p class="lead">Un progetto fatto da studenti, per gli studenti.</p>
                
                <p>SwappITIS nasce da un'idea semplice: ogni anno sprechiamo soldi per comprare materiale nuovo, mentre gli armadietti e gli zaini dei nostri compagni più grandi sono pieni di libri e strumenti in perfette condizioni che non vengono più usati.</p>

                <h3>Il nostro obiettivo</h3>
                <p>Vogliamo promuovere l'economia circolare all'interno della nostra scuola. Riutilizzare un libro o un compasso non fa bene solo al portafoglio, ma anche all'ambiente, riducendo gli sprechi e la carta.</p>

                <h3>Unisciti a noi</h3>
                <p>Che tu stia cercando di recuperare qualche soldo dal vecchio zaino o che tu abbia bisogno del libro di matematica a metà prezzo, sei nel posto giusto. Fai girare la voce e aiutaci a far crescere la community!</p>
            <?php endif; ?>

        </main>
    </div>
</div>

<?php include('../template/footer.php'); ?>