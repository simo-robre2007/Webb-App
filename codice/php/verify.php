<?php include('../template/header.php'); ?>

<div class="container">
    <h2>Verifica il tuo Account</h2>
    <p>Inserisci il codice che abbiamo inviato alla tua email istituzionale.</p>

    <form method="POST" action="verifycheck.php">
        <label for="token">Codice di verifica</label>
        <input type="text" id="token" name="token" placeholder="Esempio: 4f8a2b3c" required>
        
        <input type="submit" value="Attiva Account">
    </form>

    <?php
    if(isset($_GET['msg'])) {
        if($_GET['msg'] == 'errToken') echo "<div class='error'>Codice errato o scaduto!</div>";
    }
    ?>
</div>

<?php include '../template/footer.php'; ?>