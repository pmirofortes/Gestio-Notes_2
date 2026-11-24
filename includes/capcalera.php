<?php
// capcalera comuna de les pagines privades
// ensenya el nom i el carrec de l'usuari que ha fet login i el boto de sortir
// abans d'incloure-la la pagina pot posar $titol

$titol = $titol ?? "Gestio-Notes";
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titol); ?> - Gestio-Notes</title>
    <link rel="icon" type="image/png" href="img/logo-icona.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estil.css">
</head>
<body class="bg-light">

<!-- responsive: navbar-expand-md mostra el menu obert a partir de 768px,
     per sota queda plegat (collapse) i s'obre amb el boto hamburguesa (navbar-toggler) -->
<nav class="navbar navbar-expand-md navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="alumnes.php">Gestio-Notes</a>

        <!-- boto hamburguesa per al mobil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUsuari"
                aria-controls="menuUsuari" aria-expanded="false" aria-label="Obrir el menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="menuUsuari">
            <!-- dades de l'usuari guardades a la sessio quan ha fet login -->
            <span class="navbar-text text-white me-md-3 my-2 my-md-0">
                <strong><?php echo htmlspecialchars($_SESSION['nom']); ?></strong>
                <span class="badge bg-light text-primary ms-1"><?php echo htmlspecialchars(ucfirst($_SESSION['rol'])); ?></span>
            </span>
            <?php if ($_SESSION['rol'] === "admin") { ?>
                <a href="usuaris.php" class="btn btn-outline-light btn-sm me-md-2 my-2 my-md-0">Usuaris</a>
            <?php } ?>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Tancar sessió</a>
        </div>
    </div>
</nav>

<main class="container pb-4">
