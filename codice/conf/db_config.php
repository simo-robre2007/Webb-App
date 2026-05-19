<?php
$servername = getenv('MYSQLHOST');
$port       = getenv('MYSQLPORT');
$username   = getenv('MYSQLUSER');
$password   = getenv('MYSQLPASSWORD');
$dbname     = getenv('MYSQLDATABASE');

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Definisce la radice assoluta del progetto sul server (es. /app/ o /var/www/html/)
define('DIR_BASE', dirname(__DIR__) . '/');
?>
