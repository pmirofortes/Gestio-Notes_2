<?php
// tanca la sessio i et torna al login

require_once "includes/iniciar_sessio.php";
session_unset();
session_destroy();

header("Location: login.php");
exit;
