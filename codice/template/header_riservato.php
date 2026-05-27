<?php
session_start();

// Se l'utente non è loggato, lo rimando alla pagina di login
if (!isset($_SESSION['login'])) {
    header("Location: /index.php");
    exit;
}

// Iniziale dell'username per l'avatar
$_iniziale_avatar = strtoupper(mb_substr($_SESSION['username'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwappITIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/codice/css/style.css">
</head>
<body>
<div class="app">

<header class="nav">
    <div class="nav-inner">
        <a class="nav-logo-btn" href="/codice/home.php">
            <?php include(__DIR__ . '/logo.php'); ?>
        </a>

        <form class="search" action="/codice/php/ricerca.php" method="GET" role="search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input type="text" name="q" placeholder="Cerca libri, cuffie, calcolatrici…">
            <button type="submit" class="search-btn" aria-label="Cerca">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>

        <button class="hamburger-btn" aria-label="Menu" onclick="event.stopPropagation(); document.body.classList.toggle('menu-open')">
            <span></span><span></span><span></span>
        </button>
        <script>
            // Chiude il menu hamburger quando si clicca fuori
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.hamburger-btn') && !e.target.closest('.nav-links')) {
                    document.body.classList.remove('menu-open');
                }
            });
        </script>

        <nav class="nav-links">
            <a class="nav-link" href="/codice/home.php">Home</a>
            <a class="nav-link" href="/codice/php/preferiti.php">♥ Preferiti</a>
            <a class="nav-link" href="/codice/php/annunci.php">I tuoi annunci</a>
            <a class="nav-link" href="/codice/php/profilo.php">
                <span class="avatar"><?= $_iniziale_avatar ?></span>
                Profilo
            </a>
            <a class="nav-link nav-link-quiet" href="/index.php">Esci</a>
        </nav>

        <div class="footer-col links-col">
            <h4>Informazioni</h4>
            <ul>
                <li><a href="/codice/supporto.php?sez=funzionamento">Come funziona</a></li>
                <li><a href="/codice/supporto.php?sez=regolamento">Regolamento</a></li>
                <li><a href="/codice/supporto.php?sez=privacy">Privacy Policy</a></li>
                <li><a href="/codice/supporto.php?sez=chi_siamo">Chi siamo</a></li>
            </ul>
        </div>
    </div>
</header>

<main class="main">
