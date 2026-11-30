<?php
// pantalla de la fitxa de l'alumne: les seves dades i les notes
require_once "includes/dades_alumne.php";
require_once "includes/capcalera.php";
?>

<a href="alumnes.php" class="enllac-tornar">&larr; Tornar al llistat</a>

<div class="titol-pagina">
    <h1><?php echo htmlspecialchars($alumne['nom'] . " " . $alumne['cognoms']); ?></h1>
    <?php if ($esAdmin) { ?>
        <div class="accions">
            <a href="formulari_alumne.php?id=<?php echo $alumne['id']; ?>" class="btn btn-outline-secondary">Editar dades i matèries</a>
            <form method="POST" action="eliminar_alumne.php"
                  data-confirmar="Vols eliminar <?php echo htmlspecialchars($alumne['nom'] . " " . $alumne['cognoms']); ?>? També s'esborraran les seves matrícules i notes."
                  data-boto="Eliminar alumne">
                <input type="hidden" name="id" value="<?php echo $alumne['id']; ?>">
                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
            </form>
        </div>
    <?php } ?>
</div>

<!-- dades de l'alumne
     responsive: una columna al mobil (col-12) i dues a partir de 768px (col-md-6) -->
<div class="dades-alumne">
    <div class="row">
        <div class="col-12 col-md-6">
            <p class="mb-1"><strong>Correu:</strong> <?php echo htmlspecialchars($alumne['email']); ?></p>
            <p class="mb-1"><strong>Data de naixement:</strong> <?php echo date("d/m/Y", strtotime($alumne['data_naixement'])); ?></p>
        </div>
        <div class="col-12 col-md-6">
            <p class="mb-1"><strong>Classes:</strong></p>
            <?php foreach ($classes as $classe) { ?>
                <p class="mb-1">
                    <?php echo htmlspecialchars($classe['classe']); ?> (<?php echo htmlspecialchars($classe['any_academic']); ?>)
                    <span class="text-muted"><?php echo htmlspecialchars($classe['curs'] . " · " . $classe['etapa']); ?></span>
                </p>
            <?php } ?>
        </div>
    </div>
</div>

<!-- notes -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Notes</h2>
    <?php if (!$editar && count($matricules) > 0) { ?>
        <a href="alumne.php?id=<?php echo $alumne['id']; ?>&amp;editar=1" class="btn btn-primary btn-sm">Editar notes</a>
    <?php } ?>
</div>

<?php if (!empty($errors)) { ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error) { ?>
            <div><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>
    </div>
<?php } ?>

<?php if (count($matricules) === 0) { ?>
    <p class="text-muted">Aquest alumne no està matriculat a cap assignatura.</p>
<?php } elseif ($editar) { ?>

    <!-- mode edicio: formulari -->
    <p class="text-muted">Introdueix una nota entre 0 i 10. Si deixes el camp buit, la nota s'esborra.</p>

    <form method="POST" action="guardar_notes.php" class="formulari-validat" novalidate>
        <input type="hidden" name="alumne_id" value="<?php echo $alumne['id']; ?>">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Assignatura</th>
                        <th>Classe</th>
                        <th class="text-end">Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matricules as $matricula) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($matricula['assignatura']); ?></td>
                            <td><?php echo htmlspecialchars($matricula['classe']); ?></td>
                            <td>
                                <input type="text" inputmode="decimal" class="form-control camp-nota"
                                       aria-label="Nota de <?php echo htmlspecialchars($matricula['assignatura']); ?>"
                                       name="notes[<?php echo $matricula['id']; ?>]"
                                       value="<?php echo htmlspecialchars($matricula['nota']); ?>"
                                       placeholder="-">
                                <div class="invalid-feedback text-end"></div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-primary">Guardar notes</button>
        <a href="alumne.php?id=<?php echo $alumne['id']; ?>" class="btn btn-outline-secondary">Cancel·lar</a>
    </form>

<?php } else { ?>

    <!-- mode lectura: nomes text -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Assignatura</th>
                    <th>Classe</th>
                    <th class="text-end">Nota</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matricules as $matricula) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($matricula['assignatura']); ?></td>
                        <td><?php echo htmlspecialchars($matricula['classe']); ?></td>
                        <td class="nota <?php echo $matricula['suspesa'] ? "nota-suspesa" : ""; ?>"><?php echo ($matricula['nota'] !== "") ? htmlspecialchars($matricula['nota']) : "-"; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

<?php } ?>

<?php require_once "includes/peu.php"; ?>
