<?php
session_start();
include('../conf/db_config.php');

// 1. Login obbligatorio
if (!isset($_SESSION['id_utente'])) {
    header("Location: /index.php");
    exit;
}

$id_utente = (int)$_SESSION['id_utente'];

// 2. Recupero campi dal form (con limite di lunghezza per evitare abuse)
$username           = limitaLunghezza($_POST['username']    ?? '', 30);
$email              = limitaLunghezza($_POST['email']       ?? '', 100);
$nome               = limitaLunghezza($_POST['nome']        ?? '', 30);
$cognome            = limitaLunghezza($_POST['cognome']     ?? '', 30);
$nome_scuola        = limitaLunghezza($_POST['nome_scuola'] ?? '', 50);
$anno_scuola        = (int)($_POST['anno_scuola'] ?? 0);
$indirizzo          = limitaLunghezza($_POST['indirizzo']   ?? '', 30);
$nuova_password     = $_POST['nuova_password']    ?? '';
$conferma_password  = $_POST['conferma_password'] ?? '';
$password_attuale   = $_POST['password_attuale']  ?? '';

// 3. Validazione base: campi obbligatori non vuoti
if ($username === '' || $email === '' || $nome === '' || $cognome === '' ||
    $nome_scuola === '' || $anno_scuola < 1 || $indirizzo === '' || $password_attuale === '') {
    header("Location: ./profilo.php?msg=campiVuoti");
    exit;
}

// 4. Recupero la password (hashata) dell'utente attuale per verificarla
$stmt = $conn->prepare("SELECT password FROM utenti WHERE id_utente = ?");
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || !password_verify($password_attuale, $row['password'])) {
    header("Location: ./profilo.php?msg=passwordSbagliata");
    exit;
}

// 5. Check duplicati username/email (escludendo l'utente corrente)
$stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE (username = ? OR email = ?) AND id_utente != ?");
$stmt->bind_param("ssi", $username, $email, $id_utente);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    header("Location: ./profilo.php?msg=duplicato");
    exit;
}
$stmt->close();

// 6. Gestione nuova password (se l'utente la vuole cambiare)
$cambia_password = ($nuova_password !== '');
if ($cambia_password) {
    if ($nuova_password !== $conferma_password) {
        header("Location: ./profilo.php?msg=passwordMismatch");
        exit;
    }
    $hash_nuovo = password_hash($nuova_password, PASSWORD_DEFAULT);
}

// 7. UPDATE in DB (due varianti a seconda che si cambi o no la password)
if ($cambia_password) {
    $stmt = $conn->prepare(
        "UPDATE utenti
         SET username = ?, email = ?, nome = ?, cognome = ?,
             nome_scuola = ?, anno_scuola = ?, indirizzo = ?, password = ?
         WHERE id_utente = ?"
    );
    $stmt->bind_param("sssssissi",
        $username, $email, $nome, $cognome,
        $nome_scuola, $anno_scuola, $indirizzo, $hash_nuovo, $id_utente
    );
} else {
    $stmt = $conn->prepare(
        "UPDATE utenti
         SET username = ?, email = ?, nome = ?, cognome = ?,
             nome_scuola = ?, anno_scuola = ?, indirizzo = ?
         WHERE id_utente = ?"
    );
    $stmt->bind_param("sssssisi",
        $username, $email, $nome, $cognome,
        $nome_scuola, $anno_scuola, $indirizzo, $id_utente
    );
}
$stmt->execute();
$stmt->close();

// 8. Sessione aggiornata (così navbar e avatar mostrano subito i nuovi dati)
$_SESSION['username']    = $username;
$_SESSION['email']       = $email;
$_SESSION['nome']        = $nome;
$_SESSION['cognome']     = $cognome;
$_SESSION['nome_scuola'] = $nome_scuola;
$_SESSION['anno_scuola'] = $anno_scuola;
$_SESSION['indirizzo']   = $indirizzo;

// 9. Torna al profilo con messaggio di successo
header("Location: ./profilo.php?aggiornato=1");
exit;
?>
