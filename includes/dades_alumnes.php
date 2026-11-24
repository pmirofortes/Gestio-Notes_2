<?php
// dades del llistat d'alumnes amb filtres sumatius (nom, curs i classe)

require_once __DIR__ . "/sessio.php";
require_once __DIR__ . "/../config/database.php";

$titol = "Llistat d'alumnes";

// missatge que ve d'una altra pagina (per exemple "notes guardades")
$missatge = "";
if (isset($_SESSION['missatge'])) {
    $missatge = $_SESSION['missatge'];
    unset($_SESSION['missatge']);
}

// 1. agafem els filtres (si no n'hi ha queden buits)
$filtreNom = isset($_GET['nom']) ? trim($_GET['nom']) : "";
$filtreCurs = isset($_GET['curs']) ? $_GET['curs'] : "";
$filtreClasse = isset($_GET['classe']) ? $_GET['classe'] : "";

// 2. fem la consulta: un alumne pot estar matriculat a assignatures de mes d'una classe,
//    per aixo agrupem per alumne i ajuntem els noms dels cursos i de les classes
$sql = "SELECT a.id, a.nom, a.cognoms, a.email,
               GROUP_CONCAT(DISTINCT c.nom ORDER BY c.nom SEPARATOR ', ') AS classes,
               GROUP_CONCAT(DISTINCT cu.nom ORDER BY cu.nom SEPARATOR ', ') AS cursos
        FROM alumnes a
        LEFT JOIN matricules m ON m.alumne_id = a.id
        LEFT JOIN classe_assignatura ca ON m.classe_assignatura_id = ca.id
        LEFT JOIN classes c ON ca.classe_id = c.id
        LEFT JOIN cursos cu ON c.curs_id = cu.id
        WHERE 1 = 1";
$parametres = [];

// els filtres son sumatius: cada filtre omplert afegeix un AND a la consulta
// el curs i la classe es miren amb un IN perque no es perdin les altres classes de l'alumne
if ($filtreNom !== "") {
    $sql .= " AND (a.nom LIKE :nom OR a.cognoms LIKE :cognoms)";
    $parametres['nom'] = "%" . $filtreNom . "%";
    $parametres['cognoms'] = "%" . $filtreNom . "%";
}
if ($filtreCurs !== "") {
    $sql .= " AND a.id IN (SELECT m2.alumne_id
                           FROM matricules m2
                           INNER JOIN classe_assignatura ca2 ON m2.classe_assignatura_id = ca2.id
                           INNER JOIN classes c2 ON ca2.classe_id = c2.id
                           WHERE c2.curs_id = :curs)";
    $parametres['curs'] = $filtreCurs;
}
if ($filtreClasse !== "") {
    $sql .= " AND a.id IN (SELECT m3.alumne_id
                           FROM matricules m3
                           INNER JOIN classe_assignatura ca3 ON m3.classe_assignatura_id = ca3.id
                           WHERE ca3.classe_id = :classe)";
    $parametres['classe'] = $filtreClasse;
}

$sql .= " GROUP BY a.id, a.nom, a.cognoms, a.email
          ORDER BY a.cognoms, a.nom";

// 3. executem la consulta preparada (aixi no hi ha injeccio sql)
$consulta = $pdo->prepare($sql);
$consulta->execute($parametres);
$alumnes = $consulta->fetchAll();

// 4. dades per omplir els desplegables
$cursos = $pdo->query("SELECT id, nom FROM cursos ORDER BY nom")->fetchAll();
$classes = $pdo->query("SELECT id, nom FROM classes ORDER BY nom")->fetchAll();
