<?php
// ⚠️ IMPORTANTE: db_config + logica + redirect PRIMA di qualunque output HTML,
//    altrimenti i redirect falliscono con "headers already sent".
include('../conf/db_config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login (header_riservato lo rifa', ma qui serve prima dei redirect)
if (!isset($_SESSION['login'])) {
    header("Location: /index.php");
    exit;
}

$id_visualizzato = (int)($_GET['id'] ?? 0);
$id_loggato      = (int)($_SESSION['id_utente'] ?? 0);

if ($id_visualizzato <= 0) {
    header('Location: /codice/home.php');
    exit;
}

// Se sto guardando il mio stesso profilo, vado al profilo personale
if ($id_visualizzato === $id_loggato) {
    header('Location: ./profilo.php');
    exit;
}

// Recupero dati utente
$stmt = $conn->prepare(
    "SELECT username, nome, cognome, nome_scuola, anno_scuola, indirizzo
     FROM utenti WHERE id_utente = ?"
);
$stmt->bind_param("i", $id_visualizzato);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$u) {
    header('Location: /codice/home.php');
    exit;
}

// Conteggio annunci e recensioni
$count_ann = $conn->query("SELECT COUNT(*) AS tot FROM prodotti WHERE id_utente_owner = $id_visualizzato")->fetch_assoc()['tot'];

// Media voti + numero recensioni
$stats = $conn->query("SELECT COUNT(*) AS tot, AVG(voto) AS media FROM recensioni WHERE id_utente_riceve = $id_visualizzato")->fetch_assoc();
$count_rec = (int)$stats['tot'];
$media_voti = $count_rec > 0 ? round((float)$stats['media'], 1) : 0;

// Funzione: trasforma un voto numerico in stelle piene/vuote
function stelle($voto) {
    $voto = (int)$voto;
    return str_repeat('★', $voto) . str_repeat('☆', 5 - $voto);
}

// Recupero recensioni ricevute con nome di chi le ha scritte
$rec_stmt = $conn->prepare(
    "SELECT r.id_recensione, r.recensione, r.voto, r.id_utente_scrive, u.username, u.nome
     FROM recensioni r
     JOIN utenti u ON r.id_utente_scrive = u.id_utente
     WHERE r.id_utente_riceve = ?
     ORDER BY r.id_recensione DESC"
);
$rec_stmt->bind_param("i", $id_visualizzato);
$rec_stmt->execute();
$recensioni = $rec_stmt->get_result();

// Ora che tutti i redirect sono passati, stampo l'header (output HTML)
include('../template/header_riservato.php');
?>

<div class="profile">

    <header class="page-head">
        <div>
            <h1>Profilo di @<?= h($u['username']) ?></h1>
            <p><?= $count_ann ?> annunci · <?= $count_rec ?> recensioni</p>
        </div>
    </header>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'recensito'): ?>
        <div class="alert-success" style="margin-bottom: 16px;">Recensione inviata!</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'errRecensione'): ?>
        <div class="err" style="margin-bottom: 16px;">Seleziona un voto e scrivi un commento prima di inviare.</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'testoVietato'): ?>
        <div class="err" style="margin-bottom: 16px;">La recensione contiene contenuti non consentiti.</div>
    <?php endif; ?>

    <div class="profile-card">
        <div class="profile-top">
            <div class="profile-avatar"><?= mb_substr($u['username'], 0, 1) ?></div>
            <div class="profile-id">
                <h2>@<?= h($u['username']) ?></h2>
                <p><?= h($u['nome']) ?> <?= h($u['cognome']) ?></p>
                <div class="profile-tags">
                    <span class="tag tag-primary"><?= h(ucfirst($u['indirizzo'])) ?></span>
                    <span class="tag"><?= (int)$u['anno_scuola'] ?>° anno</span>
                    <span class="tag"><?= h($u['nome_scuola']) ?></span>
                </div>
                <?php if ($count_rec > 0): ?>
                    <div class="rating-summary">
                        <span class="rating-stars"><?= stelle(round($media_voti)) ?></span>
                        <strong><?= $media_voti ?></strong>
                        <span class="muted">su <?= $count_rec ?> recension<?= $count_rec === 1 ? 'e' : 'i' ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sezione recensioni -->
        <h3 style="margin-top: 20px; font-size: 18px;">Recensioni ricevute</h3>

        <?php if ($recensioni->num_rows === 0): ?>
            <p class="muted" style="margin-top: 8px;">Nessuna recensione ancora. Scrivi tu la prima!</p>
        <?php else: ?>
            <ul class="list" style="margin-top: 12px;">
                <?php while ($r = $recensioni->fetch_assoc()): ?>
                    <li class="list-row" style="grid-template-columns: 1fr auto; align-items: center;">
                        <div>
                            <span class="rating-stars"><?= stelle($r['voto']) ?></span>
                            <strong style="margin-left: 8px;">@<?= h($r['username']) ?></strong>
                            <span class="muted" style="margin-left: 6px; font-size: 12px;"><?= h($r['nome']) ?></span>
                            <p style="margin-top: 6px;"><?= nl2br(h($r['recensione'])) ?></p>
                        </div>
                        <?php if ((int)$r['id_utente_scrive'] === $id_loggato): ?>
                            <a class="btn btn-ghost btn-sm btn-warn"
                               href="./elimina_recensione.php?id=<?= (int)$r['id_recensione'] ?>"
                               onclick="return confirm('Eliminare questa tua recensione?');">
                               Elimina
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>

        <!-- Form per scrivere una recensione -->
        <?php if ($id_loggato > 0): ?>
            <h3 style="margin-top: 24px; font-size: 18px;">Lascia una recensione</h3>
            <form method="POST" action="scrivi_recensione.php" class="contact-form" style="margin-top: 12px;">
                <input type="hidden" name="id_utente_riceve" value="<?= $id_visualizzato ?>">

                <label class="field">
                    <span>Il tuo voto</span>
                    <div class="star-input">
                        <?php for ($v = 5; $v >= 1; $v--): ?>
                            <input type="radio" id="star<?= $v ?>" name="voto" value="<?= $v ?>" required>
                            <label for="star<?= $v ?>" title="<?= $v ?> stelle">★</label>
                        <?php endfor; ?>
                    </div>
                </label>

                <label class="field">
                    <span>Il tuo commento</span>
                    <textarea name="recensione" rows="4"
                              placeholder="Com'e' andata la trattativa con @<?= h($u['username']) ?>?"
                              required></textarea>
                </label>
                <button type="submit" class="btn btn-primary">Invia recensione</button>
            </form>
        <?php endif; ?>

    </div>

</div>

<?php include('../template/footer.php'); ?>
