<?php
//include('../template/header.php');
?> 
<header>
    <h2>REGISTRATI</h2>
</header>

<form method="POST" action="registercheck.php">

<label for="user">Username</label>
<input type="text" id="user" name="user" placeholder="Scegli un username">

<label for="nome">Nome</label>
<input type="text" id="nome" name="nome" placeholder="Il tuo nome">

<label for="cognome">Cognome</label>
<input type="text" id="cognome" name="cognome" placeholder="Il tuo cognome">

<label for="email">Email</label>
<input type="email" id="email" name="email" placeholder="tua.email@itiscuneo.edu.it">

<label for="password">Password</label>
<input type="password" id="password" name="password" placeholder="Crea una password sicura">

<label for="nome_scuola">Nome Scuola</label>
<select id="nome_scuola" name="nome_scuola" required>
    <option value="">-- Seleziona la scuola --</option>
    <option value="ITIS M. Del Pozzo">ITIS M. Del Pozzo</option>
    <option value="Liceo Peano">Liceo Peano</option>
    <option value="ITES Bonelli">ITES Bonelli</option>
</select>

<label for="anno_scuola">Anno Scolastico</label>
<select id="anno_scuola" name="anno_scuola" required>
    <option value="">-- Seleziona l'anno --</option>
    <option value="1">1°</option>
    <option value="2">2°</option>
    <option value="3">3°</option>
    <option value="4">4°</option>
    <option value="5">5°</option>
</select>

<label for="indirizzo">Indirizzo</label>
<select id="indirizzo" name="indirizzo" required>
    <option value="">-- Seleziona l'indirizzo --</option>
    <option value="robotica">Robotica</option>
    <option value="informatica">Informatica</option>
    <option value="elettronica">Elettronica</option>
    <option value="meccanica">Meccanica</option>
    <option value="chimica">Chimica</option>
</select>

<input type="submit" value="Registrati Ora">

<?php
if(isset($_GET['msg']) and $_GET['msg'] == 'errRegister'){
    echo "<div>Registrazione fallita. Username già esistente!</div>";
}
?>

</form>

<?php
include '../template/footer.php';
?>