<?php
// pantalla del llistat d'alumnes
require_once "includes/dades_alumnes.php";
require_once "includes/capcalera.php";
?>

<h1 class="h3 mb-3">Llistat d'alumnes</h1>

<?php if ($missatge !== "") { ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($missatge); ?></div>
<?php } ?>

<!-- filtres
     responsive: al mobil el nom i els botons ocupen tota la fila (col-12) i els desplegables mitja (col-6),
     i a partir de 768px (col-md-*) queda tot en una sola fila: 4 + 3 + 3 + 2 = 12 columnes -->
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

<!-- taula (table-responsive: si no hi cap al mobil fa scroll horitzontal nomes la taula) -->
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
                    <td><?php echo htmlspecialchars($alumne['cursos'] ?? "-"); ?></td>
                    <td><?php echo htmlspecialchars($alumne['classes'] ?? "-"); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<p class="text-muted">Total: <?php echo count($alumnes); ?> alumne(s)</p>

<?php require_once "includes/peu.php"; ?>
