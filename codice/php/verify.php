<?php
include('../conf/db_config.php');

// Token puo' arrivare via GET (link nella mail) oppure POST (form qui sotto)
$token = $_POST['token'] ?? $_GET['token'] ?? null;

if (!empty($token)) {
    // Cerco l'utente con quel token e ancora non verificato
    $stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE token = ? AND status = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Token valido: attivo l'account e azzero il token
        $upd = $conn->prepare("UPDATE utenti SET status = 1, token = NULL WHERE token = ?");
        $upd->bind_param("s", $token);
        $upd->execute();

        session_start();
        unset($_SESSION['email_da_verificare']);

        header("Location: /index.php?msg=registrato");
        exit;
    }

    // Token non valido: torno alla pagina form con messaggio errore
    header("Location: ./verify.php?msg=errToken");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwappITIS — Verifica account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/codice/css/style.css">
</head>
<body>
<main class="auth-main">

<div class="auth-wrap auth-wrap-register">

    <form class="auth-card auth-card-wide" method="POST" action="verify.php">
        <a href="/index.php" class="link-back">← Torna al login</a>

        <h2>Verifica il tuo account</h2>
        <p class="auth-card-sub">Abbiamo inviato un'email con un link di attivazione. Clicca il link nella mail oppure inserisci qui sotto il codice ricevuto.</p>

        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] === 'controllaEmail') {
                echo '<div class="alert-success">Mail inviata! Controlla la tua casella (anche nello spam).</div>';
            }
            if ($_GET['msg'] === 'errInvioEmail') {
                echo '<div class="err">Mail non inviata. Inserisci comunque il codice se lo hai ricevuto, altrimenti contatta un admin.</div>';
            }
            if ($_GET['msg'] === 'errToken') {
                echo '<div class="err">Codice errato o gia\' usato.</div>';
            }
        }
        ?>

        <label class="field" style="margin-top: 20px;">
            <span>Codice di verifica</span>
            <input type="text" name="token" placeholder="Esempio: 4f8a2b3c" required>
        </label>

        <button type="submit" class="btn btn-primary btn-block">Attiva account</button>
    </form>

</div>

</main>
</body>
</html>