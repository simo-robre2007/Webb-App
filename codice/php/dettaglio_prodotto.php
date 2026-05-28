<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');


$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../home.php');
    exit;
}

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


if (!$row) {
    header('Location: ../home.php');
    exit;
}

// h() = htmlspecialchars (helper definito in db_config.php) per prevenire XSS
$nome = h($row['nome_prodotto']);
$prezzo = number_format((float)$row['prezzo'], 2, ',', '.');
$descr = h($row['descrizione']);
$data_pub = date('d/m/Y', strtotime($row['data_pubblicazione']));
$username = h($row['username']);
$email = h($row['email']);
$indirizzo = h($row['indirizzo']);
$anno = (int)$row['anno_scuola'];
$iniziale = mb_substr($nome, 0, 1); //funzione che taglia una stringa, sicura con caratteri accentati | parti dal carattere in posizione 0 |  prendi solo 1 carattere
$ini_user = mb_substr($username, 0, 1);
?>

<div class="product-page">
    <a href="../home.php" class="link-back">← Torna agli annunci</a>

    <div class="product-detail">

        
        <div class="product-media">
            <?php
            $dir = DIR_BASE . "img/prodotti/$id/";
            $immagini = glob($dir . "*.png");
            sort($immagini); // 1.png, 2.png, 3.png in ordine
            // URL pronti per il browser
            $urls = array_map(fn($img) => "/codice/img/prodotti/$id/" . basename($img), $immagini);
            ?>
            <?php if (!empty($urls)): ?>
                <div class="gallery-main">
                    <?php if (count($urls) > 1): ?>
                        <button type="button" class="gallery-arrow gallery-prev" onclick="cambiaImg(-1)" aria-label="Precedente">‹</button>
                    <?php endif; ?>
                    <img id="img-principale" src="<?= $urls[0] ?>" alt="<?= $nome ?>">
                    <?php if (count($urls) > 1): ?>
                        <button type="button" class="gallery-arrow gallery-next" onclick="cambiaImg(1)" aria-label="Successiva">›</button>
                    <?php endif; ?>
                </div>

                <?php if (count($urls) > 1): ?>
                    <div class="thumbs">
                        <?php foreach ($urls as $i => $url): ?>
                            <img class="thumb <?= $i === 0 ? 'thumb-active' : '' ?>"
                                 data-idx="<?= $i ?>"
                                 src="<?= $url ?>"
                                 style="width:100%; height:100%; object-fit:cover; cursor:pointer;"
                                 onclick="vaiA(<?= $i ?>)">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <script>
                    const immaginiProdotto = <?= json_encode($urls) ?>;
                    let idxCorrente = 0;
                    function mostraImg(i) {
                        idxCorrente = (i + immaginiProdotto.length) % immaginiProdotto.length;
                        document.getElementById('img-principale').src = immaginiProdotto[idxCorrente];
                        document.querySelectorAll('.thumb').forEach(t =>
                            t.classList.toggle('thumb-active', Number(t.dataset.idx) === idxCorrente)
                        );
                    }
                    function cambiaImg(delta) { mostraImg(idxCorrente + delta); }
                    function vaiA(i) { mostraImg(i); }
                </script>
            <?php else: ?>
                <div class="prod-vis">
                    <span class="prod-vis-fallback"><?= $iniziale ?></span>
                </div>
            <?php endif; ?>
        </div>

    
        <div class="product-info">
            <?php if (!empty($row['condizione'])): ?>
                <span class="cond-tag">Condizione: <?= h($row['condizione']) ?></span>
            <?php endif; ?>
            <h1><?= $nome ?></h1>

            <div class="price-row">
                <div class="price-big">€<?= $prezzo ?></div>
                <span class="price-note">spedizione concordata</span>
            </div>

            
            <div class="pub-date">
                Pubblicato il <?= $data_pub ?>
            </div>

            
            <div class="desc">
                <h3>Descrizione</h3>
                <p><?= nl2br($descr) ?></p>
            </div>

            <!-- Card venditore (cliccabile -> profilo pubblico con recensioni) -->
            <div class="desc" style="border-bottom: none; padding-bottom: 0;">
                <h3>Venditore e recensioni</h3>
                <p style="margin-bottom: 8px;">Clicca per vedere il profilo e le recensioni ⭐</p>
            </div>
            <a href="./profilo_utente.php?id=<?= (int)$row['id_utente_owner'] ?>" class="seller-card" style="text-decoration: none;">
                <div class="seller-avatar"><?= $ini_user ?></div>
                <div>
                    <div class="seller-name">@<?= $username ?></div>
                    <div class="seller-school">
                        <?= $indirizzo ?> · <?= $anno ?>°
                    </div>
                </div>
            </a>

            <!-- Form contatta venditore -->
            <?php
            $id_loggato = (int)($_SESSION['id_utente'] ?? 0);
            $sono_io_il_venditore = ($id_loggato === (int)$row['id_utente_owner']);
            ?>

            <?php if (isset($_GET['msg'])): ?>
                <?php if ($_GET['msg'] === 'inviato'): ?>
                    <div class="alert-success">Messaggio inviato! Il venditore ti risponderà via mail.</div>
                <?php elseif ($_GET['msg'] === 'errInvio'): ?>
                    <div class="err">Errore nell'invio del messaggio. Riprova.</div>
                <?php elseif ($_GET['msg'] === 'campiVuoti'): ?>
                    <div class="err">Compila tutti i campi prima di inviare.</div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($sono_io_il_venditore): ?>
                <div class="safety">
                    <strong>Questo è il tuo annuncio.</strong> Non puoi inviare un messaggio a te stesso.
                </div>
            <?php else: ?>
                <form class="contact-form" method="POST" action="invia_messaggio.php">
                    <input type="hidden" name="id_prodotto" value="<?= $id ?>">

                    <label class="field">
                        <span>Oggetto</span>
                        <input type="text" name="oggetto"
                               value="Interessato a <?= $nome ?>"
                               required>
                    </label>

                    <label class="field">
                        <span>Messaggio</span>
                        <textarea name="messaggio" rows="5"
                                  placeholder="Ciao @<?= $username ?>, sono interessato/a al tuo annuncio…"
                                  required></textarea>
                    </label>

                    <button type="submit" class="btn btn-primary btn-block">
                        Invia messaggio
                    </button>
                </form>

                <div class="safety">
                    <strong>Come funziona.</strong> Il messaggio arriverà al venditore via mail. Quando ti risponderà, la risposta tornerà direttamente alla tua email istituzionale.
                </div>
            <?php endif; ?>

        </div>

    </div>
</div>

<?php include('../template/footer.php'); ?>