<?php
// inicia la sessio amb la galeta protegida:
// httponly = no es pot llegir amb javascript
// samesite = una altra web no pot enviar formularis (post) amb la sessio de l'usuari

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
