<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

// 1) Legge l'id dall'URL
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../home.php');
    exit;
}

// 2) Query al DB con JOIN su utenti
$stmt = $conn->prepare(
    "SELECT p.*, u.username, u.nome AS nome_utente, u.cognome,
            u.email, u.indirizzo, u.anno_scuola, u.nome_scuola
     FROM prodotti p
     JOIN utenti u ON p.id_utente_owner = u.id_utente
     WHERE p.id_prodotto = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Se il prodotto non esiste → redirect
if (!$row) {
    header('Location: ../home.php');
    exit;
}

$nome = ($row['nome_prodotto']);
$prezzo = number_format((float)$row['prezzo'], 2, ',', '.'); //quante cifre decimali mostrare | separatore decimale | separatore delle migliaia
$descr = ($row['descrizione']);
$data_pub = date('d/m/Y', strtotime($row['data_pubblicazione'])); //converte quella stringa in un numero | riconverte il timestamp in stringa leggibile
$username = ($row['username']);
$email = ($row['email']); 
$indirizzo = ($row['indirizzo']);
$anno = ($row['anno_scuola']);
$iniziale = mb_substr($nome, 0, 1); //funzione che taglia una stringa, sicura con caratteri accentati | parti dal carattere in posizione 0 |  prendi solo 1 carattere
$ini_user = mb_substr($username, 0, 1);
?>

<div class="product-page">
    <a href="../home.php" class="link-back">← Torna agli annunci</a>

    <div class="product-detail">

        <!-- Immagini -->
        <div class="product-media">
            <?php
            $dir = DIR_BASE . "img/prodotti/$id/";
            $immagini = glob($dir . "*.png");
            sort($immagini); // 1.png, 2.png, 3.png in ordine
            ?>
            <?php if (!empty($immagini)): ?>
                <div class="prod-vis" id="img-principale">
                    <img src="/codice/img/prodotti/<?= $id ?>/<?= basename($immagini[0]) ?>" alt="<?= $nome ?>">
                </div>
                <?php if (count($immagini) > 1): ?>
                    <div class="thumbs">
                        <?php foreach ($immagini as $img): ?>
                            <img class="thumb"
                                 src="/codice/img/prodotti/<?= $id ?>/<?= basename($img) ?>"
                                 style="width:100%; height:100%; object-fit:cover; cursor:pointer;"
                                 onclick="document.querySelector('#img-principale img').src = this.src">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="prod-vis">
                    <span class="prod-vis-fallback"><?= $iniziale ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Informazioni prodotto -->
        <div class="product-info">
            <h1><?= $nome ?></h1>

            <div class="price-row">
                <div class="price-big">€<?= $prezzo ?></div>
                <span class="price-note">spedizione concordata</span>
            </div>

            <!-- Data pubblicazione -->
            <div class="pub-date">
                Pubblicato il <?= $data_pub ?>
            </div>

            <!-- Descrizione -->
            <div class="desc">
                <h3>Descrizione</h3>
                <p><?= nl2br($descr) ?></p>
            </div>

            <!-- Card venditore -->
            <div class="seller-card">
                <div class="seller-avatar"><?= $ini_user ?></div>
                <div>
                    <div class="seller-name">@<?= $username ?></div>
                    <div class="seller-school">
                        <?= $indirizzo ?> · <?= $anno ?>°
                    </div>
                </div>
            </div>

            <!-- Azioni -->
            <div class="actions">
                <a class="btn btn-primary btn-block"
                   href="mailto:<?= $email ?>?subject=Interessato+a+<?= urlencode($row['nome_prodotto']) ?>">
                    ✉ Contatta venditore
                </a>
            </div>

        </div>

    </div>
</div>

<?php include('../template/footer.php'); ?>