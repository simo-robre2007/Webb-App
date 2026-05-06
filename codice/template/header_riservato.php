<?php
session_start();

// Se l'utente non è loggato, lo rimando alla pagina di login
if (!isset($_SESSION['login'])) {
    header("Location: /index.php");
    exit;
}
?>
<header class="navbar">
    <!-- Logo a sinistra -->
    <div class="nav-left">
        <a href="/codice/home.php" class="logo"> LOGO </a>
    </div>

    <!-- Barra di ricerca al centro -->
    <div class="nav-center">
        <form action="/codice/php/ricerca.php" method="GET">
            <input type="text" name="q" placeholder="Cerca prodotti..." required>
            <button type="submit">🔍</button>
        </form>
    </div>

    <!-- Pulsanti a destra -->
    <div class="nav-right">
        <a href="/codice/php/annunci.php" class="nav-btn">I tuoi annunci</a>
        <a href="/codice/php/profilo.php" class="nav-btn">Profilo</a>
        <?php
            if(isset($_SESSION['login'])) {
                echo '<a href="/index.php" class="nav-btn logout">Esci</a>';
            }
        ?>
    </div>
</header>