<?php
require_once "../common/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];

$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE studenti
        SET nume=?, prenume=?, CNP=?, an=?, serie=?
        WHERE idstudent=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["nume"],
    $data["prenume"],
    $data["CNP"],
    $data["an"],
    $data["serie"],
    $id
]);

echo json_encode(["message" => "Student actualizat"]);
