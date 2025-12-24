<?php
require_once "../config/headers.php";
require_once "../config/database.php";

$id = $_GET["id"];
$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE proiecte
        SET denumire=?, data_predare=?, termen_limita=?, nota=?
        WHERE idproiect=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $data["denumire"],
    $data["data_predare"],
    $data["termen_limita"],
    $data["nota"],
    $id
]);

echo json_encode(["message" => "Proiect actualizat"]);
