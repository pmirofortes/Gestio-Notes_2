<?php
// capcalera comuna de les pagines privades
// ensenya el menu, el nom i el rol de l'usuari que ha fet login i els missatges
// abans d'incloure-la la pagina pot posar $titol

$titol = $titol ?? "Gestio-Notes";

// missatges que venen d'una altra pagina (per exemple "notes guardades")
$missatge = $_SESSION['missatge'] ?? "";
$error = $_SESSION['error'] ?? "";
unset($_SESSION['missatge'], $_SESSION['error']);

// apartat del menu que s'ha de marcar
$apartat = "alumnes";
if (strpos(basename($_SERVER['PHP_SELF']), "usuari") !== false) {
    $apartat = "usuaris";
} elseif (basename($_SERVER['PHP_SELF']) === "resultats.php") {
    $apartat = "resultats";
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titol); ?> - Gestio-Notes</title>
    <link rel="icon" type="image/png" href="img/logo-icona.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@700;800&family=Red+Hat+Text:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estil.css">
</head>
<body>

<!-- responsive: navbar-expand-md mostra el menu obert a partir de 768px,
     per sota queda plegat (collapse) i s'obre amb el boto hamburguesa (navbar-toggler) -->
<nav class="navbar navbar-expand-md barra-superior">
    <div class="container">
        <a class="navbar-brand" href="alumnes.php">
            <img src="img/logo-horitzontal.png" alt="IES ValleClaro" class="logo-barra">
        </a>

        <!-- boto hamburguesa per al mobil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUsuari"
                aria-controls="menuUsuari" aria-expanded="false" aria-label="Obrir el menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUsuari">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $apartat === "alumnes" ? "active" : ""; ?>" href="alumnes.php">Alumnes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $apartat === "resultats" ? "active" : ""; ?>" href="resultats.php">Resultats</a>
                </li>
                <?php if ($esAdmin) { ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $apartat === "usuaris" ? "active" : ""; ?>" href="usuaris.php">Usuaris</a>
                    </li>
                <?php } ?>
            </ul>

            <!-- dades de l'usuari que ha fet login -->
            <span class="navbar-text me-3">
                <strong><?php echo htmlspecialchars($_SESSION['nom']); ?></strong>
                <span class="rol-usuari"><?php echo htmlspecialchars(ucfirst($_SESSION['rol'])); ?></span>
            </span>
            <a href="logout.php" class="btn btn-outline-secondary btn-sm">Tancar sessió</a>
        </div>
    </div>
</nav>

<main class="container pb-5">

<?php if ($missatge !== "") { ?>
    <div class="alert alert-success" role="status"><?php echo htmlspecialchars($missatge); ?></div>
<?php } ?>
<?php if ($error !== "") { ?>
    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>
