<?php
// pantalla del llistat d'alumnes
require_once "includes/dades_alumnes.php";
require_once "includes/capcalera.php";
?>

<div class="titol-pagina">
    <h1>Alumnes</h1>
    <?php if ($esAdmin) { ?>
        <a href="formulari_alumne.php" class="btn btn-primary">Nou alumne</a>
    <?php } ?>
</div>

<!-- filtres
     responsive: al mobil el nom i els botons ocupen tota la fila (col-12) i els desplegables mitja (col-6),
     i a partir de 768px (col-md-*) queda tot en una sola fila: 4 + 3 + 3 + 2 = 12 columnes -->
<form method="GET" action="alumnes.php" id="formFiltres" class="row g-2 mb-4 align-items-end">
    <div class="col-12 col-md-4">
        <label for="filtreNom" class="form-label">Nom o cognoms</label>
        <input type="search" id="filtreNom" name="nom" class="form-control"
               value="<?php echo htmlspecialchars($filtreNom); ?>">
    </div>

    <div class="col-6 col-md-3">
        <label for="filtreCurs" class="form-label">Curs</label>
        <select id="filtreCurs" name="curs" class="form-select">
            <option value="">Tots</option>
            <?php foreach ($cursos as $curs) { ?>
                <option value="<?php echo $curs['id']; ?>"
                    <?php echo ($filtreCurs == $curs['id']) ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($curs['nom']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-6 col-md-3">
        <label for="filtreClasse" class="form-label">Classe</label>
        <select id="filtreClasse" name="classe" class="form-select">
            <option value="">Totes</option>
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

<!-- taula
     responsive: table-responsive fa scroll horitzontal nomes a la taula si no hi cap,
     i d-none d-md-table-cell amaga el correu i el curs al mobil (surten a la fitxa) -->
<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Alumne</th>
                <th class="d-none d-md-table-cell">Correu</th>
                <th class="d-none d-md-table-cell">Curs</th>
                <th>Classe</th>
                <?php if ($esAdmin) { ?>
                    <th class="text-end">Accions</th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php if (count($alumnes) === 0) { ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No s'ha trobat cap alumne.</td>
                </tr>
            <?php } ?>

            <?php foreach ($alumnes as $alumne) { ?>
                <tr>
                    <td>
                        <a href="alumne.php?id=<?php echo $alumne['id']; ?>" class="enllac-fila">
                            <?php echo htmlspecialchars($alumne['cognoms'] . ", " . $alumne['nom']); ?>
                        </a>
                    </td>
                    <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($alumne['email']); ?></td>
                    <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($alumne['cursos'] ?? "-"); ?></td>
                    <td><?php echo htmlspecialchars($alumne['classes'] ?? "-"); ?></td>
                    <?php if ($esAdmin) { ?>
                        <td>
                            <div class="accions">
                                <a href="formulari_alumne.php?id=<?php echo $alumne['id']; ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                                <form method="POST" action="eliminar_alumne.php"
                                      data-confirmar="Vols eliminar <?php echo htmlspecialchars($alumne['nom'] . " " . $alumne['cognoms']); ?>? També s'esborraran les seves matrícules i notes."
                                      data-boto="Eliminar alumne">
                                    <input type="hidden" name="id" value="<?php echo $alumne['id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- paginacio -->
<div class="peu-llistat">
    <p class="mb-0 text-muted">
        <?php if ($total > 0) { ?>
            <?php echo ($inici + 1) . "–" . ($inici + count($alumnes)) . " de " . $total; ?> alumnes
        <?php } ?>
    </p>

    <?php if ($totalPagines > 1) { ?>
        <nav aria-label="Pàgines del llistat">
            <ul class="pagination mb-0">
                <?php if ($pagina > 1) { ?>
                    <li class="page-item"><a class="page-link" href="<?php echo htmlspecialchars(urlPagina($pagina - 1)); ?>">Anterior</a></li>
                <?php } ?>
                <?php for ($i = max(1, $pagina - 2); $i <= min($totalPagines, $pagina + 2); $i++) { ?>
                    <li class="page-item <?php echo $i === $pagina ? "active" : ""; ?>">
                        <a class="page-link" href="<?php echo htmlspecialchars(urlPagina($i)); ?>"
                           <?php echo $i === $pagina ? 'aria-current="page"' : ""; ?>><?php echo $i; ?></a>
                    </li>
                <?php } ?>
                <?php if ($pagina < $totalPagines) { ?>
                    <li class="page-item"><a class="page-link" href="<?php echo htmlspecialchars(urlPagina($pagina + 1)); ?>">Següent</a></li>
                <?php } ?>
            </ul>
        </nav>
    <?php } ?>

    <?php if ($esAdmin) { ?>
        <!-- form="formFiltres" l'envia amb els filtres, per aixo no es perden -->
        <div class="d-flex align-items-center gap-2">
            <label for="perPagina" class="text-nowrap">Alumnes per pàgina</label>
            <select id="perPagina" name="per_pagina" form="formFiltres" class="form-select form-select-sm"
                    onchange="this.form.submit()">
                <?php foreach ($opcionsPerPagina as $opcio) { ?>
                    <option value="<?php echo $opcio; ?>" <?php echo $opcio === $perPagina ? "selected" : ""; ?>><?php echo $opcio; ?></option>
                <?php } ?>
            </select>
        </div>
    <?php } ?>
</div>

<?php require_once "includes/peu.php"; ?>
