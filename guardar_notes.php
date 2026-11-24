<?php
// guarda les notes que venen del formulari de alumne.php
// cada nota es de una matricula: si el camp es buit la nota queda a null
// (l'alumne continua matriculat), si te valor es modifica

require_once "includes/sessio.php";
require_once "config/database.php";

// 1. nomes acceptem el formulari enviat per post i amb l'id d'un alumne
//    (aqui encara no es recupera cap nota, nomes es comprova que arribin les dades)
if ($_SERVER['REQUEST_METHOD'] !== "POST" || !isset($_POST['alumne_id']) || !is_numeric($_POST['alumne_id'])) {
    header("Location: alumnes.php");
    exit;
}
$alumneId = (int) $_POST['alumne_id'];
$notes = isset($_POST['notes']) && is_array($_POST['notes']) ? $_POST['notes'] : [];

// 2. assignatures on esta matriculat l'alumne
//    aixi ningu pot posar una nota d'una matricula que no es d'aquest alumne canviant el formulari
$consulta = $pdo->prepare("SELECT m.id, asg.nom
                           FROM matricules m
                           INNER JOIN classe_assignatura ca ON m.classe_assignatura_id = ca.id
                           INNER JOIN assignatures asg ON ca.assignatura_id = asg.id
                           WHERE m.alumne_id = :alumne");
$consulta->execute(['alumne' => $alumneId]);
$matricules = [];
foreach ($consulta->fetchAll() as $fila) {
    $matricules[$fila['id']] = $fila['nom'];
}

// si l'alumne no existeix o no esta matriculat de res tornem al llistat
if (empty($matricules)) {
    header("Location: alumnes.php");
    exit;
}

// 3. validem totes les notes abans de guardar res
$errors = [];
$perGuardar = [];   // matricula_id => nota (null si s'ha d'esborrar)

foreach ($notes as $matriculaId => $valor) {
    $matriculaId = (int) $matriculaId;

    if (!isset($matricules[$matriculaId])) {
        $errors[] = "Hi ha una assignatura on l'alumne no està matriculat.";
        continue;
    }

    $valor = trim(str_replace(",", ".", $valor));   // acceptem 7,5 i 7.5

    if ($valor === "") {
        $perGuardar[$matriculaId] = null;
    } elseif (!preg_match('/^\d{1,2}(\.\d{1,2})?$/', $valor) || (float) $valor > 10) {
        $errors[] = $matricules[$matriculaId] . ": la nota ha de ser un número entre 0 i 10 (màxim 2 decimals).";
    } else {
        $perGuardar[$matriculaId] = $valor;
    }
}

// si hi ha errors no guardem res i tornem a l'edicio ensenyant-los
if (!empty($errors)) {
    $_SESSION['errors_notes'] = $errors;
    $_SESSION['notes_escrites'] = $notes;
    header("Location: alumne.php?id=" . $alumneId . "&editar=1");
    exit;
}

// 4. guardem amb una consulta preparada i dins d'una transaccio
//    (o es guarda tot o no es guarda res)
try {
    $pdo->beginTransaction();

    $actualitzar = $pdo->prepare("UPDATE matricules SET nota = :nota
                                  WHERE id = :id AND alumne_id = :alumne");
    foreach ($perGuardar as $matriculaId => $nota) {
        $actualitzar->execute(['nota' => $nota, 'id' => $matriculaId, 'alumne' => $alumneId]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    // alguna modificacio ha fallat: es desfan totes i s'avisa l'usuari
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['errors_notes'] = ["No s'han pogut guardar les notes. No s'ha aplicat cap canvi, torna-ho a provar."];
    $_SESSION['notes_escrites'] = $notes;
    header("Location: alumne.php?id=" . $alumneId . "&editar=1");
    exit;
}

// 5. tot be: tornem al llistat amb un missatge
$_SESSION['missatge'] = "Notes guardades correctament.";
header("Location: alumnes.php");
exit;
