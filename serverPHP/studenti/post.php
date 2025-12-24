<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO studenti (nume, prenume, CNP, an, serie)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["nume"],
    $data["prenume"],
    $data["CNP"],
    $data["an"],
    $data["serie"]
]);

echo json_encode([
    "message" => "Student inserat",
    "id" => $pdo->lastInsertId()
]);
