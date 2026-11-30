<?php
// crea o modifica un alumne i les seves matricules

require_once "includes/admin.php";
require_once "includes/validacions.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: alumnes.php");
    exit;
}

// 1. agafem les dades del formulari (id 0 vol dir alumne nou)
$id = (int) text($_POST, 'id');
$dades = [
    'nom' => text($_POST, 'nom'),
    'cognoms' => text($_POST, 'cognoms'),
    'email' => text($_POST, 'email'),
    'data_naixement' => text($_POST, 'data_naixement'),
];
$assignatures = isset($_POST['assignatures']) && is_array($_POST['assignatures']) ? $_POST['assignatures'] : [];
$assignatures = array_unique(array_map("intval", array_filter($assignatures, "is_numeric")));

// 2. si es modifica, l'alumne ha d'existir
if ($id !== 0) {
    $consulta = $pdo->prepare("SELECT id FROM alumnes WHERE id = :id");
    $consulta->execute(['id' => $id]);
    if (!$consulta->fetch()) {
        header("Location: alumnes.php");
        exit;
    }
}

// 3. validem les dades
$errors = validarAlumne($dades);

if (!isset($errors['email'])) {
    $consulta = $pdo->prepare("SELECT id FROM alumnes WHERE email = :email AND id <> :id");
    $consulta->execute(['email' => $dades['email'], 'id' => $id]);
    if ($consulta->fetch()) {
        $errors['email'] = "Ja hi ha un alumne amb aquest correu.";
    }
}

// 4. validem les assignatures: han d'existir i no es poden repetir el mateix any en dues classes
$sql = "SELECT ca.id, ca.assignatura_id, asg.nom, c.any_academic
        FROM classe_assignatura ca
        INNER JOIN assignatures asg ON ca.assignatura_id = asg.id
        INNER JOIN classes c ON ca.classe_id = c.id";
$oferta = [];
foreach ($pdo->query($sql)->fetchAll() as $fila) {
    $oferta[$fila['id']] = $fila;
}

$vistes = [];
foreach ($assignatures as $assignaturaId) {
    if (!isset($oferta[$assignaturaId])) {
        $errors['assignatures'] = "Hi ha una assignatura que no existeix.";
        continue;
    }
    $fila = $oferta[$assignaturaId];
    $clau = $fila['assignatura_id'] . "-" . $fila['any_academic'];
    if (isset($vistes[$clau])) {
        $errors['assignatures'] = $fila['nom'] . ": no es pot cursar a dues classes el mateix any.";
    }
    $vistes[$clau] = true;
}

// 5. guardem l'alumne i les matricules dins d'una transaccio (o tot o res)
if (empty($errors)) {
    try {
        $pdo->beginTransaction();

        if ($id === 0) {
            $consulta = $pdo->prepare("INSERT INTO alumnes (nom, cognoms, email, data_naixement)
                                       VALUES (:nom, :cognoms, :email, :data_naixement)");
            $consulta->execute($dades);
            $alumneId = (int) $pdo->lastInsertId();
        } else {
            $consulta = $pdo->prepare("UPDATE alumnes
                                       SET nom = :nom, cognoms = :cognoms, email = :email, data_naixement = :data_naixement
                                       WHERE id = :id");
            $consulta->execute($dades + ['id' => $id]);
            $alumneId = $id;
        }

        // assignatures on ja estava matriculat
        $consulta = $pdo->prepare("SELECT classe_assignatura_id FROM matricules WHERE alumne_id = :alumne");
        $consulta->execute(['alumne' => $alumneId]);
        $actuals = $consulta->fetchAll(PDO::FETCH_COLUMN);

        // les que no hi eren s'afegeixen i les que s'han desmarcat s'esborren (amb la seva nota)
        // les altres no es toquen, aixi no es perd la nota
        $inserir = $pdo->prepare("INSERT INTO matricules (alumne_id, classe_assignatura_id) VALUES (:alumne, :assignatura)");
        foreach (array_diff($assignatures, $actuals) as $assignaturaId) {
            $inserir->execute(['alumne' => $alumneId, 'assignatura' => $assignaturaId]);
        }

        $esborrar = $pdo->prepare("DELETE FROM matricules WHERE alumne_id = :alumne AND classe_assignatura_id = :assignatura");
        foreach (array_diff($actuals, $assignatures) as $assignaturaId) {
            $esborrar->execute(['alumne' => $alumneId, 'assignatura' => $assignaturaId]);
        }

        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errors['general'] = "No s'ha pogut guardar l'alumne. No s'ha aplicat cap canvi, torna-ho a provar.";
    }
}

// 6. si hi ha errors tornem al formulari amb el que s'havia escrit
if (!empty($errors)) {
    $_SESSION['formulari_alumne'] = [
        'id' => $id,
        'errors' => $errors,
        'dades' => $dades,
        'assignatures' => $assignatures,
    ];
    header("Location: formulari_alumne.php" . ($id !== 0 ? "?id=" . $id : ""));
    exit;
}

$_SESSION['missatge'] = $id === 0 ? "Alumne creat correctament." : "Alumne modificat correctament.";
header("Location: alumnes.php");
exit;
