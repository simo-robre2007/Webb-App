<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ./annunci.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_prodotto = ? ");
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

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'testoVietato'): ?>
            <div class="err">Il titolo o la descrizione contengono contenuti non consentiti.</div>
        <?php elseif ($_GET['msg'] === 'immagineVietata'): ?>
            <div class="err">Una delle immagini contiene contenuti non consentiti. Modifiche non salvate.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form class="edit-form" method="POST" action="modifica_annuncio_check.php?id=<?= (int)$row['id_prodotto'] ?>" enctype="multipart/form-data">

        <div class="edit-grid">

            <div>
                <label class="field">
                    <span>Titolo</span>
                    <input type="text" name="nome_prodotto"
                           value="<?= $row['nome_prodotto'] ?>" required>
                </label>

                <label class="field">
                    <span>Descrizione</span>
                    <textarea name="descrizione" rows="6"><?= $row['descrizione'] ?? '' ?></textarea>
                </label>

                <label class="field">
                    <span>Prezzo (€)</span>
                    <input type="number" name="prezzo" min="0" step="1"
                           value="<?= $row['prezzo'] ?>" required>
                </label>

                <label class="field field-full">
                    <span>Categorie</span>
                    <select name="categoria" required>
                        <option value="Nessuna">Nessuna</option>
                        <option value="Libri"    <?= $row['categoria'] === 'Libri'    ? 'selected' : '' ?>>Libri</option>
                        <option value="Elettronica" <?= $row['categoria'] === 'Elettronica' ? 'selected' : '' ?>>Elettronica</option>
                        <option value="Vestiti"    <?= $row['categoria'] === 'Vestiti'    ? 'selected' : '' ?>>Vestiti</option>
                        <option value="Giochi"    <?= $row['categoria'] === 'Giochi'    ? 'selected' : '' ?>>Giochi</option>
                        <option value="Eventi"    <?= $row['categoria'] === 'Eventi'    ? 'selected' : '' ?>>Eventi</option>
                        <option value="Scuola"    <?= $row['categoria'] === 'Scuola'    ? 'selected' : '' ?>>Scuola</option>
                        <option value="Appunti"    <?= $row['categoria'] === 'Appunti'    ? 'selected' : '' ?>>Appunti</option>
                        <option value="Altro"    <?= $row['categoria'] === 'Altro'    ? 'selected' : '' ?>>Altro</option>
                    </select>
                </label>

                <?php $cond_corrente = $row['condizione'] ?? ''; ?>
                <label class="field field-full">
                    <span>Condizione</span>
                    <select name="condizione" required>
                        <option value="">-- Seleziona --</option>
                        <?php foreach (['Nuovo','Ottimo','Buono','Discreto'] as $c): ?>
                            <option value="<?= $c ?>" <?= $cond_corrente === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>


            <div>
                <label class="field">
                <span>Immagini attuali</span>
                <div class="current-images" style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <?php
                        $id_p = (int)$row['id_prodotto'];
                        $immagini = glob(DIR_BASE . "img/prodotti/$id_p/*.png");

                        if (!empty($immagini)) {
                            foreach ($immagini as $img) {
                                $url = "/codice/img/prodotti/$id_p/" . basename($img);
                                echo '<img src="' . $url . '" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">';
                            }
                        } else {
                            echo '<p style="font-style: italic; color: #888;">Nessuna immagine presente per questo annuncio.</p>';
                        }
                        ?>
                    </div>

                    <span>Nuove immagini (sostituisce le esistenti)</span>
                    <input type="file" name="immagini[]" multiple accept="image/png,image/jpeg,image/webp">
                </label>
            </div>

            
        </div>

        <div class="form-actions">
            <a href="./annunci.php" class="btn btn-ghost">Annulla</a>
            <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>

    </form>
</div>

<?php include('../template/footer.php'); ?>
