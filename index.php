<?php
session_start();
session_unset();
session_destroy();

include('./codice/conf/db_config.php');

// Counter dinamici per la sezione "auth-stats"
$res_utenti = $conn->query("SELECT COUNT(*) AS tot FROM utenti WHERE status >= 1");
$n_utenti = $res_utenti ? (int)$res_utenti->fetch_assoc()['tot'] : 0;

$res_prodotti = $conn->query("SELECT COUNT(*) AS tot FROM prodotti WHERE status = 1");
$n_prodotti = $res_prodotti ? (int)$res_prodotti->fetch_assoc()['tot'] : 0;

// Escludo NULL e stringhe vuote: contano come scuole solo i valori validi
$res_scuole = $conn->query("SELECT COUNT(DISTINCT nome_scuola) AS tot FROM utenti WHERE nome_scuola IS NOT NULL AND TRIM(nome_scuola) != ''");
$n_scuole = $res_scuole ? (int)$res_scuole->fetch_assoc()['tot'] : 0;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwappITIS — Accedi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/codice/css/style.css">
</head>
<body>
<main class="auth-main">

<div class="auth-wrap">

    <div class="auth-side">
        <?php include('./codice/template/logo.php'); ?>

        <h1 class="auth-hero">
            Il mercatino<br>
            <span class="hero-em">della tua scuola.</span>
        </h1>
        <p class="auth-sub">Compra e vendi libri, calcolatrici, cuffie e tutto quello che ti serve — direttamente tra studenti dell'ITIS.</p>

        <div class="auth-stats">
            <div><strong><?= $n_utenti ?></strong><span>studenti</span></div>
            <div><strong><?= $n_prodotti ?></strong><span>annunci</span></div>
            <div><strong><?= $n_scuole ?></strong><span>scuole</span></div>
        </div>

        <div class="sticker sticker-1">📚 Trova ciò che ti serve</div>
        <div class="sticker sticker-2">🤝 Tra studenti</div>
    </div>

    <form class="auth-card" method="POST" action="./codice/php/logincheck.php">
        <h2>Accedi</h2>
        <p class="auth-card-sub">Bentornato. Continua a fare affari con i tuoi compagni.</p>

        <label class="field">
            <span>Username</span>
            <input type="text" name="user" placeholder="es. marco.r" autocomplete="username" required>
        </label>

        <label class="field">
            <span>Password</span>
            <input type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </label>

        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] === 'errlogin') {
                echo '<div class="err">Credenziali non valide. Riprova!</div>';
            }
            if ($_GET['msg'] === 'registrato') {
                echo '<div class="alert-success">Registrazione completata! Ora puoi accedere.</div>';
            }
            if ($_GET['msg'] === 'accountEliminato') {
                echo '<div class="alert-success">Account eliminato. Ci dispiace vederti andare via!</div>';
            }
            if ($_GET['msg'] === 'troppiTentativi') {
                echo '<div class="err">Troppi tentativi di accesso falliti. Riprova tra qualche minuto.</div>';
            }
        }
        ?>

        <button type="submit" class="btn btn-primary btn-block">Entra</button>

        <div class="auth-divider"><span>oppure</span></div>

        <a href="./codice/php/register.php" class="btn btn-ghost btn-block">Crea account</a>

        <p class="auth-fine">Solo studenti con email @itiscuneo.edu.it</p>
    </form>

</div>

</main>
</body>
</html>
