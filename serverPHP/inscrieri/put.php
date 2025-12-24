<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];
$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE inscrieri
        SET idstudent=?, idproiect=?, data_inscriere=?, status=?
        WHERE idinscriere=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["idstudent"],
    $data["idproiect"],
    $data["data_inscriere"],
    $data["status"],
    $id
]);

echo json_encode(["message" => "Inscriere actualizată"]);
