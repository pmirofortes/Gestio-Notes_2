<?php
// fitxa de l'alumne: les seves dades i el formulari de notes

require_once "includes/sessio.php";
require_once "config/database.php";

$titol = "Fitxa de l'alumne";

// 1. agafem l'id de la url i mirem que sigui un numero
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: alumnes.php");
    exit;
}
$alumneId = (int) $_GET['id'];

// 2. dades de l'alumne
$sql = "SELECT a.id, a.nom, a.cognoms, a.email, a.data_naixement,
               c.nom AS classe, c.any_academic, cu.id AS curs_id, cu.nom AS curs,
               e.nom AS etapa
        FROM alumnes a
        INNER JOIN classes c ON a.classe_id = c.id
        INNER JOIN cursos cu ON c.curs_id = cu.id
        INNER JOIN etapes e ON cu.etapa_id = e.id
        WHERE a.id = :id";
$consulta = $pdo->prepare($sql);
$consulta->execute(['id' => $alumneId]);
$alumne = $consulta->fetch();

// si l'alumne no existeix tornem al llistat
if (!$alumne) {
    header("Location: alumnes.php");
    exit;
}

// 3. assignatures del curs amb la seva nota (si en te)
//    amb el left join surten totes, tinguin nota o no
$sql = "SELECT asg.id, asg.nom, n.nota
        FROM assignatures asg
        LEFT JOIN notes n ON n.assignatura_id = asg.id AND n.alumne_id = :alumne
        WHERE asg.curs_id = :curs
        ORDER BY asg.nom";
$consulta = $pdo->prepare($sql);
$consulta->execute(['alumne' => $alumneId, 'curs' => $alumne['curs_id']]);
$assignatures = $consulta->fetchAll();

// 4. errors que ens pot enviar guardar_notes.php
$errors = [];
if (isset($_SESSION['errors_notes'])) {
    $errors = $_SESSION['errors_notes'];
    unset($_SESSION['errors_notes']);
}

require_once "includes/capcalera.php";
?>

<a href="alumnes.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Tornar al llistat</a>

<h1 class="h3 mb-3">
    <?php echo htmlspecialchars($alumne['nom'] . " " . $alumne['cognoms']); ?>
</h1>

<!-- dades de l'alumne -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-6">
                <p class="mb-1"><strong>Correu:</strong> <?php echo htmlspecialchars($alumne['email']); ?></p>
                <p class="mb-1"><strong>Data de naixement:</strong> <?php echo date("d/m/Y", strtotime($alumne['data_naixement'])); ?></p>
            </div>
            <div class="col-12 col-md-6">
                <p class="mb-1"><strong>Etapa:</strong> <?php echo htmlspecialchars($alumne['etapa']); ?></p>
                <p class="mb-1"><strong>Curs:</strong> <?php echo htmlspecialchars($alumne['curs']); ?></p>
                <p class="mb-1"><strong>Classe:</strong> <?php echo htmlspecialchars($alumne['classe']); ?> (<?php echo htmlspecialchars($alumne['any_academic']); ?>)</p>
            </div>
        </div>
    </div>
</div>

<!-- notes -->
<h2 class="h4">Notes</h2>
<p class="text-muted">Introdueix una nota entre 0 i 10. Si deixes el camp buit, la nota s'esborra.</p>

<?php if (!empty($errors)) { ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error) { ?>
            <div><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>
    </div>
<?php } ?>

<form method="POST" action="guardar_notes.php">
    <input type="hidden" name="alumne_id" value="<?php echo $alumne['id']; ?>">

    <div class="table-responsive">
        <table class="table bg-white align-middle">
            <thead class="table-light">
                <tr>
                    <th>Assignatura</th>
                    <th>Nota</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assignatures as $assignatura) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($assignatura['nom']); ?></td>
                        <td>
                            <input type="text" class="form-control camp-nota"
                                   name="notes[<?php echo $assignatura['id']; ?>]"
                                   value="<?php echo ($assignatura['nota'] !== null) ? rtrim(rtrim($assignatura['nota'], "0"), ".") : ""; ?>"
                                   placeholder="-">
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <button type="submit" class="btn btn-primary">Guardar notes</button>
    <a href="alumnes.php" class="btn btn-outline-secondary">Cancel·lar</a>
</form>

<?php require_once "includes/peu.php"; ?>
