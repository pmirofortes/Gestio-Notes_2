<?php
// llistat d'alumnes amb filtres (nom, curs i classe)

require_once "includes/sessio.php";
require_once "config/database.php";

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

// 2. fem la consulta, cada filtre que s'ha omplert afegeix un and
$sql = "SELECT a.id, a.nom, a.cognoms, a.email,
               c.nom AS classe, cu.nom AS curs
        FROM alumnes a
        INNER JOIN classes c ON a.classe_id = c.id
        INNER JOIN cursos cu ON c.curs_id = cu.id
        WHERE 1 = 1";
$parametres = [];

if ($filtreNom !== "") {
    $sql .= " AND (a.nom LIKE :nom OR a.cognoms LIKE :cognoms)";
    $parametres['nom'] = "%" . $filtreNom . "%";
    $parametres['cognoms'] = "%" . $filtreNom . "%";
}
if ($filtreCurs !== "") {
    $sql .= " AND cu.id = :curs";
    $parametres['curs'] = $filtreCurs;
}
if ($filtreClasse !== "") {
    $sql .= " AND c.id = :classe";
    $parametres['classe'] = $filtreClasse;
}

$sql .= " ORDER BY a.cognoms, a.nom";

// 3. executem la consulta preparada (aixi no hi ha injeccio sql)
$consulta = $pdo->prepare($sql);
$consulta->execute($parametres);
$alumnes = $consulta->fetchAll();

// 4. dades per omplir els desplegables
$cursos = $pdo->query("SELECT id, nom FROM cursos ORDER BY nom")->fetchAll();
$classes = $pdo->query("SELECT id, nom FROM classes ORDER BY nom")->fetchAll();

require_once "includes/capcalera.php";
?>

<h1 class="h3 mb-3">Llistat d'alumnes</h1>

<?php if ($missatge !== "") { ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($missatge); ?></div>
<?php } ?>

<!-- filtres -->
<form method="GET" action="alumnes.php" class="row g-2 mb-4">
    <div class="col-12 col-md-4">
        <input type="text" name="nom" class="form-control"
               placeholder="Cerca per nom o cognoms"
               value="<?php echo htmlspecialchars($filtreNom); ?>">
    </div>

    <div class="col-6 col-md-3">
        <select name="curs" class="form-select">
            <option value="">Tots els cursos</option>
            <?php foreach ($cursos as $curs) { ?>
                <option value="<?php echo $curs['id']; ?>"
                    <?php echo ($filtreCurs == $curs['id']) ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($curs['nom']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-6 col-md-3">
        <select name="classe" class="form-select">
            <option value="">Totes les classes</option>
            <?php foreach ($classes as $classe) { ?>
                <option value="<?php echo $classe['id']; ?>"
                    <?php echo ($filtreClasse == $classe['id']) ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($classe['nom']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
        <a href="alumnes.php" class="btn btn-outline-secondary flex-fill">Netejar</a>
    </div>
</form>

<!-- taula -->
<div class="table-responsive">
    <table class="table table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>Cognoms</th>
                <th>Nom</th>
                <th>Correu</th>
                <th>Curs</th>
                <th>Classe</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($alumnes) === 0) { ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No s'ha trobat cap alumne.</td>
                </tr>
            <?php } ?>

            <?php foreach ($alumnes as $alumne) { ?>
                <tr class="fila-clicable"
                    onclick="window.location='alumne.php?id=<?php echo $alumne['id']; ?>'">
                    <td><?php echo htmlspecialchars($alumne['cognoms']); ?></td>
                    <td><?php echo htmlspecialchars($alumne['nom']); ?></td>
                    <td><?php echo htmlspecialchars($alumne['email']); ?></td>
                    <td><?php echo htmlspecialchars($alumne['curs']); ?></td>
                    <td><?php echo htmlspecialchars($alumne['classe']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<p class="text-muted">Total: <?php echo count($alumnes); ?> alumne(s)</p>

<?php require_once "includes/peu.php"; ?>
