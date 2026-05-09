<?php
// PHPMailer caricato manualmente (niente Composer)
require '../lib/PHPMailer/src/PHPMailer.php';
require '../lib/PHPMailer/src/SMTP.php';
require '../lib/PHPMailer/src/Exception.php';
include('../conf/db_config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Funzione per validare l'email istituzionale
function isEmailIstituto($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL)
        && str_ends_with($email, '@itiscuneo.edu.it');
}

// Funzione per generare un token univoco
function genToken($conn) {
    $token = bin2hex(random_bytes(4)); // Genera 8 caratteri
    $stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) return genToken($conn);
    return $token;
}

// Recupero dati dal form
$user     = $_POST['user'] ?? '';
$nome     = $_POST['nome'] ?? '';
$cognome  = $_POST['cognome'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$scuola   = $_POST['nome_scuola'] ?? '';
$anno     = $_POST['anno_scuola'] ?? '';
$indirizzo = $_POST['indirizzo'] ?? '';

// Controllo se l'utente esiste già
$stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE email = ? OR username = ?");
$stmt->bind_param("ss", $email, $user);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    header("Location: ./register.php?msg=errRegister");
    exit();
} else {
    // Validazione Email
    if (!isEmailIstituto($email)) {
        header("Location: ./register.php?msg=errEmail");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $token = genToken($conn);
    
    // Inserimento utente (status = 0 di default)
    $stmt_insert = $conn->prepare("INSERT INTO utenti (username, nome, cognome, email, password, nome_scuola, anno_scuola, indirizzo, token, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    
    $stmt_insert->bind_param("sssssssss", $user, $nome, $cognome, $email, $hashed_password, $scuola, $anno, $indirizzo, $token);
    
    if($stmt_insert->execute()){
        session_start();
        $_SESSION['email_da_verificare'] = $email;

        $mail_user = getenv('MAIL_USER');
        $mail_pass = getenv('MAIL_PASS');

        // Se le credenziali non sono settate, salta la mail e manda direttamente alla pagina verify
        if (!$mail_user || !$mail_pass) {
            header("Location: ./verify.php?msg=errInvioEmail");
            exit();
        }

        // Link cliccabile per la verifica diretta dalla mail
        $verify_link = "https://swappitis.up.railway.app/codice/php/verify.php?token=$token";

        // INVIO EMAIL TRAMITE SMTP
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $mail_user;
            $mail->Password   = $mail_pass;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->Timeout    = 10;  // timeout di 10 secondi

            $mail->setFrom($mail_user, 'SwappITIS');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Attiva il tuo account SwappITIS';
            $mail->Body    = "<h1>Benvenuto su SwappITIS!</h1>
                              <p>Per attivare il tuo account, clicca sul link qui sotto:</p>
                              <p><a href='$verify_link' style='display:inline-block;padding:10px 20px;background:#C8E64B;color:#1A1A1A;border:2px solid #1A1A1A;border-radius:8px;font-weight:bold;text-decoration:none'>Attiva account</a></p>
                              <p style='color:#666;font-size:13px'>Oppure copia e incolla questo link nel browser:<br>$verify_link</p>
                              <p style='color:#666;font-size:13px'>In alternativa puoi inserire manualmente questo codice: <b>$token</b></p>";

            $mail->send();
            header("Location: ./verify.php?msg=controllaEmail");
            exit();
        } catch (Exception $e) {
            // L'utente e' gia' nel DB. La mail non e' partita: lo mando comunque a verify.
            // Log dell'errore SMTP nei Deploy Logs di Railway (cerca "MAIL ERROR:" nei log)
            error_log("MAIL ERROR: " . $e->getMessage());
            header("Location: ./verify.php?msg=errInvioEmail");
            exit();
        }
    } else {
        header("Location: ./register.php?msg=errRegister");
        exit();
    }
}

$conn->close();
?>