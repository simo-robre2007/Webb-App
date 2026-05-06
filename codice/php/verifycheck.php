<?php
session_start();
include('../conf/db_config.php');

if(isset($_SESSION['email_da_verificare']) && isset($_POST['token'])){
    $email = $_SESSION['email_da_verificare'];
    $token_inserito = $_POST['token'];

    $stmt = $conn->prepare("SELECT id_utente FROM utenti WHERE email = ? AND token = ? AND status = 0");
    $stmt->bind_param("ss", $email, $token_inserito);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $update = $conn->prepare("UPDATE utenti SET status = 1, token = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        if($update->execute()){
            unset($_SESSION['email_da_verificare']);
            header("Location: ../../index.php?msg=successo");
            exit();
        }
    } else {
        header("Location: verify.php?msg=errToken");
        exit();
    }
}
$conn->close();
?>