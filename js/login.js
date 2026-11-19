// validacio del formulari al navegador, abans d'enviar-lo
// php ho torna a validar perque el javascript es pot saltar

const formulari = document.getElementById("formLogin");
const campEmail = document.getElementById("email");
const campContrasenya = document.getElementById("contrasenya");
const errorEmail = document.getElementById("errorEmail");
const errorContrasenya = document.getElementById("errorContrasenya");

// si la funcio retorna false el formulari no s'envia
formulari.onsubmit = function () {
    const email = campEmail.value.trim();
    const contrasenya = campContrasenya.value;
    let missatgeEmail = "";
    let missatgeContrasenya = "";

    // correu
    if (email === "") {
        missatgeEmail = "El correu és obligatori.";
    } else if (!email.includes("@") || !email.includes(".")) {
        missatgeEmail = "El format del correu no és correcte.";
    }

    // es recorren les lletres per saber si hi ha majuscula, minuscula i numero
    let hiHaMajuscula = false;
    let hiHaMinuscula = false;
    let hiHaNumero = false;

    for (let i = 0; i < contrasenya.length; i++) {
        const lletra = contrasenya[i];
        if (lletra >= "A" && lletra <= "Z") {
            hiHaMajuscula = true;
        } else if (lletra >= "a" && lletra <= "z") {
            hiHaMinuscula = true;
        } else if (lletra >= "0" && lletra <= "9") {
            hiHaNumero = true;
        }
    }

    // contrasenya
    if (contrasenya === "") {
        missatgeContrasenya = "La contrasenya és obligatòria.";
    } else if (contrasenya.length < 8) {
        missatgeContrasenya = "La contrasenya ha de tenir mínim 8 caràcters.";
    } else if (!hiHaMajuscula) {
        missatgeContrasenya = "La contrasenya ha de tenir almenys una majúscula.";
    } else if (!hiHaMinuscula) {
        missatgeContrasenya = "La contrasenya ha de tenir almenys una minúscula.";
    } else if (!hiHaNumero) {
        missatgeContrasenya = "La contrasenya ha de tenir almenys un número.";
    }

    mostrarError(campEmail, errorEmail, missatgeEmail);
    mostrarError(campContrasenya, errorContrasenya, missatgeContrasenya);

    return missatgeEmail === "" && missatgeContrasenya === "";
};

// posa o treu l'error del camp segons si hi ha missatge
function mostrarError(camp, divError, missatge) {
    if (missatge === "") {
        camp.classList.remove("is-invalid");
    } else {
        camp.classList.add("is-invalid");
        divError.textContent = missatge;
    }
}
