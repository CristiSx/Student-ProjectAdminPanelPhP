<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM studenti WHERE idstudent=?");
$stmt->execute([$id]);

echo json_encode(["message" => "Student șters"]);
