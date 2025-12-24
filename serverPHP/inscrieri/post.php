<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO inscrieri (idstudent, idproiect, data_inscriere, status)
        VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["idstudent"],
    $data["idproiect"],
    $data["data_inscriere"],
    $data["status"]
]);

echo json_encode(["message" => "Inscriere realizată"]);
