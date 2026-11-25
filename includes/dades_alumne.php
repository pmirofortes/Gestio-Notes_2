<?php
// dades de la fitxa de l'alumne i de les seves matricules

require_once __DIR__ . "/sessio.php";

$titol = "Fitxa de l'alumne";

// 1. agafem l'id de la url i mirem que sigui un numero
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: alumnes.php");
    exit;
}
$alumneId = (int) $_GET['id'];

// 2. dades personals de l'alumne
$consulta = $pdo->prepare("SELECT id, nom, cognoms, email, data_naixement
                           FROM alumnes
                           WHERE id = :id");
$consulta->execute(['id' => $alumneId]);
$alumne = $consulta->fetch();

// si l'alumne no existeix tornem al llistat
if (!$alumne) {
    header("Location: alumnes.php");
    exit;
}

// 3. assignatures on esta matriculat, amb la nota (pot ser null) i la classe on les fa
$sql = "SELECT m.id, m.nota, asg.nom AS assignatura,
               c.id AS classe_id, c.nom AS classe, c.any_academic,
               cu.nom AS curs, e.nom AS etapa
        FROM matricules m
        INNER JOIN classe_assignatura ca ON m.classe_assignatura_id = ca.id
        INNER JOIN assignatures asg ON ca.assignatura_id = asg.id
        INNER JOIN classes c ON ca.classe_id = c.id
        INNER JOIN cursos cu ON c.curs_id = cu.id
        INNER JOIN etapes e ON cu.etapa_id = e.id
        WHERE m.alumne_id = :alumne
        ORDER BY c.any_academic DESC, c.nom, asg.nom";
$consulta = $pdo->prepare($sql);
$consulta->execute(['alumne' => $alumneId]);
$matricules = $consulta->fetchAll();

// 4. classes de l'alumne sense repetir i notes preparades per mostrar (7.50 -> 7,5)
$classes = [];
foreach ($matricules as $i => $matricula) {
    $classes[$matricula['classe_id']] = $matricula;
    $matricules[$i]['suspesa'] = $matricula['nota'] !== null && $matricula['nota'] < 5;
    $matricules[$i]['nota'] = ($matricula['nota'] !== null) ? str_replace(".", ",", rtrim(rtrim($matricula['nota'], "0"), ".")) : "";
}

// 5. mode edicio: nomes si s'ha premut el boto "Editar notes"
$editar = isset($_GET['editar']);

// 6. errors que ens pot enviar guardar_notes.php
//    tambe envia el que s'havia escrit, perque l'usuari no ho hagi de tornar a posar
$errors = $_SESSION['errors_notes'] ?? [];
$notesEscrites = $_SESSION['notes_escrites'] ?? [];
unset($_SESSION['errors_notes'], $_SESSION['notes_escrites']);

if ($editar) {
    foreach ($matricules as $i => $matricula) {
        $matricules[$i]['nota'] = $notesEscrites[$matricula['id']] ?? $matricula['nota'];
    }
}
