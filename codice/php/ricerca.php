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
           AND (p.nome_prodotto LIKE ? OR p.descrizione LIKE ?)
         ORDER BY p.data_pubblicazione DESC"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $tot    = $result->num_rows;
}

// Set degli id preferiti dell'utente (per cuoricino pieno/vuoto)
$preferiti_set = [];
if (isset($_SESSION['id_utente'])) {
    $pref_stmt = $conn->prepare("SELECT id_prodotto FROM preferiti WHERE id_utente = ?");
    $pref_stmt->bind_param("i", $_SESSION['id_utente']);
    $pref_stmt->execute();
    $pref_res = $pref_stmt->get_result();
    while ($r = $pref_res->fetch_assoc()) {
        $preferiti_set[(int)$r['id_prodotto']] = true;
    }
}
?>

<div class="home">

    <section class="hero">
        <div class="hero-text">
            <span class="hero-eyebrow">Ricerca</span>
            <h1>
                <?= $q !== '' ? 'Risultati per "' . htmlspecialchars($q) . '"' : 'Cosa stai cercando?' ?>
            </h1>
            <?php if ($q === ''): ?>
                <p>Usa la barra di ricerca in alto per trovare un prodotto.</p>
            <?php endif; ?>
        </div>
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
                    <?php $id_p = (int)$prodotto['id_prodotto']; $e_preferito = isset($preferiti_set[$id_p]); ?>
                    <div class="card-wrap">
                    <a class="heart-btn <?= $e_preferito ? 'heart-active' : '' ?>"
                       href="./toggle_preferito.php?id=<?= $id_p ?>&return=<?= urlencode('/codice/php/ricerca.php?q=' . $q) ?>"
                       title="<?= $e_preferito ? 'Rimuovi dai preferiti' : 'Aggiungi ai preferiti' ?>"><?= $e_preferito ? '♥' : '♡' ?></a>
                    <a class="card" href="./dettaglio_prodotto.php?id=<?= $id_p ?>">
                        <div class="card-media">
                            <div class="prod-vis">
                                <?php
                                $foto = DIR_BASE . "img/prodotti/$id_p/1.png";
                                if (file_exists($foto)):
                                ?>
                                    <img src="/codice/img/prodotti/<?= $id_p ?>/1.png"
                                         alt="<?= h($prodotto['nome_prodotto']) ?>">
                                <?php else: ?>
                                    <span class="prod-vis-fallback">
                                        <?= mb_substr($prodotto['nome_prodotto'], 0, 1) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-title"><?= h($prodotto['nome_prodotto']) ?></div>
                            <div class="card-price">€<?= number_format($prodotto['prezzo'], 0) ?></div>
                            <div class="card-meta">
                                <span class="card-seller">@<?= h($prodotto['username']) ?></span>
                                <span class="card-school">
                                    <?= h(ucfirst($prodotto['indirizzo'])) ?>
                                    · <?= (int)$prodotto['anno_scuola'] ?>°
                                </span>
                            </div>
                        </div>
                    </a>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<?php include('../template/footer.php'); ?>