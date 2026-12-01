document.addEventListener("DOMContentLoaded", function () {
    const formulario = document.getElementById("formContato");
    const mensagemValidacao = document.getElementById("mensagemValidacao");

    if (!formulario || !mensagemValidacao) return;

    formulario.addEventListener("submit", function (evento) {
        const nome = document.getElementById("nome");
        const email = document.getElementById("email");
        const telefone = document.getElementById("telefone");
        const assunto = document.getElementById("assunto");
        const mensagem = document.getElementById("mensagem");
        const endereco = document.getElementById("endereco");

        const campos = [nome, email, telefone, endereco, assunto, mensagem];
        let formularioValido = true;

        mensagemValidacao.textContent = "";
        mensagemValidacao.className = "mt-3";

        campos.forEach(function (campo) {
            campo.classList.remove("is-valid", "is-invalid");

            if (campo.value.trim() === "") {
                campo.classList.add("is-invalid");
                formularioValido = false;
            } else {
                campo.classList.add("is-valid");
            }
        });

        // Verifica o formato do e-mail.
        const formatoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email.value.trim() !== "" &&
            !formatoEmail.test(email.value.trim())) {
            email.classList.remove("is-valid");
            email.classList.add("is-invalid");
            formularioValido = false;
        }

        // Verifica se o telefone tem 10 ou 11 números.
        const numerosTelefone = telefone.value.replace(/\D/g, "");

        if (telefone.value.trim() !== "" &&
            numerosTelefone.length !== 10 &&
            numerosTelefone.length !== 11) {
            telefone.classList.remove("is-valid");
            telefone.classList.add("is-invalid");
            formularioValido = false;
        }

        if (!formularioValido) {
            evento.preventDefault();
            mensagemValidacao.textContent =
                "Não foi possível enviar. Confira os campos destacados e corrija os dados.";
            mensagemValidacao.className = "mt-3 alert alert-danger";
        }
        // Se estiver válido, envia para contato.php, que confirma pelo PHP.
    });

    formulario.querySelectorAll("input, select, textarea").forEach(function (campo) {
        campo.addEventListener("input", function () {
            campo.classList.remove("is-invalid");
        });
        campo.addEventListener("change", function () {
            campo.classList.remove("is-invalid");
        });
    });
});
