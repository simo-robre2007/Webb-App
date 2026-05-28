<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwappITIS — Crea account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/codice/css/style.css">
</head>
<body>
<main class="auth-main">

<div class="auth-wrap auth-wrap-register">

    <form class="auth-card auth-card-wide" method="POST" action="registercheck.php">
        <a href="/index.php" class="link-back">← Torna al login</a>

        <h2>Crea il tuo account</h2>
        <p class="auth-card-sub">Bastano due minuti. Userai questo profilo per pubblicare i tuoi annunci.</p>

        <div class="form-grid">

            <label class="field">
                <span>Username</span>
                <input type="text" name="user" placeholder="es. marco.r" required>
            </label>

            <label class="field">
                <span>Email istituzionale</span>
                <input type="email" name="email" placeholder="nome.cognome@itiscuneo.edu.it" required>
            </label>

            <label class="field">
                <span>Nome</span>
                <input type="text" name="nome" placeholder="Marco" required>
            </label>

            <label class="field">
                <span>Cognome</span>
                <input type="text" name="cognome" placeholder="Rossi" required>
            </label>

            <label class="field field-full">
                <span>Password</span>
                <input type="password" name="password" placeholder="Almeno 6 caratteri" required>
            </label>

            <label class="field field-full">
                <span>Scuola</span>
                <select name="nome_scuola" required>
                    <option value="">-- Seleziona la scuola --</option>
                    <option value="ITIS M. DelPozzo">ITIS M. DelPozzo</option>
                    <option value="Liceo Peano">Liceo Peano</option>
                    <option value="ITES Bonelli">ITES Bonelli</option>
                </select>
            </label>

            <div class="field">
                <span>Anno scolastico</span>
                <div class="year-picker">
                    <?php foreach ([1, 2, 3, 4, 5] as $i => $anno): ?>
                        <input type="radio"
                               class="year-radio"
                               id="anno-<?= $anno ?>"
                               name="anno_scuola"
                               value="<?= $anno ?>"
                               <?= $i === 0 ? 'required' : '' ?>>
                        <label for="anno-<?= $anno ?>"><?= $anno ?>°</label>
                    <?php endforeach; ?>
                </div>
            </div>

            <label class="field">
                <span>Indirizzo</span>
                <select name="indirizzo" required>
                    <option value="">-- Seleziona --</option>
                    <option value="robotica">Robotica</option>
                    <option value="informatica">Informatica</option>
                    <option value="elettronica">Elettronica</option>
                    <option value="meccanica">Meccanica</option>
                    <option value="chimica">Chimica</option>
                </select>
            </label>

        </div>

        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] === 'errRegister') {
                echo '<div class="err">Registrazione fallita. Username o email già esistenti!</div>';
            }
            if ($_GET['msg'] === 'errEmail') {
                echo '<div class="err">L\'email deve essere istituzionale (@itiscuneo.edu.it).</div>';
            }
            if ($_GET['msg'] === 'datiVietati') {
                echo '<div class="err">Username, nome o cognome contengono contenuti non consentiti.</div>';
            }
            if ($_GET['msg'] === 'accettaDisclaimer') {
                echo '<div class="err">Devi accettare il disclaimer di responsabilità per registrarti.</div>';
            }
        }
        ?>

        <!-- Disclaimer responsabilità -->
        <div class="safety" style="margin: 8px 0;">
            <strong>Importante.</strong> SwappITIS è solo un punto d'incontro tra studenti: serve unicamente
            a mettere in contatto chi vende e chi compra. La compravendita e lo scambio avvengono
            <strong>direttamente e sotto la responsabilità dei due studenti coinvolti</strong>.
            Il sito e i suoi sviluppatori <strong>non sono responsabili</strong> di accordi, pagamenti,
            stato degli oggetti o eventuali problemi nati dagli scambi.
        </div>

        <label class="field" style="flex-direction: row; align-items: flex-start; gap: 8px;">
            <input type="checkbox" name="accetto" value="1" required style="width:auto; margin-top:3px;">
            <span style="text-transform: none; letter-spacing: 0; font-weight: 400;">
                Ho letto e accetto: la compravendita avviene a mio rischio, il sito serve solo a mettere in contatto.
            </span>
        </label>

        <button type="submit" class="btn btn-primary btn-block">Crea account</button>

        <p class="auth-fine">Cliccando "Crea account" accetti il regolamento d'istituto sull'uso della piattaforma.</p>
    </form>

</div>

</main>
</body>
</html>
