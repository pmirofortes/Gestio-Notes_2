<?php
// guarda les notes que venen del formulari de alumne.php
// per cada assignatura: si el camp es buit s'esborra la nota,
// si te valor s'afegeix (o es modifica si ja n'hi havia)

require_once "includes/sessio.php";
require_once "config/database.php";

// 1. nomes acceptem el formulari enviat per post
if ($_SERVER['REQUEST_METHOD'] !== "POST" || !isset($_POST['alumne_id']) || !is_numeric($_POST['alumne_id'])) {
    header("Location: alumnes.php");
    exit;
}
$alumneId = (int) $_POST['alumne_id'];
$notes = isset($_POST['notes']) && is_array($_POST['notes']) ? $_POST['notes'] : [];

// 2. mirem que l'alumne existeix i agafem el seu curs
$consulta = $pdo->prepare("SELECT a.id, c.curs_id
                           FROM alumnes a
                           INNER JOIN classes c ON a.classe_id = c.id
                           WHERE a.id = :id");
$consulta->execute(['id' => $alumneId]);
$alumne = $consulta->fetch();

if (!$alumne) {
    header("Location: alumnes.php");
    exit;
}

// 3. assignatures que fa l'alumne (les del seu curs)
//    aixi ningu pot posar una nota d'una assignatura que no li toca canviant el formulari
$consulta = $pdo->prepare("SELECT id, nom FROM assignatures WHERE curs_id = :curs");
$consulta->execute(['curs' => $alumne['curs_id']]);
$assignatures = [];
foreach ($consulta->fetchAll() as $fila) {
    $assignatures[$fila['id']] = $fila['nom'];
}

// 4. validem totes les notes abans de guardar res
$errors = [];
$perGuardar = [];   // assignatura_id => nota
$perEsborrar = [];  // assignatura_id

foreach ($notes as $assignaturaId => $valor) {
    $assignaturaId = (int) $assignaturaId;

    if (!isset($assignatures[$assignaturaId])) {
        $errors[] = "Hi ha una assignatura que no és del curs de l'alumne.";
        continue;
    }

    $valor = trim(str_replace(",", ".", $valor));   // acceptem 7,5 i 7.5

    if ($valor === "") {
        $perEsborrar[] = $assignaturaId;
    } elseif (!preg_match('/^\d{1,2}(\.\d{1,2})?$/', $valor) || (float) $valor > 10) {
        $errors[] = $assignatures[$assignaturaId] . ": la nota ha de ser un número entre 0 i 10 (màxim 2 decimals).";
    } else {
        $perGuardar[$assignaturaId] = $valor;
    }
}

// si hi ha errors no guardem res i tornem a la fitxa ensenyant-los
if (!empty($errors)) {
    $_SESSION['errors_notes'] = $errors;
    header("Location: alumne.php?id=" . $alumneId);
    exit;
}

// 5. guardem amb consultes preparades i dins d'una transaccio
//    (o es guarda tot o no es guarda res)
try {
    $pdo->beginTransaction();

    // si ja hi ha nota la modifica gracies al unique (alumne_id, assignatura_id)
    $inserir = $pdo->prepare("INSERT INTO notes (alumne_id, assignatura_id, nota)
                              VALUES (:alumne, :assignatura, :nota)
                              ON DUPLICATE KEY UPDATE nota = VALUES(nota)");
    foreach ($perGuardar as $assignaturaId => $nota) {
        $inserir->execute(['alumne' => $alumneId, 'assignatura' => $assignaturaId, 'nota' => $nota]);
    }

    $esborrar = $pdo->prepare("DELETE FROM notes WHERE alumne_id = :alumne AND assignatura_id = :assignatura");
    foreach ($perEsborrar as $assignaturaId) {
        $esborrar->execute(['alumne' => $alumneId, 'assignatura' => $assignaturaId]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['errors_notes'] = ["No s'han pogut guardar les notes. Torna-ho a provar."];
    header("Location: alumne.php?id=" . $alumneId);
    exit;
}

// 6. tot be: tornem al llistat amb un missatge
$_SESSION['missatge'] = "Notes guardades correctament.";
header("Location: alumnes.php");
exit;
