<?php
// protegeix les pagines privades
// s'inclou a dalt de tot de cada pagina que nomes es pot veure amb login

session_start();

// si no hi ha usuari a la sessio vol dir que no ha fet login: cap al login
if (!isset($_SESSION['usuari_id'])) {
    header("Location: login.php");
    exit;
}
