<?php
// dades del formulari per crear (sense id) o modificar (amb id) un alumne

require_once __DIR__ . "/admin.php";
require_once __DIR__ . "/validacions.php";

$id = (int) text($_GET, 'id');
$esNou = $id === 0;
$titol = $esNou ? "Nou alumne" : "Modificar alumne";

// 1. dades de l'alumne (buides si es nou)
$alumne = ['nom' => "", 'cognoms' => "", 'email' => "", 'data_naixement' => ""];
$notes = [];   // classe_assignatura_id => nota, de les assignatures on ja esta matriculat

if (!$esNou) {
    $consulta = $pdo->prepare("SELECT nom, cognoms, email, data_naixement FROM alumnes WHERE id = :id");
    $consulta->execute(['id' => $id]);
    $alumne = $consulta->fetch();

    if (!$alumne) {
        header("Location: alumnes.php");
        exit;
    }

    $consulta = $pdo->prepare("SELECT classe_assignatura_id, nota FROM matricules WHERE alumne_id = :id");
    $consulta->execute(['id' => $id]);
    foreach ($consulta->fetchAll() as $fila) {
        $notes[$fila['classe_assignatura_id']] = $fila['nota'];
    }
}
$seleccionades = array_keys($notes);

// 2. assignatures que es poden triar, agrupades per classe
$sql = "SELECT ca.id, asg.nom AS assignatura, c.nom AS classe, c.any_academic
        FROM classe_assignatura ca
        INNER JOIN assignatures asg ON ca.assignatura_id = asg.id
        INNER JOIN classes c ON ca.classe_id = c.id
        ORDER BY c.any_academic DESC, c.nom, asg.nom";
$oferta = [];
foreach ($pdo->query($sql)->fetchAll() as $fila) {
    $oferta[$fila['classe'] . " (" . $fila['any_academic'] . ")"][] = $fila;
}

// 3. errors i dades que ens pot enviar guardar_alumne.php
$errors = [];
if (isset($_SESSION['formulari_alumne']) && $_SESSION['formulari_alumne']['id'] === $id) {
    $errors = $_SESSION['formulari_alumne']['errors'];
    $alumne = $_SESSION['formulari_alumne']['dades'];
    $seleccionades = $_SESSION['formulari_alumne']['assignatures'];
}
unset($_SESSION['formulari_alumne']);
