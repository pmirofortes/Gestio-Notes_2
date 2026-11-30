<?php
// pantalla del llistat d'usuaris
require_once "includes/dades_usuaris.php";
require_once "includes/capcalera.php";
?>

<div class="titol-pagina">
    <h1>Usuaris</h1>
    <a href="formulari_usuari.php" class="btn btn-primary">Nou usuari</a>
</div>

<!-- responsive: el correu s'amaga al mobil (d-none d-md-table-cell) -->
<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Usuari</th>
                <th class="d-none d-md-table-cell">Correu</th>
                <th>Rol</th>
                <th class="text-end">Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuaris as $usuari) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($usuari['cognoms'] . ", " . $usuari['nom']); ?></td>
                    <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($usuari['email']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($usuari['rol'])); ?></td>
                    <td>
                        <div class="accions">
                            <a href="formulari_usuari.php?id=<?php echo $usuari['id']; ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                            <?php if ($usuari['id'] != $_SESSION['usuari_id']) { ?>
                                <form method="POST" action="eliminar_usuari.php"
                                      data-confirmar="Vols eliminar <?php echo htmlspecialchars($usuari['nom'] . " " . $usuari['cognoms']); ?>? Ja no podrà iniciar sessió."
                                      data-boto="Eliminar usuari">
                                    <input type="hidden" name="id" value="<?php echo $usuari['id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require_once "includes/peu.php"; ?>
