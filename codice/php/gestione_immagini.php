<?php
session_start();
include('../conf/db_config.php');

// 🔒 Solo admin (utenti con status = 2) possono accedere a questa pagina di gestione
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

// Verifico che l'utente sia admin
$id_utente = (int)$_SESSION['id_utente'];
$stmt = $conn->prepare("SELECT status FROM utenti WHERE id_utente = ?");
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || (int)$row['status'] !== 2) {
    // Non sei admin: ti rimando alla home
    header("Location: /codice/home.php");
    exit;
}

// Da qui in poi siamo sicuri: solo admin

if (!defined('DIR_BASE')) {
    define('DIR_BASE', dirname(__DIR__) . '/');
}

$dir_base = DIR_BASE . "img/prodotti/";

if (isset($_GET['delete'])) {
    $file = $_GET['delete'];

    // sicurezza: evita path esterni
    $realPath = realpath($file);

    if ($realPath && strpos($realPath, realpath($dir_base)) === 0) {
        unlink($realPath);
        echo "<p style='color:red;'>Immagine eliminata.</p>";
    }
}

if (!is_dir($dir_base)) {
    echo "<p>Cartella prodotti vuota o non esistente.</p>";
    exit;
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($dir_base)
);

echo "<h2>Lista immagini prodotti</h2>";

foreach ($iterator as $file) {

    if ($file->isFile()) {

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'])) {

            $path = str_replace(DIR_BASE, '/codice/', $file->getPathname());

            echo "<div style='margin-bottom:20px;border:1px solid #ccc;padding:10px;'>";

            echo "<img src='{$path}' style='max-width:200px;display:block;margin-bottom:10px;'>";

            echo "<p>{$path}</p>";

            echo "<a href='?delete=" . urlencode($file->getPathname()) . "'
                     onclick='return confirm(\"Eliminare immagine?\")'>
                     <button>Elimina</button>
                  </a>";

            echo "</div>";
        }
    }
}
?>
