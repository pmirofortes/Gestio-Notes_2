<?php
// dades de l'analisi de resultats

require_once __DIR__ . "/sessio.php";

$titol = "Resultats";

// 1. nota mitjana de cada materia, sumant totes les classes on es fa, de mes alta a mes baixa
//    AVG i COUNT(m.nota) no compten les notes null
$sql = "SELECT asg.id, asg.nom, AVG(m.nota) AS mitjana,
               COUNT(m.nota) AS amb_nota, COUNT(m.id) AS matricules
        FROM assignatures asg
        LEFT JOIN classe_assignatura ca ON ca.assignatura_id = asg.id
        LEFT JOIN matricules m ON m.classe_assignatura_id = ca.id
        GROUP BY asg.id, asg.nom
        ORDER BY mitjana DESC, asg.nom";
$mitjanes = $pdo->query($sql)->fetchAll();

// 2. com que estan ordenades, la primera es la mes alta (si es que hi ha alguna nota)
$millorMateria = null;
if (!empty($mitjanes) && $mitjanes[0]['mitjana'] !== null) {
    $millorMateria = $mitjanes[0];
}

// 3. millor alumne de cada materia: les notes venen ordenades de mes alta a mes baixa,
//    aixi que nomes ens quedem amb la primera de cada materia
//    si hi ha empat queda el primer per ordre de cognoms
$sql = "SELECT asg.id AS assignatura_id, asg.nom AS assignatura,
               a.id AS alumne_id, a.nom, a.cognoms, c.nom AS classe, m.nota
        FROM matricules m
        INNER JOIN alumnes a ON m.alumne_id = a.id
        INNER JOIN classe_assignatura ca ON m.classe_assignatura_id = ca.id
        INNER JOIN classes c ON ca.classe_id = c.id
        INNER JOIN assignatures asg ON ca.assignatura_id = asg.id
        WHERE m.nota IS NOT NULL
        ORDER BY asg.nom, asg.id, m.nota DESC, a.cognoms, a.nom, a.id";
$millors = [];
foreach ($pdo->query($sql)->fetchAll() as $fila) {
    if (!isset($millors[$fila['assignatura_id']])) {
        $millors[$fila['assignatura_id']] = $fila;
    }
}
