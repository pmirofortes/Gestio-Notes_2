// validacio dels formularis d'alumnes, usuaris i notes al navegador
// php ho torna a validar perque el javascript es pot saltar

// cada funcio retorna el missatge d'error, o buit si el valor es correcte
const regles = {
    nom: validarNom,
    cognoms: validarNom,
    email: validarEmail,
    data_naixement: validarData,
    rol_id: validarRol,
    contrasenya: validarContrasenya
};

function validarNom(camp) {
    const valor = camp.value.trim();
    if (valor === "") {
        return "Aquest camp és obligatori.";
    }
    if (!/^[\p{L}\p{M}'’·. -]+$/u.test(valor)) {
        return "Només pot tenir lletres, espais, guions i apòstrofs.";
    }
    return "";
}

function validarEmail(camp) {
    const valor = camp.value.trim();
    if (valor === "") {
        return "El correu és obligatori.";
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
        return "El format del correu no és correcte.";
    }
    return "";
}

function validarData(camp) {
    if (camp.value === "") {
        return "La data de naixement és obligatòria.";
    }
    const avui = new Date();
    const data = new Date(camp.value + "T00:00:00");
    if (data > avui) {
        return "La data de naixement no pot ser futura.";
    }

    let edat = avui.getFullYear() - data.getFullYear();
    const haFetAnys = avui.getMonth() > data.getMonth()
        || (avui.getMonth() === data.getMonth() && avui.getDate() >= data.getDate());
    if (!haFetAnys) {
        edat--;
    }
    if (edat < 11 || edat > 100) {
        return "L'alumne ha de tenir entre 11 i 100 anys.";
    }
    return "";
}

function validarRol(camp) {
    return camp.value === "" ? "Tria un rol." : "";
}

function validarContrasenya(camp) {
    const valor = camp.value;

    // en modificar un usuari es pot deixar buida
    if (valor === "" && camp.hasAttribute("data-opcional")) {
        return "";
    }
    if (valor.length < 8 || !/[A-Z]/.test(valor) || !/[a-z]/.test(valor) || !/[0-9]/.test(valor)) {
        return "Ha de tenir mínim 8 caràcters, amb majúscula, minúscula i número.";
    }
    return "";
}

function validarNota(camp) {
    const valor = camp.value.trim().replace(",", ".");
    if (valor !== "" && (!/^\d{1,2}(\.\d{1,2})?$/.test(valor) || Number(valor) > 10)) {
        return "Entre 0 i 10, màxim 2 decimals.";
    }
    return "";
}

// valida un camp, mostra o treu l'error i retorna si es correcte
function comprovarCamp(camp) {
    const regla = camp.name.startsWith("notes[") ? validarNota : regles[camp.name];
    if (!regla || camp.disabled) {
        return true;
    }

    const missatge = regla(camp);
    camp.classList.toggle("is-invalid", missatge !== "");
    camp.parentElement.querySelector(".invalid-feedback").textContent = missatge;
    return missatge === "";
}

document.querySelectorAll(".formulari-validat").forEach(function (formulari) {
    formulari.addEventListener("submit", function (event) {
        const incorrectes = Array.from(formulari.elements).filter(function (camp) {
            return !comprovarCamp(camp);
        });

        if (incorrectes.length > 0) {
            event.preventDefault();
            incorrectes[0].focus();
            return;
        }

        // si es desmarca una materia que te nota, es demana confirmacio
        const desmarcades = formulari.querySelectorAll("[data-amb-nota]:not(:checked)").length;
        if (desmarcades > 0) {
            event.preventDefault();
            demanarConfirmacio(
                "Has desmarcat " + desmarcades + (desmarcades === 1 ? " matèria que té nota. La nota s'esborrarà." : " matèries que tenen nota. Les notes s'esborraran."),
                "Guardar igualment",
                function () {
                    formulari.submit();
                }
            );
        }
    });

    // quan un camp ja te error, es torna a comprovar mentre es corregeix
    formulari.addEventListener("input", function (event) {
        if (event.target.classList.contains("is-invalid")) {
            comprovarCamp(event.target);
        }
    });
});
