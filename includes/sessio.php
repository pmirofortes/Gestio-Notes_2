<?php
// protegeix les pagines privades
// s'inclou a dalt de tot de cada pagina que nomes es pot veure amb login

require_once __DIR__ . "/iniciar_sessio.php";
require_once __DIR__ . "/../config/database.php";

// si no hi ha usuari a la sessio vol dir que no ha fet login: cap al login
if (!isset($_SESSION['usuari_id'])) {
    header("Location: login.php");
    exit;
}

// tornem a llegir l'usuari perque un administrador el pot haver modificat o eliminat
// mentre tenia la sessio oberta
$consulta = $pdo->prepare("SELECT u.nom, u.cognoms, r.nom AS rol
                           FROM usuaris u
                           INNER JOIN rols r ON u.rol_id = r.id
                           WHERE u.id = :id");
$consulta->execute(['id' => $_SESSION['usuari_id']]);
$usuariSessio = $consulta->fetch();

if (!$usuariSessio) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$_SESSION['nom'] = $usuariSessio['nom'] . " " . $usuariSessio['cognoms'];
$_SESSION['rol'] = $usuariSessio['rol'];
$esAdmin = $_SESSION['rol'] === "admin";
