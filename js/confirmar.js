// dialeg de confirmacio per a les accions que esborren dades

const dialeg = document.getElementById("dialegConfirmar");
let accioConfirmada = null;

function demanarConfirmacio(text, textBoto, accio) {
    document.getElementById("textConfirmar").textContent = text;
    document.getElementById("botoConfirmar").textContent = textBoto;
    accioConfirmada = accio;
    dialeg.returnValue = "";
    dialeg.showModal();
}

dialeg.addEventListener("close", function () {
    if (dialeg.returnValue === "si") {
        accioConfirmada();
    }
});

// els formularis amb data-confirmar no s'envien fins que l'usuari ho confirma
document.querySelectorAll("form[data-confirmar]").forEach(function (formulari) {
    formulari.addEventListener("submit", function (event) {
        event.preventDefault();
        demanarConfirmacio(formulari.dataset.confirmar, formulari.dataset.boto, function () {
            formulari.submit();
        });
    });
});
