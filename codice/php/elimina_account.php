<?php
session_start();
include('../conf/db_config.php');

// Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id  = (int)$_SESSION['id_utente'];
$pwd = $_POST['password_conferma'] ?? '';

// 1. Verifica password (sicurezza: non basta essere loggati, serve la password)
$stmt = $conn->prepare("SELECT password FROM utenti WHERE id_utente = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || !password_verify($pwd, $row['password'])) {
    header("Location: ./profilo.php?msg=passwordSbagliata");
    exit;
}

// 2. Cancello le immagini dei miei prodotti dal volume
$res = $conn->query("SELECT id_prodotto FROM prodotti WHERE id_utente_owner = $id");
while ($p = $res->fetch_assoc()) {
    $d = DIR_BASE . "img/prodotti/" . (int)$p['id_prodotto'] . "/";
    if (is_dir($d)) {
        foreach (glob($d . "*") as $f) unlink($f);
        rmdir($d);
    }
}

// 3. Cancello i dati dal DB nell'ordine giusto (rispettando le foreign key)
$conn->begin_transaction();
try {
    // preferiti: i miei + quelli che altri hanno messo sui miei prodotti
    $conn->query("DELETE FROM preferiti
                  WHERE id_utente = $id
                     OR id_prodotto IN (SELECT id_prodotto FROM prodotti WHERE id_utente_owner = $id)");
    // recensioni: scritte da me o ricevute da me
    $conn->query("DELETE FROM recensioni WHERE id_utente_scrive = $id OR id_utente_riceve = $id");
    // i miei prodotti
    $conn->query("DELETE FROM prodotti WHERE id_utente_owner = $id");
    // infine l'utente
    $conn->query("DELETE FROM utenti WHERE id_utente = $id");
    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    header("Location: ./profilo.php?msg=erroreElimina");
    exit;
}

// 4. Distruggo la sessione e torno al login
session_unset();
session_destroy();
header("Location: /index.php?msg=accountEliminato");
exit;
?>
