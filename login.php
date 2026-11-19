<?php
// pantalla de login: ensenya el formulari i comprova les dades

session_start();
require_once "config/database.php";
require_once "includes/validacions.php";

// si ja ha fet login va directe al llistat
if (isset($_SESSION['usuari_id'])) {
    header("Location: alumnes.php");
    exit;
}

$errors = [];
$errorLogin = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // 1. agafem les dades del formulari
    $email = trim($_POST['email']);
    $contrasenya = $_POST['contrasenya'];

    // 2. validem (camp buit, format, contrasenya...)
    $errors = validarLogin($email, $contrasenya);

    // 3. si no hi ha errors mirem la base de dades
    if (empty($errors)) {

        // consulta preparada per evitar la injeccio sql
        $sql = "SELECT u.id, u.nom, u.cognoms, u.contrasenya, r.nom AS rol
                FROM usuaris u
                INNER JOIN rols r ON u.rol_id = r.id
                WHERE u.email = :email";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['email' => $email]);
        $usuari = $consulta->fetch();

        // 4. mirem que l'usuari existeix i que la contrasenya coincideix amb el hash
        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {

            // login be: guardem les dades a la sessio
            session_regenerate_id(true);
            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['nom'] = $usuari['nom'] . " " . $usuari['cognoms'];
            $_SESSION['rol'] = $usuari['rol'];

            header("Location: alumnes.php");
            exit;
        } else {
            // no diem si ha fallat el correu o la contrasenya, es mes segur
            $errorLogin = "El correu o la contrasenya no són correctes.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestio-Notes</title>
    <link rel="icon" type="image/png" href="img/logo-icona.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estil.css">
</head>
<body>

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- logo: a l'esquerra a l'ordinador i a dalt al mobil -->
        <div class="col-12 col-md-6 zona-logo d-flex align-items-center justify-content-center">
            <img src="img/logo-complet.png" alt="Logo de l'IES ValleClaro" class="logo-login">
        </div>

        <!-- formulari: a la dreta a l'ordinador i a sota al mobil -->
        <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
            <form id="formLogin" method="POST" action="login.php" class="formulari-login" novalidate>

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
