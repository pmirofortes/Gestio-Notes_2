<?php
// protegeix les pagines que nomes pot fer servir l'administrador

require_once __DIR__ . "/sessio.php";

if (!$esAdmin) {
    header("Location: alumnes.php");
    exit;
}
