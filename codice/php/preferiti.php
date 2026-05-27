<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

if (!defined('DIR_BASE')) {
    define('DIR_BASE', dirname(__DIR__) . '/');
}

$id_utente = (int)($_SESSION['id_utente'] ?? 0);

// JOIN tra preferiti e prodotti per avere tutto in una query
$stmt = $conn->prepare(
    "SELECT p.id_prodotto, p.nome_prodotto, p.prezzo, p.condizione,
            u.username, u.indirizzo, u.anno_scuola
     FROM preferiti pref
     JOIN prodotti p ON pref.id_prodotto = p.id_prodotto
     JOIN utenti u ON p.id_utente_owner = u.id_utente
     WHERE pref.id_utente = ?
     ORDER BY p.data_pubblicazione DESC"
);
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$result = $stmt->get_result();
$tot = $result->num_rows;
?>

<div class="home">

    <header class="page-head">
        <div>
            <h1>I tuoi preferiti</h1>
            <p><?= $tot ?> <?= $tot === 1 ? 'prodotto salvato' : 'prodotti salvati' ?></p>
        </div>
    </header>

    <?php if ($tot === 0): ?>
        <div class="empty">
            <div class="empty-icon">♡</div>
            <h3>Nessun preferito</h3>
            <p>Clicca il cuoricino su un prodotto per salvarlo qui.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php while ($prodotto = $result->fetch_assoc()): ?>
                <?php $id_p = (int)$prodotto['id_prodotto']; ?>
                <div class="card-wrap" style="position: relative;">
                    <a class="card" href="./dettaglio_prodotto.php?id=<?= $id_p ?>">
                        <div class="card-media">
                            <div class="prod-vis">
                                <?php $foto = DIR_BASE . "img/prodotti/$id_p/1.png"; ?>
                                <?php if (file_exists($foto)): ?>
                                    <img src="/codice/img/prodotti/<?= $id_p ?>/1.png" alt="<?= h($prodotto['nome_prodotto']) ?>">
                                <?php else: ?>
                                    <span class="prod-vis-fallback"><?= mb_substr($prodotto['nome_prodotto'], 0, 1) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-title"><?= h($prodotto['nome_prodotto']) ?></div>
                            <div class="card-price">€<?= number_format($prodotto['prezzo'], 0) ?></div>
                            <?php if (!empty($prodotto['condizione'])): ?>
                                <span class="cond-tag cond-tag-sm" style="align-self:flex-start; margin-top:4px;"><?= $prodotto['condizione'] ?></span>
                            <?php endif; ?>
                            <div class="card-meta">
                                <span class="card-seller">@<?= h($prodotto['username']) ?></span>
                                <span class="card-school"><?= ucfirst($prodotto['indirizzo']) ?> · <?= (int)$prodotto['anno_scuola'] ?>°</span>
                            </div>
                        </div>
                    </a>
                    <a class="heart-btn heart-active"
                       href="./toggle_preferito.php?id=<?= $id_p ?>&return=/codice/php/preferiti.php"
                       title="Rimuovi dai preferiti">♥</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include('../template/footer.php'); ?>
