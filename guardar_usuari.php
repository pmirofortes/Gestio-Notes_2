<?php
// crea o modifica un usuari

require_once "includes/admin.php";
require_once "includes/validacions.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: usuaris.php");
    exit;
}

// 1. agafem les dades del formulari (id 0 vol dir usuari nou)
$id = (int) text($_POST, 'id');
$dades = [
    'nom' => text($_POST, 'nom'),
    'cognoms' => text($_POST, 'cognoms'),
    'email' => text($_POST, 'email'),
    'rol_id' => (int) text($_POST, 'rol_id'),
];
$contrasenya = isset($_POST['contrasenya']) && is_string($_POST['contrasenya']) ? $_POST['contrasenya'] : "";

// 2. si es modifica, l'usuari ha d'existir
if ($id !== 0) {
    $consulta = $pdo->prepare("SELECT rol_id FROM usuaris WHERE id = :id");
    $consulta->execute(['id' => $id]);
    $actual = $consulta->fetch();

    if (!$actual) {
        header("Location: usuaris.php");
        exit;
    }

    // un administrador no es pot canviar el rol a ell mateix, aixi sempre en queda un
    if ($id === (int) $_SESSION['usuari_id']) {
        $dades['rol_id'] = $actual['rol_id'];
    }
}

// 3. validem les dades
$errors = validarUsuari($dades, $contrasenya, $id === 0);

if (!isset($errors['email'])) {
    $consulta = $pdo->prepare("SELECT id FROM usuaris WHERE email = :email AND id <> :id");
    $consulta->execute(['email' => $dades['email'], 'id' => $id]);
    if ($consulta->fetch()) {
        $errors['email'] = "Ja hi ha un usuari amb aquest correu.";
    }
}

$consulta = $pdo->prepare("SELECT id FROM rols WHERE id = :id");
$consulta->execute(['id' => $dades['rol_id']]);
if (!$consulta->fetch()) {
    $errors['rol_id'] = "Tria un rol.";
}

// 4. guardem l'usuari (de la contrasenya nomes es guarda el hash)
if (empty($errors)) {
    try {
        if ($id === 0) {
            $consulta = $pdo->prepare("INSERT INTO usuaris (nom, cognoms, email, rol_id, contrasenya)
                                       VALUES (:nom, :cognoms, :email, :rol_id, :contrasenya)");
            $consulta->execute($dades + ['contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)]);
        } else {
            $sql = "UPDATE usuaris SET nom = :nom, cognoms = :cognoms, email = :email, rol_id = :rol_id";
            $parametres = $dades + ['id' => $id];

            if ($contrasenya !== "") {
                $sql .= ", contrasenya = :contrasenya";
                $parametres['contrasenya'] = password_hash($contrasenya, PASSWORD_DEFAULT);
            }

            $consulta = $pdo->prepare($sql . " WHERE id = :id");
            $consulta->execute($parametres);
        }
    } catch (PDOException $e) {
        $errors['general'] = "No s'ha pogut guardar l'usuari. Torna-ho a provar.";
    }
}

// 5. si hi ha errors tornem al formulari amb el que s'havia escrit
if (!empty($errors)) {
    $_SESSION['formulari_usuari'] = ['id' => $id, 'errors' => $errors, 'dades' => $dades];
    header("Location: formulari_usuari.php" . ($id !== 0 ? "?id=" . $id : ""));
    exit;
}

$_SESSION['missatge'] = $id === 0 ? "Usuari creat correctament." : "Usuari modificat correctament.";
header("Location: usuaris.php");
exit;
