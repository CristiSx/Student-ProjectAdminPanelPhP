<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO proiecte (denumire, data_predare, termen_limita, nota)
        VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["denumire"],
    $data["data_predare"],
    $data["termen_limita"],
    $data["nota"]
]);

echo json_encode(["message" => "Proiect inserat"]);
