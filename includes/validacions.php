<?php
// funcions per validar els formularis (aixo es la validacio del servidor)

// agafa un camp de $_GET o $_POST sense espais
// si no hi es o no es un text (per exemple una llista) retorna buit
function text($dades, $clau)
{
    return isset($dades[$clau]) && is_string($dades[$clau]) ? trim($dades[$clau]) : "";
}

// les funcions seguents retornen el missatge d'error, o buit si el valor es correcte

function validarNom($valor, $camp, $maxim)
{
    if ($valor === "") {
        return "$camp: aquest camp és obligatori.";
    }
    if (mb_strlen($valor) > $maxim) {
        return "$camp: màxim $maxim caràcters.";
    }
    // \p{L} es qualsevol lletra, tambe amb accent
    if (!preg_match("/^[\p{L}\p{M}'’·. -]+$/u", $valor)) {
        return "$camp: només pot tenir lletres, espais, guions i apòstrofs.";
    }
    return "";
}

function validarEmail($email)
{
    if ($email === "") {
        return "El correu és obligatori.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "El format del correu no és correcte.";
    }
    if (strlen($email) > 100) {
        return "El correu pot tenir màxim 100 caràcters.";
    }
    return "";
}

function validarContrasenya($contrasenya)
{
    if ($contrasenya === "") {
        return "La contrasenya és obligatòria.";
    }
    if (strlen($contrasenya) < 8) {
        return "La contrasenya ha de tenir mínim 8 caràcters.";
    }
    // el hash bcrypt nomes fa servir els primers 72 bytes
    if (strlen($contrasenya) > 72) {
        return "La contrasenya és massa llarga.";
    }
    if (!preg_match('/[A-Z]/', $contrasenya)) {
        return "La contrasenya ha de tenir almenys una majúscula.";
    }
    if (!preg_match('/[a-z]/', $contrasenya)) {
        return "La contrasenya ha de tenir almenys una minúscula.";
    }
    if (!preg_match('/[0-9]/', $contrasenya)) {
        return "La contrasenya ha de tenir almenys un número.";
    }
    return "";
}

function validarDataNaixement($valor)
{
    if ($valor === "") {
        return "La data de naixement és obligatòria.";
    }

    // si el dia no existeix (30 de febrer) php el canvia, per aixo es torna a comparar
    $data = DateTime::createFromFormat("!Y-m-d", $valor);
    if (!$data || $data->format("Y-m-d") !== $valor) {
        return "La data de naixement no és correcta.";
    }

    if ($data > new DateTime()) {
        return "La data de naixement no pot ser futura.";
    }
    $edat = $data->diff(new DateTime())->y;
    if ($edat < 11 || $edat > 100) {
        return "L'alumne ha de tenir entre 11 i 100 anys.";
    }
    return "";
}

// les funcions seguents validen un formulari sencer i retornen els errors per camp

function validarLogin($email, $contrasenya)
{
    return array_filter([
        'email' => validarEmail($email),
        'contrasenya' => validarContrasenya($contrasenya),
    ]);
}

function validarAlumne($dades)
{
    return array_filter([
        'nom' => validarNom($dades['nom'], "Nom", 50),
        'cognoms' => validarNom($dades['cognoms'], "Cognoms", 100),
        'email' => validarEmail($dades['email']),
        'data_naixement' => validarDataNaixement($dades['data_naixement']),
    ]);
}

// en modificar un usuari la contrasenya pot quedar buida (no es canvia)
function validarUsuari($dades, $contrasenya, $esNou)
{
    return array_filter([
        'nom' => validarNom($dades['nom'], "Nom", 50),
        'cognoms' => validarNom($dades['cognoms'], "Cognoms", 100),
        'email' => validarEmail($dades['email']),
        'contrasenya' => ($esNou || $contrasenya !== "") ? validarContrasenya($contrasenya) : "",
    ]);
}

// mira que la nota sigui un numero entre 0 i 10 amb 2 decimals com a maxim
function validarNota($valor)
{
    return preg_match('/^\d{1,2}(\.\d{1,2})?$/', $valor) && (float) $valor <= 10;
}
