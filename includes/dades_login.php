<?php
// prepara les dades que necessita la pantalla de login

require_once __DIR__ . "/iniciar_sessio.php";

// si ja ha fet login va directe al llistat
if (isset($_SESSION['usuari_id'])) {
    header("Location: alumnes.php");
    exit;
}

// errors i correu que ens pot enviar processar_login.php
$errors = $_SESSION['login_errors'] ?? [];
$errorLogin = $_SESSION['login_error'] ?? "";
$email = $_SESSION['login_email'] ?? "";
unset($_SESSION['login_errors'], $_SESSION['login_error'], $_SESSION['login_email']);
