<?php
include('../conf/db_config.php');
// Carica PHPMailer (assicurati che il percorso sia corretto)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

function isEmailIstituto($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) 
        && str_ends_with($email, '@itiscuneo.edu.it');
}

function genToken($conn) {
    $token = bin2hex(random_bytes(4)); // 8 caratteri
    $stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) return genToken($conn);
    return $token;
}

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT * FROM utenti WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if($stmt->get_result()->num_rows > 0){
    header("Location: ./register.php?msg=errRegister");
    exit();
} else {
    if (!isEmailIstituto($email)) {
        header("Location: ./register.php?msg=errEmail");
        exit();
    }

    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = genToken($conn);
    
    // CORRETTO: 9 placeholder (?) e 9 tipi (sssssssss)
    $stmt_insert = $conn->prepare("INSERT INTO utenti (username, nome, cognome, email, password, nome_scuola, anno_scuola, indirizzo, token, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    $stmt_insert->bind_param("sssssssss", $_POST['user'], $_POST['nome'], $_POST['cognome'], $email, $hashed_password, $_POST['nome_scuola'], $_POST['anno_scuola'], $_POST['indirizzo'], $token);
    
    if($stmt_insert->execute()){
        session_start();
        $_SESSION['email_da_verificare'] = $email;

        // INVIO EMAIL TRAMITE SMTP ESTERNO (es. Gmail o Brevo)
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // Inserisci il server del tuo provider
            $mail->SMTPAuth   = true;
            $mail->Username   = 'tua-email@gmail.com'; // La tua mail
            $mail->Password   = 'tua-password-app';    // Password app (non quella normale)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@itiscuneo.edu.it', 'ITIS Cuneo');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Conferma la tua registrazione';
            $mail->Body    = "Il tuo codice di verifica e': <b>$token</b>";

            $mail->send();
            header("Location: ./verify.php?msg=controllaEmail");
        } catch (Exception $e) {
            // Se la mail fallisce, reindirizziamo comunque ma logghiamo l'errore
            header("Location: ./verify.php?msg=errInvioEmail");
        }
    } else {
        header("Location: ./register.php?msg=errRegister");
    }
}
$conn->close();
?>