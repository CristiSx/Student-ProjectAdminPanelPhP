<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM inscrieri WHERE idinscriere=?");
$stmt->execute([$id]);

echo json_encode(["message" => "Inscriere ștearsă"]);
