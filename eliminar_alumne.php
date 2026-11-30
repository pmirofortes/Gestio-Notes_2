<?php
// elimina un alumne, les seves matricules i les seves notes

require_once "includes/admin.php";
require_once "includes/validacions.php";

$id = (int) text($_POST, 'id');

if ($_SERVER['REQUEST_METHOD'] !== "POST" || $id === 0) {
    header("Location: alumnes.php");
    exit;
}

// no hi ha esborrat en cascada: dins d'una transaccio s'esborren primer les matricules
// (que tenen les notes) i despres l'alumne, aixi no queda cap registre orfe
// si alguna part falla es desfa tot
try {
    $pdo->beginTransaction();

    $consulta = $pdo->prepare("DELETE FROM matricules WHERE alumne_id = :id");
    $consulta->execute(['id' => $id]);

    $consulta = $pdo->prepare("DELETE FROM alumnes WHERE id = :id");
    $consulta->execute(['id' => $id]);
    $eliminat = $consulta->rowCount() === 1;

    $pdo->commit();

    if ($eliminat) {
        $_SESSION['missatge'] = "Alumne eliminat amb les seves matrícules i notes.";
    } else {
        $_SESSION['error'] = "Aquest alumne ja no existeix.";
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = "No s'ha pogut eliminar l'alumne. No s'ha esborrat res, torna-ho a provar.";
}

header("Location: alumnes.php");
exit;
