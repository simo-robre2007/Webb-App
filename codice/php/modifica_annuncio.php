<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');
include('./annunci.php')


$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_prodotto = ?;");
$stmt->bind_param("s", $_GET["id"]);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

?>


<label for="nome_prodotto">nome prodotto</label>
<input type="text" id="nome_prodotto" name="nome_prodotto" placeholder="Inserisci il tuo nome del prodotto" value=<?php $row["nome_prodotto"]?>>

<label for="prezzo">Prezzo</label>
<input type="text" id="prezzo" name="prezzo" placeholder="Inserisci il prezzo del prodotto" value=<?php $row["prezzo"]?>>
