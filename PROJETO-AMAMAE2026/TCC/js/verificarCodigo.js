const inputs = document.querySelectorAll(".codigo-input");

// Avança automaticamente e aceita apenas números
inputs.forEach((input, index) => {

    input.addEventListener("input", (e) => {

        // Remove qualquer caractere que não seja número
        e.target.value = e.target.value.replace(/\D/g, "");

        // Se digitou um número, vai para o próximo campo
        if (e.target.value !== "" && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }

    });

    // Seleciona o conteúdo ao receber foco
    input.addEventListener("focus", () => {
        input.select();
    });

    // Backspace
    input.addEventListener("keydown", (e) => {

        if (e.key === "Backspace") {

            // Se o campo estiver vazio, volta para o anterior
            if (input.value === "" && index > 0) {

                inputs[index - 1].focus();

                // Apaga o valor do campo anterior
                inputs[index - 1].value = "";

            }

        }

        // Setas do teclado
        if (e.key === "ArrowLeft" && index > 0) {
            inputs[index - 1].focus();
        }

        if (e.key === "ArrowRight" && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }

    });

});

// Permite colar um código inteiro
inputs[0].addEventListener("paste", (e) => {

    e.preventDefault();

    const texto = (e.clipboardData || window.clipboardData)
        .getData("text")
        .replace(/\D/g, "");

    texto.split("").forEach((numero, index) => {

        if (index < inputs.length) {

            inputs[index].value = numero;

        }

    });

    // Coloca o foco no último campo preenchido
    const ultimo = Math.min(texto.length, inputs.length) - 1;

    if (ultimo >= 0) {
        inputs[ultimo].focus();
    }

});

const contador = document.getElementById("contador");

function atualizarTemporizador() {

    const agora = Math.floor(Date.now() / 1000);

    let restante = tempoExpiracao - agora;

    if (restante <= 0) {

        contador.textContent = "Código expirado.";

        // Desabilita todos os campos
        document.querySelectorAll(".codigo-input").forEach(input => {
            input.disabled = true;
        });

        document.querySelector("button[type='submit']").disabled = true;

        return;
    }

    const minutos = Math.floor(restante / 60);
    const segundos = restante % 60;

    contador.textContent =
        `O código expira em ${String(minutos).padStart(2, "0")}:${String(segundos).padStart(2, "0")}`;
}

atualizarTemporizador();

setInterval(atualizarTemporizador, 1000);