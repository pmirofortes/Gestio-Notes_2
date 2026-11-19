<?php
// funcions per validar el formulari (aixo es la validacio del servidor)

function validarLogin($email, $contrasenya)
{
    $errors = [];

    // correu
    if ($email === "") {
        $errors['email'] = "El correu és obligatori.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "El format del correu no és correcte.";
    }

    // contrasenya
    if ($contrasenya === "") {
        $errors['contrasenya'] = "La contrasenya és obligatòria.";
    } elseif (strlen($contrasenya) < 8) {
        $errors['contrasenya'] = "La contrasenya ha de tenir mínim 8 caràcters.";
    } elseif (!preg_match('/[A-Z]/', $contrasenya)) {
        $errors['contrasenya'] = "La contrasenya ha de tenir almenys una majúscula.";
    } elseif (!preg_match('/[a-z]/', $contrasenya)) {
        $errors['contrasenya'] = "La contrasenya ha de tenir almenys una minúscula.";
    } elseif (!preg_match('/[0-9]/', $contrasenya)) {
        $errors['contrasenya'] = "La contrasenya ha de tenir almenys un número.";
    }

    return $errors;
}

// mira que la nota sigui un numero entre 0 i 10
function validarNota($valor)
{
    $valor = str_replace(",", ".", $valor);   // deixem posar 7,5 o 7.5

    if (!is_numeric($valor)) {
        return false;
    }
    if ($valor < 0 || $valor > 10) {
        return false;
    }
    return true;
}
