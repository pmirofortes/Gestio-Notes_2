<?php
require_once "includes/sessio.php";
require_once "config/database.php";

if ($_SESSION['rol'] !== "admin") {
    header("Location: alumnes.php");
    exit;
}

$titol = "Usuaris";

$consulta = $pdo->prepare(
    "SELECT u.id, u.nom, u.cognoms, u.email, r.nom AS rol
     FROM usuaris u
     INNER JOIN rols r ON u.rol_id = r.id
     ORDER BY u.cognoms, u.nom"
);
$consulta->execute();
$usuaris = $consulta->fetchAll();

require_once "includes/capcalera.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Llistat d'usuaris</h1>
    <a href="usuari_nou.php" class="btn btn-primary">Nou usuari</a>
</div>

<div class="table-responsive">
    <table class="table table-hover bg-white align-middle">
        <thead class="table-light">
            <tr>
                <th>Nom</th>
                <th>Cognoms</th>
                <th>Correu</th>
                <th>Rol</th>
                <th class="text-end">Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($usuaris) === 0) { ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No hi ha cap usuari.</td>
                </tr>
            <?php } ?>

            <?php foreach ($usuaris as $usuari) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($usuari['nom']); ?></td>
                    <td><?php echo htmlspecialchars($usuari['cognoms']); ?></td>
                    <td><?php echo htmlspecialchars($usuari['email']); ?></td>
                    <td>
                        <span class="badge <?php echo $usuari['rol'] === "admin" ? "bg-primary" : "bg-secondary"; ?>">
                            <?php echo htmlspecialchars(ucfirst($usuari['rol'])); ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="editar_usuari.php?id=<?php echo (int) $usuari['id']; ?>"
                           class="btn btn-outline-primary btn-sm">Editar</a>
                        <a href="eliminar_usuari.php?id=<?php echo (int) $usuari['id']; ?>"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Segur que vols eliminar aquest usuari?');">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<p class="text-muted">Total: <?php echo count($usuaris); ?> usuari(s)</p>

<?php require_once "includes/peu.php"; ?>