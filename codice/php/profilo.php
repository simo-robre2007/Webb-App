<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');


// Protezione: utente deve essere loggato
if (!isset($_SESSION['id_utente'])) {
    header('Location: ../login.php');
    exit;
}

$id_utente = (int)$_SESSION['id_utente'];

// Fetch dati utente
$stmt = $conn->prepare("SELECT id_utente, username, email, password FROM utenti WHERE id_utente = ?");
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Utente non trovato.");
}

$utente = $result->fetch_assoc();
$stmt->close();
?>

<section class="profilo-container">

    <h2>Il tuo profilo</h2>

    <?php if (isset($_GET['aggiornato'])): ?>
        <div class="alert alert-success">Profilo aggiornato con successo!</div>
    <?php endif; ?>

    <div class="profilo-card">

        <div class="profilo-avatar">
            <span><?php echo strtoupper(substr(htmlspecialchars($utente['username'], ENT_QUOTES, 'UTF-8'), 0, 1)); ?></span>
        </div>

        <!-- Vista dati (default) -->
        <div id="vista-dati">
            <table class="profilo-tabella">
                <tr>
                    <th>Username</th>
                    <td><?php echo htmlspecialchars($utente['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($utente['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td>••••••••</td>
                </tr>
            </table>
            <button class="btn-modifica" onclick="toggleModifica()">Modifica profilo</button>
        </div>

        <!-- Form modifica (nascosto di default) -->
        <div id="form-modifica" style="display:none;">
            <form action="../php/aggiorna_profilo.php" method="POST">

                <div class="campo">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="<?php echo htmlspecialchars($utente['username'], ENT_QUOTES, 'UTF-8'); ?>"
                           required>
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($utente['email'], ENT_QUOTES, 'UTF-8'); ?>"
                           required>
                </div>

                <div class="campo">
                    <label for="nuova_password">Nuova password</label>
                    <input type="password" id="nuova_password" name="nuova_password"
                           placeholder="Lascia vuoto per non cambiarla">
                </div>

                <div class="campo">
                    <label for="conferma_password">Conferma nuova password</label>
                    <input type="password" id="conferma_password" name="conferma_password"
                           placeholder="Ripeti la nuova password">
                </div>

                <div class="campo">
                    <label for="password_attuale">Password attuale <span>(richiesta per salvare)</span></label>
                    <input type="password" id="password_attuale" name="password_attuale"
                           required placeholder="Inserisci la tua password attuale">
                </div>

                <div class="btn-gruppo">
                    <button type="submit" class="btn-salva"> Salva modifiche</button>
                    <button type="button" class="btn-annulla" onclick="toggleModifica()">Annulla</button>
                </div>

            </form>
        </div>

    </div>

</section>

<script>
function toggleModifica() {
    const vista = document.getElementById('vista-dati');
    const form  = document.getElementById('form-modifica');
    vista.style.display = vista.style.display === 'none' ? 'block' : 'none';
    form.style.display  = form.style.display  === 'none' ? 'block' : 'none';
}
</script>

<?php
include '../template/footer.php';
?>