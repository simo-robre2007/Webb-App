<?php
include('./template/header_riservato.php');
include('./conf/db_config.php');
?>

<style>
    .prodotti-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        padding: 20px;
        text-align: center;
    }

    .card-prodotto {
        width: 250px;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        background-color: #fff;
        transition: transform 0.2s;
    }

    .card-prodotto:hover {
        transform: translateY(-5px);
    }

    .prezzo {
        font-size: 1.2em;
        color: #2ecc71;
        font-weight: bold;
        margin: 10px 0;
    }

    .info-venditore {
        font-size: 0.9em;
        color: #555;
        border-top: 1px solid #eee;
        padding-top: 10px;
        margin-top: 10px;
    }

    .data-pubblicazione {
        font-size: 0.8em;
        color: #aaa;
        margin-bottom: 15px;
    }

    .btn-vedi {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-vedi:hover {
        background-color: #2980b9;
    }
</style>

<section class="prodotti-container">

<?php
$query = "SELECT p.*, u.nome, u.indirizzo 
          FROM PRODOTTI p 
          JOIN UTENTI u ON p.id_utente_owner = u.id_utente 
          WHERE p.status = 1";

$result = $conn->query($query);

while($prodotto = $result->fetch_assoc()): 
?>
    <div class="card-prodotto">
        <h3><?= htmlspecialchars($prodotto['nome_prodotto']); ?></h3>
        
        <p class="prezzo"><?= number_format($prodotto['prezzo'], 2); ?>€</p>
        
        <div class="info-venditore">
            <p>👤 Venditore: <strong><?= htmlspecialchars($prodotto['nome']); ?></strong></p>
            <p>📍 <?= htmlspecialchars($prodotto['indirizzo']); ?></p>
        </div>

        <p class="data-pubblicazione">
            Pubblicato il: <?= $prodotto['data_pubblicazione']; ?>
        </p>
        
        <a href="./php/dettaglio_prodotto.php?id=<?= $prodotto['id_prodotto']; ?>" class="btn-vedi">
            Vedi prodotto
        </a>
    </div>
<?php endwhile; ?>

</section>

<?php
include './template/footer.php';
?>