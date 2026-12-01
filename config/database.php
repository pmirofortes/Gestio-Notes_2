<?php
// connexio a la base de dades amb pdo

$servidor = "localhost";
$base_dades = "gestio_notes";
$usuari_bd = "root";
$contrasenya_bd = "";   // a wampp esta buida per defecte

try {
    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$base_dades;charset=utf8mb4",
        $usuari_bd,
        $contrasenya_bd
    );

    // que pdo avisi si hi ha algun error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // que els resultats es puguin llegir com $fila['nom']
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // no ensenyem l'error de veritat perque podria sortir informacio delicada
    die("No s'ha pogut connectar amb la base de dades.");
}
