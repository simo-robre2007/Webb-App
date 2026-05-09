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
    // NOTA: Ci sono 10 colonne e 10 placeholder (?), quindi servono 10 "s" nel bind_param
    $stmt_insert = $conn->prepare("INSERT INTO utenti (username, nome, cognome, email, password, nome_scuola, anno_scuola, indirizzo, token, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    
    // bind_param: 9 stringhe per i dati + 1 intero (opzionale, ma mettiamo 9 stringhe dato che status è fisso a 0 nella query)
    $stmt_insert->bind_param("sssssssss", $user, $nome, $cognome, $email, $hashed_password, $scuola, $anno, $indirizzo, $token);
    
    if($stmt_insert->execute()){
        session_start();
        $_SESSION['email_da_verificare'] = $email;

        // INVIO EMAIL TRAMITE SMTP (Configurato per Railway)
        $mail = new PHPMailer(true);
        try {
            // Se usi Railway, è meglio usare getenv() per le credenziali
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            
            // Inserisci qui la tua mail o usa le variabili di Railway
            $mail->Username   = getenv('MAIL_USER');
            $mail->Password   = getenv('MAIL_PASS');
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom(getenv('MAIL_USER'), 'SwappITIS');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Codice di conferma account';
            $mail->Body    = "<h1>Benvenuto su Registro ITIS</h1>
                              <p>Il tuo codice di verifica e': <b>$token</b></p>
                              <p>Inseriscilo nella pagina di verifica per attivare il tuo profilo.</p>";

            $mail->send();
            header("Location: ./verify.php?msg=controllaEmail");
            exit();
        } catch (Exception $e) {
            // Se la mail fallisce, l'utente è comunque nel DB
            // Potresti voler loggare l'errore: $e->getMessage();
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