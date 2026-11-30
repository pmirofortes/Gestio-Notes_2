<?php
// dades del llistat d'alumnes amb filtres sumatius (nom, curs i classe) i paginacio

require_once __DIR__ . "/sessio.php";
require_once __DIR__ . "/validacions.php";

$titol = "Alumnes";

// 1. agafem els filtres (si no n'hi ha queden buits)
$filtreNom = text($_GET, 'nom');
$filtreCurs = text($_GET, 'curs');
$filtreClasse = text($_GET, 'classe');

// 2. els filtres son sumatius: cada filtre omplert afegeix un AND al WHERE
//    el curs i la classe es miren amb un IN perque no es perdin les altres classes de l'alumne
$where = "WHERE 1 = 1";
$parametres = [];

if ($filtreNom !== "") {
    $where .= " AND (a.nom LIKE :nom OR a.cognoms LIKE :cognoms)";
    $parametres['nom'] = "%" . $filtreNom . "%";
    $parametres['cognoms'] = "%" . $filtreNom . "%";
}
if ($filtreCurs !== "") {
    $where .= " AND a.id IN (SELECT m2.alumne_id
                           FROM matricules m2
                           INNER JOIN classe_assignatura ca2 ON m2.classe_assignatura_id = ca2.id
                           INNER JOIN classes c2 ON ca2.classe_id = c2.id
                           WHERE c2.curs_id = :curs)";
    $parametres['curs'] = $filtreCurs;
}
if ($filtreClasse !== "") {
    $where .= " AND a.id IN (SELECT m3.alumne_id
                           FROM matricules m3
                           INNER JOIN classe_assignatura ca3 ON m3.classe_assignatura_id = ca3.id
                           WHERE ca3.classe_id = :classe)";
    $parametres['classe'] = $filtreClasse;
}

// 3. quants alumnes es veuen per pagina: nomes ho pot triar l'administrador
//    es guarda a la sessio perque no es perdi en anar a una altra pantalla
$opcionsPerPagina = [5, 10, 25, 50];
$perPagina = 10;

if ($esAdmin) {
    $triat = (int) text($_GET, 'per_pagina');
    if (in_array($triat, $opcionsPerPagina, true)) {
        $_SESSION['per_pagina'] = $triat;
    }
    $perPagina = $_SESSION['per_pagina'] ?? $perPagina;
}

// 4. comptem els alumnes que compleixen els filtres per saber quantes pagines hi ha
$consulta = $pdo->prepare("SELECT COUNT(*) FROM alumnes a $where");
$consulta->execute($parametres);
$total = (int) $consulta->fetchColumn();

$totalPagines = max(1, (int) ceil($total / $perPagina));
$pagina = min(max(1, (int) text($_GET, 'pagina')), $totalPagines);
$inici = ($pagina - 1) * $perPagina;

// 5. alumnes de la pagina: un alumne pot estar matriculat a assignatures de mes d'una classe,
//    per aixo agrupem per alumne i ajuntem els noms dels cursos i de les classes
//    $perPagina i $inici son enters calculats aqui, no hi ha injeccio sql
$sql = "SELECT a.id, a.nom, a.cognoms, a.email,
               GROUP_CONCAT(DISTINCT c.nom ORDER BY c.nom SEPARATOR ', ') AS classes,
               GROUP_CONCAT(DISTINCT cu.nom ORDER BY cu.nom SEPARATOR ', ') AS cursos
        FROM alumnes a
        LEFT JOIN matricules m ON m.alumne_id = a.id
        LEFT JOIN classe_assignatura ca ON m.classe_assignatura_id = ca.id
        LEFT JOIN classes c ON ca.classe_id = c.id
        LEFT JOIN cursos cu ON c.curs_id = cu.id
        $where
        GROUP BY a.id, a.nom, a.cognoms, a.email
        ORDER BY a.cognoms, a.nom, a.id
        LIMIT $perPagina OFFSET $inici";
$consulta = $pdo->prepare($sql);
$consulta->execute($parametres);
$alumnes = $consulta->fetchAll();

// 6. dades per omplir els desplegables
$cursos = $pdo->query("SELECT id, nom FROM cursos ORDER BY nom")->fetchAll();
$classes = $pdo->query("SELECT id, nom FROM classes ORDER BY nom")->fetchAll();

// 7. enllac a una altra pagina sense perdre els filtres
function urlPagina($numero)
{
    global $filtreNom, $filtreCurs, $filtreClasse;

    return "alumnes.php?" . http_build_query([
        'nom' => $filtreNom,
        'curs' => $filtreCurs,
        'classe' => $filtreClasse,
        'pagina' => $numero,
    ]);
}
