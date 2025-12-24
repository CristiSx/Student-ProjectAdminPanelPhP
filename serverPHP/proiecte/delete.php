<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM proiecte WHERE idproiect=?");
$stmt->execute([$id]);

echo json_encode(["message" => "Proiect șters"]);
