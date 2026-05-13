<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');
?>

<div class="edit">
    <a href="./annunci.php" class="link-back">← Annulla</a>
    <h1>Nuovo annuncio</h1>
    <p class="page-sub">Compila i campi qui sotto. I tuoi compagni vedranno l'annuncio in pochi secondi.</p>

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
            </div>

            <div>
                <span class="field-label">Immagine</span>
                <div class="upload">
                    <span class="prod-vis-fallback">+</span>
                    <div class="upload-overlay">
                        <div class="upload-cta">
                            <span>Caricamento immagini in arrivo</span>
                        </div>
                    </div>
                </div>
                <p class="auth-fine" style="text-align:left; margin-top:12px;">
                    Per ora gli annunci non hanno ancora foto. La funzione di upload arriverà presto.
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
