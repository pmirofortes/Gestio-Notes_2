<?php
// dades del llistat d'usuaris (nomes per a administradors)

require_once __DIR__ . "/sessio.php";
require_once __DIR__ . "/../config/database.php";

if ($_SESSION['rol'] !== "admin") {
    header("Location: alumnes.php");
    exit;
}

$titol = "Usuaris";

$consulta = $pdo->prepare(
    "SELECT u.id, u.nom, u.cognoms, u.email, r.nom AS rol
     FROM usuaris u
     INNER JOIN rols r ON u.rol_id = r.id
     ORDER BY u.cognoms, u.nom"
);
$consulta->execute();
$usuaris = $consulta->fetchAll();
