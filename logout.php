<?php
// tanca la sessio i et torna al login

session_start();
session_unset();
session_destroy();

header("Location: login.php");
exit;
