<?php
include('./template/header_riservato.php');
include('./conf/db_config.php');

$query = "SELECT p.id_prodotto, p.nome_prodotto, p.prezzo, p.descrizione,
                 u.username, u.indirizzo, u.anno_scuola
          FROM prodotti p
          JOIN utenti u ON p.id_utente_owner = u.id_utente
          WHERE p.status = 1
          ORDER BY p.data_pubblicazione DESC";

$result = $conn->query($query);
$tot = $result ? $result->num_rows : 0;
?>

<div class="home">

    <section class="hero">
        <div class="hero-text">
            <span class="hero-eyebrow">Ciao <?= $_SESSION['nome'] ?? 'studente' ?> 👋</span>
            <h1>Cosa cerchi oggi?</h1>
            <p><?= $tot ?> annunci attivi nella tua scuola.</p>
        </div>
    </section>

    <?php if ($tot === 0): ?>
        <div class="empty">
            <div class="empty-icon">🔎</div>
            <h3>Nessun annuncio</h3>
            <p>Sii il primo a pubblicare qualcosa!</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php while ($prodotto = $result->fetch_assoc()): ?>
                <a class="card" href="./php/dettaglio_prodotto.php?id=<?= $prodotto['id_prodotto'] ?>">
                    <div class="card-media">
                        <div class="prod-vis">
                            <?php
                            // Percorso della prima immagine del prodotto (su disco)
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
                        <div class="card-title"><?= $prodotto['nome_prodotto'] ?></div>
                        <div class="card-price">€<?= number_format($prodotto['prezzo'], 0) ?></div>
                        <div class="card-meta">
                            <span class="card-seller">@<?= $prodotto['username'] ?></span>
                            <span class="card-school">
                                <?= ucfirst($prodotto['indirizzo']) ?>
                                · <?= (int)$prodotto['anno_scuola'] ?>°
                            </span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include('./template/footer.php'); ?>
