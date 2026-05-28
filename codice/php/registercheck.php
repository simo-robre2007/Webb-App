<?php
include('../conf/db_config.php');
include('funzioni_moderazione.php');

// Funzione per validare l'email istituzionale
function isEmailIstituto($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL)
        && str_ends_with($email, '@itiscuneo.edu.it');
}

// Funzione per generare un token univoco
function genToken($conn) {
    $token = bin2hex(random_bytes(4));
    $stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) return genToken($conn);
    return $token;
}

// FUNZIONE NUOVA PER INVIARE MAIL CON BREVO
function inviaMailBrevo($to_email, $subject, $html_body) {
    $api_key = getenv('BREVO_API_KEY');
    $from    = getenv('MAIL_FROM');

    if (!$api_key || !$from) {
        error_log("MAIL ERROR: BREVO_API_KEY o MAIL_FROM non configurati");
        return false;
    }

    $data = [
        'sender'      => ['email' => $from, 'name' => 'SwappITIS'],
        'to'          => [['email' => $to_email]],
        'subject'     => $subject,
        'htmlContent' => $html_body
    ];

    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'api-key: ' . $api_key,
        'content-type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Brevo risponde con 201 quando la mail è stata accettata
    if ($http_code === 201) {
        return true;
    }

    error_log("MAIL ERROR: Brevo ha risposto $http_code -> $response");
    return false;
}

// Recupero dati dal form (con limiti di lunghezza per evitare abuse)
$user      = limitaLunghezza($_POST['user']        ?? '', 30);
$nome      = limitaLunghezza($_POST['nome']        ?? '', 30);
$cognome   = limitaLunghezza($_POST['cognome']     ?? '', 30);
$email     = limitaLunghezza($_POST['email']       ?? '', 100);
$password  = $_POST['password'] ?? '';
$scuola    = limitaLunghezza($_POST['nome_scuola'] ?? '', 50);
$anno      = (int)($_POST['anno_scuola'] ?? 0);
$indirizzo = limitaLunghezza($_POST['indirizzo']   ?? '', 30);

// Controllo se l'utente esiste già
$stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE email = ? OR username = ?");
$stmt->bind_param("ss", $email, $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: ./register.php?msg=errRegister");
    exit();
}

// Deve aver accettato il disclaimer di responsabilità
if (!isset($_POST['accetto'])) {
    header("Location: ./register.php?msg=accettaDisclaimer");
    exit();
}

// Validazione email istituzionale
if (!isEmailIstituto($email)) {
    header("Location: ./register.php?msg=errEmail");
    exit();
}

// Moderazione di username, nome e cognome (no insulti/contenuti vietati)
if (!moderaTesto($user) || !moderaTesto($nome) || !moderaTesto($cognome)) {
    header("Location: ./register.php?msg=datiVietati");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$token = genToken($conn);

// Inserimento utente (status = 0 di default)
$stmt_insert = $conn->prepare("INSERT INTO utenti (username, nome, cognome, email, password, nome_scuola, anno_scuola, indirizzo, token, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
$stmt_insert->bind_param("sssssssss", $user, $nome, $cognome, $email, $hashed_password, $scuola, $anno, $indirizzo, $token);

if (!$stmt_insert->execute()) {
    header("Location: ./register.php?msg=errRegister");
    exit();
}

session_start();
$_SESSION['email_da_verificare'] = $email;

//costruisco la mail
$verify_link = "https://swappitis.up.railway.app/codice/php/verify.php?token=$token";

$html_body = "<h1>Benvenuto su SwappITIS!</h1>
              <p>Per attivare il tuo account, clicca sul link qui sotto:</p>
              <p><a href='$verify_link' style='display:inline-block;padding:10px 20px;background:#C8E64B;color:#1A1A1A;border:2px solid #1A1A1A;border-radius:8px;font-weight:bold;text-decoration:none'>Attiva account</a></p>
              <p style='color:#666;font-size:13px'>Oppure copia e incolla questo link nel browser:<br>$verify_link</p>
              <p style='color:#666;font-size:13px'>In alternativa puoi inserire manualmente questo codice: <b>$token</b></p>";

// Invio della mail tramite Brevo
$mail_ok = inviaMailBrevo($email, 'Attiva il tuo account SwappITIS', $html_body);

if ($mail_ok) {
    header("Location: ./verify.php?msg=controllaEmail");
} else {
    // L'utente e' gia' nel DB ma la mail non e' partita.
    // Si puo' comunque verificare a mano se ha gia' il token o un admin glielo passa.
    header("Location: ./verify.php?msg=errInvioEmail");
}
exit();
?>
