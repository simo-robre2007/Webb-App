<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ./annunci.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_prodotto = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    die("Annuncio non trovato.");
}
?>

<div class="edit">
    <a href="./annunci.php" class="link-back">← Annulla</a>
    <h1>Modifica annuncio</h1>
    <p class="page-sub">Aggiorna i dati del tuo annuncio.</p>

    <form class="edit-form" method="POST" action="modifica_annuncio_check.php?id=<?= (int)$row['id_prodotto'] ?>">

        <div class="edit-grid">

            <div>
                <label class="field">
                    <span>Titolo</span>
                    <input type="text" name="nome_prodotto"
                           value="<?= htmlspecialchars($row['nome_prodotto']) ?>" required>
                </label>

                <label class="field">
                    <span>Descrizione</span>
                    <textarea name="descrizione" rows="6"><?= htmlspecialchars($row['descrizione'] ?? '') ?></textarea>
                </label>

                <label class="field">
                    <span>Prezzo (€)</span>
                    <input type="number" name="prezzo" min="0" step="1"
                           value="<?= htmlspecialchars($row['prezzo']) ?>" required>
                </label>
            </div>

            <div>
                <span class="field-label">Immagine</span>
                <div class="upload">
                    <span class="prod-vis-fallback">
                        <?= htmlspecialchars(mb_substr($row['nome_prodotto'], 0, 1)) ?>
                    </span>
                </div>
                <p class="auth-fine" style="text-align:left; margin-top:12px;">
                    Caricamento immagini non ancora attivo.
                </p>
            </div>

        </div>

        <div class="form-actions">
            <a href="./annunci.php" class="btn btn-ghost">Annulla</a>
            <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>

    </form>
</div>

<?php include('../template/footer.php'); ?>
