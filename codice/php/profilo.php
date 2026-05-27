<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

if (!isset($_SESSION['id_utente'])) {
    header('Location: /index.php');
    exit;
}

$id_utente = (int)$_SESSION['id_utente'];

$stmt = $conn->prepare("SELECT id_utente, username, nome, cognome, email, nome_scuola, anno_scuola, indirizzo, status
                        FROM utenti WHERE id_utente = ?");
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Utente non trovato.");
}

$utente = $result->fetch_assoc();
$stmt->close();

// Conteggio annunci
$count_stmt = $conn->prepare("SELECT COUNT(*) AS tot FROM prodotti WHERE id_utente_owner = ?");
$count_stmt->bind_param("i", $id_utente);
$count_stmt->execute();
$count_result = $count_stmt->get_result()->fetch_assoc();
$tot_annunci = (int)$count_result['tot'];
$count_stmt->close();
?>

<div class="profile">

    <header class="page-head">
        <div>
            <h1>Profilo</h1>
            <p>Gestisci i tuoi dati e le tue preferenze.</p>
        </div>
    </header>

    <?php if (isset($_GET['aggiornato'])): ?>
        <div class="alert-success" style="margin-bottom: 16px;">Profilo aggiornato con successo!</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg'])): ?>
        <div class="err" style="margin-bottom: 16px;">
            <?php
            switch ($_GET['msg']) {
                case 'passwordSbagliata':
                    echo "Password attuale errata.";
                    break;
                case 'passwordMismatch':
                    echo "La nuova password non corrisponde alla conferma.";
                    break;
                case 'duplicato':
                    echo "Username o email gia' usati da un altro utente.";
                    break;
                case 'campiVuoti':
                    echo "Compila tutti i campi obbligatori.";
                    break;
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="profile-card">

        <div class="profile-top">
            <div class="profile-avatar">
                <?= mb_substr($utente['username'], 0, 1) ?>
            </div>
            <div class="profile-id">
                <h2>@<?= $utente['username'] ?></h2>
                <p><?= $utente['nome'] ?> <?= $utente['cognome'] ?></p>
                <div class="profile-tags">
                    <?php if (!empty($utente['indirizzo'])): ?>
                        <span class="tag tag-primary"><?= ucfirst($utente['indirizzo']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($utente['anno_scuola'])): ?>
                        <span class="tag"><?= (int)$utente['anno_scuola'] ?>° anno</span>
                    <?php endif; ?>
                    <?php if (!empty($utente['nome_scuola'])): ?>
                        <span class="tag"><?= $utente['nome_scuola'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- VISTA DATI -->
        <div id="vista-dati">
            <div class="form-grid">
                <label class="field">
                    <span>Nome</span>
                    <input type="text" value="<?= $utente['nome'] ?>" disabled>
                </label>
                <label class="field">
                    <span>Cognome</span>
                    <input type="text" value="<?= $utente['cognome'] ?>" disabled>
                </label>
                <label class="field field-full">
                    <span>Email istituzionale</span>
                    <input type="email" value="<?= $utente['email'] ?>" disabled>
                </label>
                <label class="field">
                    <span>Username</span>
                    <input type="text" value="<?= $utente['username'] ?>" disabled>
                </label>
                <label class="field">
                    <span>Annunci pubblicati</span>
                    <input type="text" value="<?= $tot_annunci ?>" disabled>
                </label>
            </div>
            <div class="form-actions">
                <?php if ((int)$utente['status'] === 2): ?>
                    <a href="./gestione_immagini.php" class="btn btn-ghost" title="Riservato agli admin">
                        🛠️ Gestione immagini
                    </a>
                <?php endif; ?>
                <button type="button" class="btn btn-primary" onclick="toggleModifica()">Aggiorna dati</button>
            </div>
        </div>

        <!-- FORM MODIFICA -->
        <form id="form-modifica" action="../php/aggiorna_profilo.php" method="POST" style="display:none;">
            <div class="form-grid">
                <label class="field">
                    <span>Username</span>
                    <input type="text" name="username" value="<?= $utente['username'] ?>" required>
                </label>
                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="<?= $utente['email'] ?>" required>
                </label>
                <label class="field">
                    <span>Nome</span>
                    <input type="text" name="nome" value="<?= $utente['nome'] ?>" required>
                </label>
                <label class="field">
                    <span>Cognome</span>
                    <input type="text" name="cognome" value="<?= $utente['cognome'] ?>" required>
                </label>
                <label class="field field-full">
                    <span>Scuola</span>
                    <select name="nome_scuola" required>
                        <?php foreach (['ITIS M. Del Pozzo','Liceo Peano','ITES Bonelli'] as $s): ?>
                            <option value="<?= $s ?>" <?= $utente['nome_scuola'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Anno scolastico</span>
                    <select name="anno_scuola" required>
                        <?php foreach ([1,2,3,4,5] as $a): ?>
                            <option value="<?= $a ?>" <?= (int)$utente['anno_scuola'] === $a ? 'selected' : '' ?>><?= $a ?>°</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Indirizzo</span>
                    <select name="indirizzo" required>
                        <?php foreach (['robotica','informatica','elettronica','meccanica','chimica'] as $i): ?>
                            <option value="<?= $i ?>" <?= $utente['indirizzo'] === $i ? 'selected' : '' ?>><?= ucfirst($i) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field field-full">
                    <span>Nuova password (opzionale)</span>
                    <input type="password" name="nuova_password" placeholder="Lascia vuoto per non cambiarla">
                </label>
                <label class="field field-full">
                    <span>Conferma nuova password</span>
                    <input type="password" name="conferma_password" placeholder="Ripeti la nuova password">
                </label>
                <label class="field field-full">
                    <span>Password attuale (richiesta)</span>
                    <input type="password" name="password_attuale" required placeholder="Inserisci la tua password attuale">
                </label>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-ghost" onclick="toggleModifica()">Annulla</button>
                <button type="submit" class="btn btn-primary">Salva modifiche</button>
            </div>
        </form>

    </div>

</div>

<script>
function toggleModifica() {
    const vista = document.getElementById('vista-dati');
    const form  = document.getElementById('form-modifica');
    const inViewMode = vista.style.display !== 'none';
    vista.style.display = inViewMode ? 'none' : 'block';
    form.style.display  = inViewMode ? 'block' : 'none';
}
</script>

<?php include('../template/footer.php'); ?>
