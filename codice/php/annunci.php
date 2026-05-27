<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

// Assicuriamoci che DIR_BASE sia definita se non lo è già nel db_config
if (!defined('DIR_BASE')) {
    define('DIR_BASE', dirname(__DIR__) . '/');
}

$id_utente = $_SESSION['id_utente'] ?? null;

$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_utente_owner = ? ORDER BY data_pubblicazione ASC");
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$result = $stmt->get_result();
$tot = $result->num_rows;
?>

<div class="mine">

    <header class="page-head">
        <div>
            <h1>I tuoi annunci</h1>
            <p><?= $tot ?> annunci pubblicati</p>
        </div>
    </header>

    <?php if ($tot === 0): ?>
        <div class="empty">
            <div class="empty-icon">📦</div>
            <h3>Non hai ancora annunci</h3>
            <p>Crea il primo annuncio col pulsante in basso a destra.</p>
        </div>
    <?php else: ?>
        <ul class="list">
            <?php while ($annuncio = $result->fetch_assoc()): ?>
                <li class="list-row">
                    <a class="list-media" href="./dettaglio_prodotto.php?id=<?= $annuncio['id_prodotto'] ?>">
                        <div class="prod-vis" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <?php
                            $id_prodotto = (int)$annuncio['id_prodotto'];

                            // 1. Percorso assoluto sul server per il controllo (indispensabile per il Volume di Railway)
                            $percorso_disco = DIR_BASE . "img/prodotti/$id_prodotto/1.png";

                            // 2. Percorso web relativo che il browser userà per scaricare l'immagine
                            $percorso_web = "../img/prodotti/$id_prodotto/1.png";

                            // Il controllo sul server verifica il percorso del disco
                            if (file_exists($percorso_disco)): 
                            ?>
                                <img src="<?= $percorso_web ?>" alt="<?= htmlspecialchars($annuncio['nome_prodotto']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span class="prod-vis-fallback">
                                    <?= mb_substr($annuncio['nome_prodotto'], 0, 1) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="list-body">
                        <div class="list-title"><?= h($annuncio['nome_prodotto']) ?></div>
                        <div class="list-desc"><?= h($annuncio['descrizione'] ?? '') ?></div>
                        <div class="list-meta">
                            <span class="list-price">€<?= number_format($annuncio['prezzo'], 0) ?></span>
                            <span class="dot">·</span>
                            <span class="muted">Pubblicato il <?= $annuncio['data_pubblicazione'] ?></span>
                            <?php if ((int)$annuncio['status'] === 0): ?>
                                <span class="dot">·</span>
                                <span class="muted">Venduto</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="list-actions">
                        <?php if ((int)$annuncio['status'] === 1): ?>
                            <a class="btn btn-ghost btn-sm" href="./toggle_venduto.php?id=<?= $annuncio['id_prodotto'] ?>"
                               onclick="return confirm('Segnare questo annuncio come venduto?');">
                                Segna venduto
                            </a>
                        <?php else: ?>
                            <a class="btn btn-ghost btn-sm" href="./toggle_venduto.php?id=<?= $annuncio['id_prodotto'] ?>">
                                Riattiva
                            </a>
                        <?php endif; ?>
                        <a class="btn btn-ghost btn-sm" href="./modifica_annuncio.php?id=<?= $annuncio['id_prodotto'] ?>">Modifica</a>
                        <a class="btn btn-ghost btn-sm btn-warn"
                            href="./elimina_annuncio.php?id=<?= $annuncio['id_prodotto'] ?>"
                            onclick="return confirm('Sei sicuro di voler eliminare questo annuncio?');">
                            Elimina
                        </a>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>

</div>

<a class="fab" href="./crea_annuncio.php">
    <span class="fab-plus">+</span>
    <span class="fab-label">Crea annuncio</span>
</a>

<?php include('../template/footer.php'); ?>