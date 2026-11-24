<?php
// comprova les dades del formulari de login.php

require_once "includes/iniciar_sessio.php";
require_once "config/database.php";
require_once "includes/validacions.php";

// nomes acceptem el formulari enviat per post
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: login.php");
    exit;
}

// 1. agafem les dades del formulari
$email = text($_POST, 'email');
$contrasenya = isset($_POST['contrasenya']) && is_string($_POST['contrasenya']) ? $_POST['contrasenya'] : "";

// 2. validem (camp buit, format, contrasenya...)
$errors = validarLogin($email, $contrasenya);

if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    $_SESSION['login_email'] = $email;
    header("Location: login.php");
    exit;
}

// 3. busquem l'usuari amb una consulta preparada per evitar la injeccio sql
$sql = "SELECT u.id, u.nom, u.cognoms, u.contrasenya, r.nom AS rol
        FROM usuaris u
        INNER JOIN rols r ON u.rol_id = r.id
        WHERE u.email = :email";
$consulta = $pdo->prepare($sql);
$consulta->execute(['email' => $email]);
$usuari = $consulta->fetch();

// 4. mirem que l'usuari existeix i que la contrasenya coincideix amb el hash
if (!$usuari || !password_verify($contrasenya, $usuari['contrasenya'])) {
    // no diem si ha fallat el correu o la contrasenya, es mes segur
    $_SESSION['login_error'] = "El correu o la contrasenya no són correctes.";
    $_SESSION['login_email'] = $email;
    header("Location: login.php");
    exit;
}

// 5. login be: guardem les dades a la sessio
session_regenerate_id(true);
$_SESSION['usuari_id'] = $usuari['id'];
$_SESSION['nom'] = $usuari['nom'] . " " . $usuari['cognoms'];
$_SESSION['rol'] = $usuari['rol'];

header("Location: alumnes.php");
exit;
