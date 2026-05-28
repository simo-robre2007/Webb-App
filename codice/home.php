<?php
include('./template/header_riservato.php');
include('./conf/db_config.php');

// Categorie disponibili nel sito
$CATEGORIE = ['Elettronica', 'Libri', 'Vestiti', 'Giochi', 'Eventi', 'Scuola', 'Appunti', 'Altro'];

// Categoria selezionata (se nessuna o non valida -> "Tutto" = nessun filtro)
$cat_attiva = $_GET['categoria'] ?? '';
if (!in_array($cat_attiva, $CATEGORIE)) {
    $cat_attiva = '';
}

// Query: se c'è una categoria filtra, altrimenti prendi tutto
if ($cat_attiva === '') {
    $stmt = $conn->prepare(
        "SELECT p.id_prodotto, p.nome_prodotto, p.prezzo, p.descrizione, p.condizione,
                u.username, u.indirizzo, u.anno_scuola
         FROM prodotti p
         JOIN utenti u ON p.id_utente_owner = u.id_utente
         WHERE p.status = 1
         ORDER BY p.data_pubblicazione DESC"
    );
} else {
    $stmt = $conn->prepare(
        "SELECT p.id_prodotto, p.nome_prodotto, p.prezzo, p.descrizione, p.condizione,
                u.username, u.indirizzo, u.anno_scuola
         FROM prodotti p
         JOIN utenti u ON p.id_utente_owner = u.id_utente
         WHERE p.status = 1 AND p.categoria = ?
         ORDER BY p.data_pubblicazione DESC"
    );
    $stmt->bind_param("s", $cat_attiva);
}
$stmt->execute();
$result = $stmt->get_result();
$tot = $result->num_rows;

// Carico in un set gli id dei preferiti dell'utente loggato (per mostrare cuoricino pieno o vuoto)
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
            <span class="hero-eyebrow">Ciao <?= h($_SESSION['nome'] ?? 'studente') ?></span>
            <h1>Cosa cerchi oggi?</h1>
            <p><?= $tot ?> annunci attivi<?= $cat_attiva !== '' ? " in <strong>$cat_attiva</strong>" : '' ?>.</p>
        </div>
    </section>

    <!-- Filtri categoria -->
    <div class="filter-bar">
        <a href="home.php" class="chip <?= $cat_attiva === '' ? 'chip-active' : '' ?>">Tutto</a>
        <?php foreach ($CATEGORIE as $cat): ?>
            <a href="home.php?categoria=<?= urlencode($cat) ?>"
               class="chip <?= $cat_attiva === $cat ? 'chip-active' : '' ?>">
                <?= $cat ?>
            </a>
        <?php endforeach; ?>
        <div class="filter-count"><?= $tot ?> <?= $tot === 1 ? 'risultato' : 'risultati' ?></div>
    </div>

    <?php if ($tot === 0): ?>
        <div class="empty">
            <div class="empty-icon">🔎</div>
            <h3>Nessun annuncio</h3>
            <p>Nessun prodotto in questa categoria. Prova con un'altra.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php while ($prodotto = $result->fetch_assoc()): ?>
                <?php $id_p = (int)$prodotto['id_prodotto']; $e_preferito = isset($preferiti_set[$id_p]); ?>
                <div class="card-wrap">
                <a class="heart-btn <?= $e_preferito ? 'heart-active' : '' ?>"
                   href="./php/toggle_preferito.php?id=<?= $id_p ?>&return=/codice/home.php<?= $cat_attiva !== '' ? '?categoria=' . urlencode($cat_attiva) : '' ?>"
                   title="<?= $e_preferito ? 'Rimuovi dai preferiti' : 'Aggiungi ai preferiti' ?>"><?= $e_preferito ? '♥' : '♡' ?></a>
                <a class="card" href="./php/dettaglio_prodotto.php?id=<?= $prodotto['id_prodotto'] ?>">
                    <div class="card-media">
                        <div class="prod-vis">
                            <?php
                            $id_p = (int)$prodotto['id_prodotto'];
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
                        <?php if (!empty($prodotto['condizione'])): ?>
                            <span class="cond-tag cond-tag-sm" style="align-self:flex-start; margin-top:4px;"><?= $prodotto['condizione'] ?></span>
                        <?php endif; ?>
                        <div class="card-meta">
                            <span class="card-seller">@<?= h($prodotto['username']) ?></span>
                            <span class="card-school">
                                <?= ucfirst($prodotto['indirizzo']) ?>
                                · <?= (int)$prodotto['anno_scuola'] ?>°
                            </span>
                        </div>
                    </div>
                </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include('./template/footer.php'); ?>
