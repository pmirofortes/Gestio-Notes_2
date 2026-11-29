<?php
// elimina un usuari

require_once "includes/admin.php";
require_once "includes/validacions.php";

$id = (int) text($_POST, 'id');

if ($_SERVER['REQUEST_METHOD'] !== "POST" || $id === 0) {
    header("Location: usuaris.php");
    exit;
}

// un administrador no es pot eliminar a ell mateix, aixi sempre en queda un
if ($id === (int) $_SESSION['usuari_id']) {
    $_SESSION['error'] = "No pots eliminar el teu propi usuari.";
    header("Location: usuaris.php");
    exit;
}

try {
    $consulta = $pdo->prepare("DELETE FROM usuaris WHERE id = :id");
    $consulta->execute(['id' => $id]);

    if ($consulta->rowCount() === 1) {
        $_SESSION['missatge'] = "Usuari eliminat correctament.";
    } else {
        $_SESSION['error'] = "Aquest usuari ja no existeix.";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "No s'ha pogut eliminar l'usuari. Torna-ho a provar.";
}

header("Location: usuaris.php");
exit;
