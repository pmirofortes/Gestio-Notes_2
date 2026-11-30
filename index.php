<?php
// si ja has fet login te porta al llistat, si no al login

require_once "includes/iniciar_sessio.php";

if (isset($_SESSION['usuari_id'])) {
    header("Location: alumnes.php");
} else {
    header("Location: login.php");
}
exit;
