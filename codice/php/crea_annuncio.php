<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');
include('./annunci.php')





?>

<?php
$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_prodotto = ?;");
$stmt->bind_param("s", $_GET["id"]);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

?>

<form method="POST" action="modifica_annuncio_check.php?id=<?= $row['id_prodotto']; ?>">

    <label for="nome_prodotto">Nome prodotto</label>
    <input type="text" id="nome_prodotto" name="nome_prodotto" placeholder="Inserisci il tuo nome del prodotto" value=<?php $row["nome_prodotto"]?>>

    <label for="prezzo">Prezzo</label>
    <input type="number" id="prezzo" name="prezzo" placeholder="Inserisci il prezzo del prodotto" value=<?php $row["prezzo"]?>>

    <label for="prezzo">Descrizione</label>
    <input type="text" id="descrizione" name="descrizione" placeholder="Inserisci la descrizione del prodotto" value=<?php $row["descrizione"]?>>

    <input type="submit" value="Invia">
</form>

<?php

include("../template/footer.php")

?>