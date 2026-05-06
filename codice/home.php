<?php
include('./template/header_riservato.php');
include('./conf/db_config.php');
?>

<section class="prodotti-container">

<?php
$query = "SELECT p.*, u.username, u.indirizzo 
          FROM prodotti p 
          JOIN utenti u ON p.id_utente_owner = u.id_utente 
          WHERE p.status = 1";

$result = $conn->query($query);

while($prodotto = $result->fetch_assoc()){
?>
    <div class="card-prodotto">
        <h3><?= htmlspecialchars($prodotto['nome_prodotto']); ?></h3>
        
        <div class="info-venditore">
            <p> Venditore: <strong><?= htmlspecialchars($prodotto['username']); ?></strong></p>
            <p> <?= htmlspecialchars($prodotto['indirizzo']); ?></p>
        </div>

        <p class="prezzo"><?= number_format($prodotto['prezzo'], 2); ?>€</p>

        <p class="data-pubblicazione">
            Pubblicato il: <?= $prodotto['data_pubblicazione']; ?>
        </p>
        
        <a href="./php/dettaglio_prodotto.php?id=<?= $prodotto['id_prodotto']; ?>" class="btn-vedi">
            Vedi prodotto
        </a>
    </div>
<?php 
}
?>

</section>

<?php
include './template/footer.php';
?>