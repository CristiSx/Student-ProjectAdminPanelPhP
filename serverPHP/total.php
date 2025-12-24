<?php
require_once "config/headers.php";
require_once "config/database.php";

$sql = "
SELECT 
    i.idinscriere,
    s.nume,
    s.prenume,
    p.denumire,
    p.data_predare,
    p.termen_limita,
    i.data_inscriere,
    p.nota,
    i.status
FROM studenti s
INNER JOIN inscrieri i ON s.idstudent = i.idstudent
INNER JOIN proiecte p ON i.idproiect = p.idproiect
";

$stmt = $pdo->query($sql);
echo json_encode($stmt->fetchAll());
