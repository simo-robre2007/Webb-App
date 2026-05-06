<?php
include('../conf/db_config.php');

$stmt = $conn->prepare("UPDATE prodotti SET nome_prodotto = ?, prezzo = ?, descrizione = ? WHERE id_prodotto = ?");
$stmt->bind_param("ssss",$_POST["nome_prodotto"], $_POST["prezzo"], $_POST["descrizione"], $_GET["id"]);
$stmt->execute();

header("Location: ./annunci.php");
?>