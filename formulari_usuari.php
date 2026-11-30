<?php
// pantalla per crear o modificar un usuari
require_once "includes/dades_formulari_usuari.php";
require_once "includes/capcalera.php";
?>

<a href="usuaris.php" class="enllac-tornar">&larr; Tornar al llistat</a>

<div class="titol-pagina">
    <h1><?php echo $titol; ?></h1>
</div>

<?php if (isset($errors['general'])) { ?>
    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($errors['general']); ?></div>
<?php } ?>

<!-- la validacio del navegador es a js/formularis.js i la del servidor a guardar_usuari.php -->
<form method="POST" action="guardar_usuari.php" class="formulari-validat" novalidate>
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <!-- responsive: un camp per fila al mobil i dos a partir de 768px -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="50"
                   class="form-control <?php echo isset($errors['nom']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($usuari['nom']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['nom'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="cognoms" class="form-label">Cognoms</label>
            <input type="text" id="cognoms" name="cognoms" maxlength="100"
                   class="form-control <?php echo isset($errors['cognoms']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($usuari['cognoms']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['cognoms'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="email" class="form-label">Correu electrònic</label>
            <input type="email" id="email" name="email" maxlength="100"
                   class="form-control <?php echo isset($errors['email']) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($usuari['email']); ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email'] ?? ""); ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label for="rol_id" class="form-label">Rol</label>
            <select id="rol_id" name="rol_id" <?php echo $esJo ? "disabled" : ""; ?>
                    class="form-select <?php echo isset($errors['rol_id']) ? "is-invalid" : ""; ?>">
                <option value="">Tria un rol</option>
                <?php foreach ($rols as $rol) { ?>
                    <option value="<?php echo $rol['id']; ?>" <?php echo $usuari['rol_id'] == $rol['id'] ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars(ucfirst($rol['nom'])); ?>
                    </option>
                <?php } ?>
            </select>
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['rol_id'] ?? ""); ?></div>
            <?php if ($esJo) { ?>
                <div class="form-text">No et pots canviar el rol a tu mateix.</div>
            <?php } ?>
        </div>
        <div class="col-12 col-md-6">
            <label for="contrasenya" class="form-label">Contrasenya</label>
            <input type="password" id="contrasenya" name="contrasenya" autocomplete="new-password"
                   <?php echo $esNou ? "" : "data-opcional"; ?>
                   class="form-control <?php echo isset($errors['contrasenya']) ? "is-invalid" : ""; ?>">
            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['contrasenya'] ?? ""); ?></div>
            <div class="form-text">
                Mínim 8 caràcters, amb majúscula, minúscula i número.
                <?php echo $esNou ? "" : "Deixa-la buida per no canviar-la."; ?>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Guardar usuari</button>
    <a href="usuaris.php" class="btn btn-outline-secondary">Cancel·lar</a>
</form>

<?php require_once "includes/peu.php"; ?>
