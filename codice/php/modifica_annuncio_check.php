<?php
include('../conf/db_config.php');

$stmt = $conn->prepare("SELECT * FROM prodotti WHERE id_prodotto = ?;");
$stmt->bind_param("s", $_GET["id"]);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

?>