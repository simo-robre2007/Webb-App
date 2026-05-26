<?php 
include('../template/header_riservato.php');
include('../conf/db_config.php');

if (!defined('DIR_BASE')) {
    define('DIR_BASE', dirname(__DIR__) . '/');
}


$q      = trim($_GET['q'] ?? '');
$tot    = 0;
$result = null;

if ($q !== '') {
    $like = '%' . $conn->real_escape_string($q) . '%';

    $stmt = $conn->prepare(
        "SELECT p.id_prodotto, p.nome_prodotto, p.prezzo, p.descrizione,
                u.username, u.indirizzo, u.anno_scuola
         FROM prodotti p
         JOIN utenti u ON p.id_utente_owner = u.id_utente
         WHERE p.status = 1
           AND p.nome_prodotto LIKE ?
         ORDER BY p.data_pubblicazione DESC"
    );
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $tot    = $result->num_rows;
}
?>

<div class="home">

    <section class="hero">
        <div class="hero-text">
            <span class="hero-eyebrow">Ricerca</span>
            <h1>Cosa stai cercando?</h1>
        </div>

        <form class="search-bar" method="GET" action="ricerca.php">
            <input
                type="text"
                name="q"
                placeholder="Es. calcolatrice, zaino, libro…"
                value="<?= htmlspecialchars($q) ?>"
                autofocus
                required
            >
            <button type="submit" class="btn btn-primary">Cerca</button>
        </form>
    </section>

    <?php if ($q !== ''): ?>

        <?php if ($tot === 0): ?>
            <div class="empty">
                <div class="empty-icon"></div>
                <h3>Nessun risultato per "<?= htmlspecialchars($q) ?>"</h3>
                <p>Prova con un termine diverso o controlla l'ortografia.</p>
            </div>

        <?php else: ?>
            <p class="search-count">
                <?= $tot ?> <?= $tot === 1 ? 'risultato' : 'risultati' ?>
                per "<strong><?= htmlspecialchars($q) ?></strong>"
            </p>

            <div class="grid">
                <?php while ($prodotto = $result->fetch_assoc()): ?>
                    <a class="card" href="./dettaglio_prodotto.php?id=<?= $prodotto['id_prodotto'] ?>">
                        <div class="card-media">
                            <div class="prod-vis">
                                <?php
                                $id_p = (int)$prodotto['id_prodotto'];
                                $foto = DIR_BASE . "img/prodotti/$id_p/1.png";
                                if (file_exists($foto)):
                                ?>
                                    <img src="/codice/img/prodotti/<?= $id_p ?>/1.png"
                                         alt="<?= $prodotto['nome_prodotto'] ?>">
                                <?php else: ?>
                                    <span class="prod-vis-fallback">
                                        <?= mb_substr($prodotto['nome_prodotto'], 0, 1) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-title"><?= htmlspecialchars($prodotto['nome_prodotto']) ?></div>
                            <div class="card-price">€<?= number_format($prodotto['prezzo'], 0) ?></div>
                            <div class="card-meta">
                                <span class="card-seller">@<?= htmlspecialchars($prodotto['username']) ?></span>
                                <span class="card-school">
                                    <?= ucfirst(htmlspecialchars($prodotto['indirizzo'])) ?>
                                    · <?= (int)$prodotto['anno_scuola'] ?>°
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<?php include('../template/footer.php'); ?>