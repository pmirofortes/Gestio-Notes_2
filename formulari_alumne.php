<?php
// pantalla per crear o modificar un alumne i triar les seves assignatures
require_once "includes/dades_formulari_alumne.php";
require_once "includes/capcalera.php";
?>

<a href="alumnes.php" class="enllac-tornar">&larr; Tornar al llistat</a>

<div class="titol-pagina">
    <h1><?php echo $titol; ?></h1>
</div>

<?php if (isset($errors['general'])) { ?>
    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($errors['general']); ?></div>
<?php } ?>

<!-- la validacio del navegador es a js/formularis.js i la del servidor a guardar_alumne.php -->
<form method="POST" action="guardar_alumne.php" class="formulari-validat" novalidate>
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <h2>Dades personals</h2>
    <!-- responsive: un camp per fila al mobil i dos a partir de 768px -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="50"
                   class="form-control <?php echo isset($errors['nom']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($alumne['nom']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['nom'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="cognoms" class="form-label">Cognoms</label>
            <input type="text" id="cognoms" name="cognoms" maxlength="100"
                   class="form-control <?php echo isset($errors['cognoms']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($alumne['cognoms']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['cognoms'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="email" class="form-label">Correu electrònic</label>
            <input type="email" id="email" name="email" maxlength="100"
                   class="form-control <?php echo isset($errors['email']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($alumne['email']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="data_naixement" class="form-label">Data de naixement</label>
            <input type="date" id="data_naixement" name="data_naixement"
                   class="form-control <?php echo isset($errors['data_naixement']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($alumne['data_naixement']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['data_naixement'] ?? ""); ?></div>
        </div>
    </div>

    <h2>Matèries</h2>
    <p class="text-muted">Marca les matèries que cursa. Pot fer matèries de més d'una classe. Si en desmarques una, s'esborra la seva nota.</p>

    <?php if (isset($errors['assignatures'])) { ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($errors['assignatures']); ?></div>
    <?php } ?>

    <!-- responsive: una classe per fila al mobil i dues a partir de 768px -->
    <div class="row g-4 mb-5">
        <?php foreach ($oferta as $classe => $assignatures) { ?>
            <div class="col-12 col-md-6">
                <fieldset class="grup-classe">
                    <legend><?php echo htmlspecialchars($classe); ?></legend>
                    <?php foreach ($assignatures as $assignatura) { ?>
                        <?php $nota = $notes[$assignatura['id']] ?? null; ?>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="assignatures[]"
                                   id="assignatura<?php echo $assignatura['id']; ?>"
                                   value="<?php echo $assignatura['id']; ?>"
                                   <?php echo $nota !== null ? "data-amb-nota" : ""; ?>
                                   <?php echo in_array($assignatura['id'], $seleccionades) ? "checked" : ""; ?>>
                            <label class="form-check-label" for="assignatura<?php echo $assignatura['id']; ?>">
                                <?php echo htmlspecialchars($assignatura['assignatura']); ?>
                                <?php if ($nota !== null) { ?>
                                    <span class="text-muted">(nota <?php echo number_format($nota, 2, ",", ""); ?>)</span>
                                <?php } ?>
                            </label>
                        </div>
                    <?php } ?>
                </fieldset>
            </div>
        <?php } ?>
    </div>

    <button type="submit" class="btn btn-primary">Guardar alumne</button>
    <a href="alumnes.php" class="btn btn-outline-secondary">Cancel·lar</a>
</form>

<?php require_once "includes/peu.php"; ?>
