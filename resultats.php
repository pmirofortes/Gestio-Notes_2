<?php
// pantalla de l'analisi de resultats
require_once "includes/dades_resultats.php";
require_once "includes/capcalera.php";
?>

<div class="titol-pagina">
    <h1>Resultats</h1>
</div>

<?php if ($millorMateria === null) { ?>
    <p class="text-muted">Encara no hi ha cap nota.</p>
<?php } else { ?>

    <div class="millor-materia">
        <p class="mb-0">Matèria amb la nota mitjana més alta</p>
        <p class="millor-nom"><?php echo htmlspecialchars($millorMateria['nom']); ?></p>
        <p class="millor-nota"><?php echo number_format($millorMateria['mitjana'], 2, ",", ""); ?></p>
    </div>

    <!-- responsive: les dues taules van una sota l'altra fins a 992px i despres de costat (col-lg-6) -->
    <div class="row gy-5 gx-lg-5">
        <section class="col-12 col-lg-6">
            <h2>Nota mitjana per matèria</h2>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Matèria</th>
                            <th class="text-end">Notes</th>
                            <th class="text-end">Mitjana</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mitjanes as $materia) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($materia['nom']); ?>
                                    <?php if ($materia['mitjana'] !== null) { ?>
                                        <!-- la barra va de 0 a 10 -->
                                        <div class="barra" aria-hidden="true">
                                            <div class="barra-valor" style="width: <?php echo round($materia['mitjana'] * 10, 2); ?>%"></div>
                                        </div>
                                    <?php } ?>
                                </td>
                                <td class="text-end text-muted text-nowrap"><?php echo $materia['amb_nota'] . " de " . $materia['matricules']; ?></td>
                                <td class="nota <?php echo $materia['mitjana'] !== null && $materia['mitjana'] < 5 ? "nota-suspesa" : ""; ?>">
                                    <?php echo $materia['mitjana'] !== null ? number_format($materia['mitjana'], 2, ",", "") : "-"; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="col-12 col-lg-6">
            <h2>Millor nota de cada matèria</h2>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Matèria</th>
                            <th>Alumne</th>
                            <th class="text-end">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($millors as $millor) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($millor['assignatura']); ?></td>
                                <td>
                                    <a href="alumne.php?id=<?php echo $millor['alumne_id']; ?>" class="enllac-fila">
                                        <?php echo htmlspecialchars($millor['nom'] . " " . $millor['cognoms']); ?>
                                    </a>
                                    <div class="text-muted small"><?php echo htmlspecialchars($millor['classe']); ?></div>
                                </td>
                                <td class="nota"><?php echo number_format($millor['nota'], 2, ",", ""); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p class="text-muted small">En cas d'empat surt el primer per ordre de cognoms.</p>
        </section>
    </div>

<?php } ?>

<?php require_once "includes/peu.php"; ?>
