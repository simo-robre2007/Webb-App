<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');
?>

<div class="edit">
    <a href="./annunci.php" class="link-back">← Annulla</a>
    <h1>Nuovo annuncio</h1>
    <p class="page-sub">Compila i campi qui sotto. I tuoi compagni vedranno l'annuncio in pochi secondi.</p>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'testoVietato'): ?>
            <div class="err">Il titolo o la descrizione contengono contenuti non consentiti.</div>
        <?php elseif ($_GET['msg'] === 'immagineVietata'): ?>
            <div class="err">Una delle immagini contiene contenuti non consentiti. Annuncio non pubblicato.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form class="edit-form" method="POST" action="crea_annuncio_check.php" enctype="multipart/form-data">

        <div class="edit-grid">

            <div>
                <label class="field">
                    <span>Titolo</span>
                    <input type="text" name="nome_prodotto" placeholder="es. Calcolatrice CASIO fx-991" required>
                </label>

                <label class="field">
                    <span>Descrizione</span>
                    <textarea name="descrizione" rows="6" placeholder="Stato, anni di utilizzo, accessori inclusi…"></textarea>
                </label>

                <label class="field">
                    <span>Prezzo (€)</span>
                    <input type="number" name="prezzo" min="0" step="1" placeholder="0" required>
                </label>

                <label class="field">
                    <span>Categoria</span>
                    <select name="categoria" required>
                        <option value="">-- Seleziona --</option>
                        <option value="Elettronica">Elettronica</option>
                        <option value="Libri">Libri</option>
                        <option value="Vestiti">Vestiti</option>
                        <option value="Giochi">Giochi</option>
                        <option value="Eventi">Eventi</option>
                        <option value="Scuola">Scuola</option>
                        <option value="Appunti">Appunti</option>
                        <option value="Altro">Altro</option>
                    </select>
                </label>

                <label class="field">
                    <span>Condizione</span>
                    <select name="condizione" required>
                        <option value="">-- Seleziona --</option>
                        <option value="Nuovo">Nuovo</option>
                        <option value="Ottimo">Ottimo</option>
                        <option value="Buono">Buono</option>
                        <option value="Discreto">Discreto</option>
                    </select>
                </label>
            </div>

<div>
                <label class="field">
                    <span>Immagini dell'annuncio (max 3 immagini, max 10MB l'una)</span>
                    <input type="file" name="immagini[]" multiple accept="image/png,image/jpeg,image/webp" required>
                </label>
                <p class="auth-fine" style="text-align:left; margin-top:12px;">
                    Puoi selezionare più immagini contemporaneamente. Formati supportati: PNG, JPG, WEBP.
                </p>
            </div>

        </div>

        <div class="form-actions">
            <a href="./annunci.php" class="btn btn-ghost">Annulla</a>
            <button type="submit" class="btn btn-primary">Pubblica annuncio</button>
        </div>

    </form>
</div>

<?php include('../template/footer.php'); ?>
