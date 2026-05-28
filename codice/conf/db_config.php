<?php
/* ============================================================
   HEADER DI SICUREZZA HTTP
   Impostati prima di qualunque output per essere applicati
============================================================ */
if (!headers_sent()) {
    // Forza HTTPS (HSTS) per 1 anno
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
    // Impedisce di "indovinare" il tipo di file via content sniffing
    header("X-Content-Type-Options: nosniff");
    // Niente iframe per evitare clickjacking
    header("X-Frame-Options: DENY");
    // Non mandiamo informazioni di referer ai siti esterni
    header("Referrer-Policy: strict-origin-when-cross-origin");
    // Disabilita feature browser non usate (geo, microfono, fotocamera)
    header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
}

/* ============================================================
   COOKIE DI SESSIONE SICURI
   Va impostato PRIMA di session_start() per avere effetto
============================================================ */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);   // JS non puo' leggere il cookie sessione
    ini_set('session.cookie_secure',   1);   // Cookie inviato solo via HTTPS
    ini_set('session.cookie_samesite', 'Strict'); // Anti-CSRF
    ini_set('session.use_strict_mode', 1);   // Rifiuta session id non generati dal server
    ini_set('session.use_only_cookies',1);   // Niente session id nell'URL
}

/* ============================================================
   CONNESSIONE DB
============================================================ */
$servername = getenv('MYSQLHOST');
$port       = getenv('MYSQLPORT');
$username   = getenv('MYSQLUSER');
$password   = getenv('MYSQLPASSWORD');
$dbname     = getenv('MYSQLDATABASE');

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Forza UTF-8 (utile per nomi con accenti)
$conn->set_charset("utf8mb4");

// Radice assoluta del progetto sul server (es. /app/codice/)
define('DIR_BASE', dirname(__DIR__) . '/');

/* ============================================================
   FUNZIONI HELPER DI SICUREZZA
============================================================ */
/**
 * Sanifica un output da mostrare in HTML (anti-XSS).
 * Uso: <?= h($variabile_da_DB) ?>
 */
if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

/**
 * Limita la lunghezza di una stringa (anti-flood del DB).
 * Tronca senza errori se troppo lunga.
 */
if (!function_exists('limitaLunghezza')) {
    function limitaLunghezza($str, $max) {
        return mb_substr(trim($str), 0, $max);
    }
}

/**
 * Converte un'immagine caricata (JPEG / PNG / WEBP) in PNG e la salva.
 * Ritorna true se è andata, false altrimenti.
 * Così accettiamo più formati ma sul disco salviamo sempre .png
 * (la visualizzazione cerca sempre 1.png / 2.png / 3.png).
 */
if (!function_exists('salvaImmaginePng')) {
    function salvaImmaginePng($file_tmp, $destinazione) {
        $info = getimagesize($file_tmp);   // legge il tipo REALE dal contenuto, non dall'estensione
        if ($info === false) return false;

        switch ($info['mime']) {
            case 'image/jpeg': $img = imagecreatefromjpeg($file_tmp); break;
            case 'image/png':  $img = imagecreatefrompng($file_tmp);  break;
            case 'image/webp': $img = imagecreatefromwebp($file_tmp); break;
            default: return false; // formato non supportato
        }
        if (!$img) return false;

        $ok = imagepng($img, $destinazione);  // salva sempre come PNG
        imagedestroy($img);
        return $ok;
    }
}
?>
