<?php
// pantalla de login (nomes mostra el formulari)
// les dades es comproven a processar_login.php
require_once "includes/dades_login.php";
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestio-Notes</title>
    <link rel="icon" type="image/png" href="img/logo-icona.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@700;800&family=Red+Hat+Text:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estil.css">
</head>
<body>

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- responsive (graella de 12 columnes de bootstrap):
             col-12 = ocupa tota l'amplada al mobil, col-md-6 = mitja pantalla a partir de 768px -->
        <!-- logo: a l'esquerra a l'ordinador i a dalt al mobil -->
        <div class="col-12 col-md-6 zona-logo d-flex align-items-center justify-content-center">
            <img src="img/logo-complet.png" alt="Logo de l'IES ValleClaro" class="logo-login">
            <!-- muntanyes del logo -->
            <svg class="muntanyes" viewBox="0 0 800 200" preserveAspectRatio="none" aria-hidden="true">
                <path class="muntanya-verda" d="M0 90 C200 10 330 40 480 110 S700 60 800 30 V200 H0 Z"/>
                <path class="muntanya-blava" d="M0 130 C180 80 300 110 430 150 S680 120 800 90 V200 H0 Z"/>
                <path class="muntanya-marina" d="M0 165 C200 130 320 150 440 180 S690 160 800 135 V200 H0 Z"/>
            </svg>
        </div>

        <!-- formulari: a la dreta a l'ordinador i a sota al mobil -->
        <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
            <form id="formLogin" method="POST" action="processar_login.php" class="formulari-login" novalidate>

                <h1 class="h3 mb-4">Inicia sessió</h1>

                <?php if ($errorLogin !== "") { ?>
                    <div class="alert alert-danger"><?php echo $errorLogin; ?></div>
                <?php } ?>

                <div class="mb-3">
                    <label for="email" class="form-label">Correu electrònic</label>
                    <input type="email" id="email" name="email"
                           class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                           value="<?php echo htmlspecialchars($email); ?>">
                    <div class="invalid-feedback" id="errorEmail">
                        <?php echo $errors['email'] ?? ""; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="contrasenya" class="form-label">Contrasenya</label>
                    <input type="password" id="contrasenya" name="contrasenya"
                           class="form-control <?php echo isset($errors['contrasenya']) ? 'is-invalid' : ''; ?>">
                    <div class="invalid-feedback" id="errorContrasenya">
                        <?php echo $errors['contrasenya'] ?? ""; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>
        </div>

    </div>
</div>

<script src="js/login.js"></script>
</body>
</html>
