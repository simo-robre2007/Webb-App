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

// Media voti delle MIE recensioni ricevute
$rec_stats = $conn->query("SELECT COUNT(*) AS tot, AVG(voto) AS media FROM recensioni WHERE id_utente_riceve = $id_utente")->fetch_assoc();
$tot_rec   = (int)$rec_stats['tot'];
$media_rec = $tot_rec > 0 ? round((float)$rec_stats['media'], 1) : 0;

// Lista delle recensioni ricevute con chi le ha scritte
$mie_rec_stmt = $conn->prepare(
    "SELECT r.recensione, r.voto, u.username, u.nome
     FROM recensioni r
     JOIN utenti u ON r.id_utente_scrive = u.id_utente
     WHERE r.id_utente_riceve = ?
     ORDER BY r.id_recensione DESC"
);
$mie_rec_stmt->bind_param("i", $id_utente);
$mie_rec_stmt->execute();
$mie_recensioni = $mie_rec_stmt->get_result();

// Stelle in formato testo
function stelleProfilo($voto) {
    $voto = (int)$voto;
    return str_repeat('★', $voto) . str_repeat('☆', 5 - $voto);
}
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
                case 'erroreElimina':
                    echo "Errore durante l'eliminazione dell'account. Riprova.";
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

        <!-- LE MIE RECENSIONI RICEVUTE -->
        <h3 style="margin-top: 24px; font-size: 18px;">Le tue recensioni</h3>
        <?php if ($tot_rec > 0): ?>
            <div class="rating-summary">
                <span class="rating-stars"><?= stelleProfilo(round($media_rec)) ?></span>
                <strong><?= $media_rec ?></strong>
                <span class="muted">su <?= $tot_rec ?> recension<?= $tot_rec === 1 ? 'e' : 'i' ?></span>
            </div>
            <ul class="list" style="margin-top: 12px;">
                <?php while ($r = $mie_recensioni->fetch_assoc()): ?>
                    <li class="list-row" style="grid-template-columns: 1fr;">
                        <div>
                            <span class="rating-stars"><?= stelleProfilo($r['voto']) ?></span>
                            <strong style="margin-left: 8px;">@<?= h($r['username']) ?></strong>
                            <span class="muted" style="margin-left: 6px; font-size: 12px;"><?= h($r['nome']) ?></span>
                            <p style="margin-top: 6px;"><?= nl2br(h($r['recensione'])) ?></p>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p class="muted" style="margin-top: 8px;">Non hai ancora ricevuto recensioni.</p>
        <?php endif; ?>

        <!-- ZONA PERICOLOSA: elimina account -->
        <h3 style="margin-top: 28px; font-size: 18px; color: var(--secondary);">Elimina account</h3>
        <p class="muted" style="margin-bottom: 10px;">
            Eliminando l'account spariranno per sempre i tuoi annunci, le tue immagini, i preferiti e le recensioni. Operazione irreversibile.
        </p>
        <form action="../php/elimina_account.php" method="POST"
              onsubmit="return confirm('Sei davvero sicuro? Questa azione NON è reversibile.');"
              style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
            <label class="field" style="margin:0;">
                <span>Conferma con la password</span>
                <input type="password" name="password_conferma" required placeholder="La tua password">
            </label>
            <button type="submit" class="btn btn-danger">Elimina il mio account</button>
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
