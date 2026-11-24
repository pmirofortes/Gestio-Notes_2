<?php
// dades del formulari per crear (sense id) o modificar (amb id) un usuari

require_once __DIR__ . "/admin.php";
require_once __DIR__ . "/validacions.php";

$id = (int) text($_GET, 'id');
$esNou = $id === 0;
$esJo = $id === (int) $_SESSION['usuari_id'];
$titol = $esNou ? "Nou usuari" : "Modificar usuari";

$usuari = ['nom' => "", 'cognoms' => "", 'email' => "", 'rol_id' => ""];

if (!$esNou) {
    $consulta = $pdo->prepare("SELECT nom, cognoms, email, rol_id FROM usuaris WHERE id = :id");
    $consulta->execute(['id' => $id]);
    $usuari = $consulta->fetch();

    if (!$usuari) {
        header("Location: usuaris.php");
        exit;
    }
}

$rols = $pdo->query("SELECT id, nom FROM rols ORDER BY nom")->fetchAll();

// errors i dades que ens pot enviar guardar_usuari.php (la contrasenya mai)
$errors = [];
if (isset($_SESSION['formulari_usuari']) && $_SESSION['formulari_usuari']['id'] === $id) {
    $errors = $_SESSION['formulari_usuari']['errors'];
    $usuari = $_SESSION['formulari_usuari']['dades'];
}
unset($_SESSION['formulari_usuari']);
