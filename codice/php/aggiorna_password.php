<?php
/*
 * SCRIPT TEMPORANEO - DA ESEGUIRE UNA SOLA VOLTA
 *
 * Hasha le password in chiaro degli utenti gia presenti nel DB.
 * Apri questa pagina nel browser una volta, controlla che dica "Done!",
 * poi ELIMINA QUESTO FILE per sicurezza.
 */

include('../conf/db_config.php');

$result = $conn->query("SELECT id_utente, password FROM utenti");

while ($row = $result->fetch_assoc()) {
    // Se la password e' gia hashata (inizia con $2y$ per bcrypt) la salto
    if (str_starts_with($row['password'], '$2y$')) {
        echo "Utente {$row['id_utente']}: gia' hashato, salto<br>";
        continue;
    }

    $hash = password_hash($row['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE utenti SET password = ? WHERE id_utente = ?");
    $stmt->bind_param("si", $hash, $row['id_utente']);
    $stmt->execute();

    echo "Utente {$row['id_utente']}: password hashata<br>";
}

echo "<br><strong>Done! Ora ELIMINA questo file.</strong>";
$conn->close();
?>
