<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte_ONG - Amamãe</title>
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/suporte.css">
</head>

<body>
    <div class="titulo">
        <h2>Dúvidas frequentes</h2>
        <div class="buttons">
            <a href="../home.html" class="button">Home</a>
            <a href="suporte.php" class="button">Voltar</a>
        </div>
    </div>

    <div class="faq-container">
        <div class="item">
            <div class="duvida">Como faço para cadastrar minha ONG no sistema?</div>
            <div class="resposta">Você pode cadastrar a sua ONG clicando no botão “Cadastra-se”! Logo em seguida escolha
                a opção: "Sou uma ONG!"e preencha seus dados pessoais. O cadastro é gratuito.</div>
        </div>

        <div class="item">
            <div class="duvida">Preciso cadastrar o CNPJ para validar a ONG?</div>
            <div class="resposta">Sim, é necessário cadastrar o CNPJ para comprovar a existência e regularidade da ONG.
            </div>
        </div>

        <div class="item">
            <div class="duvida">O cadastro é gratuito?</div>
            <div class="resposta">Sim, não há custos para cadastrar a ONG e participar do sistema.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso alterar os dados da ONG depois do cadastro?</div>
            <div class="resposta">Sim, você pode atualizar informações de contato, endereço ou responsável a qualquer
                momento no seu perfil.</div>
        </div>


        <div class="item">
            <div class="duvida">Como recebo as doações cadastradas pelos doadores?</div>
            <div class="resposta">Você pode solicitar os itens que estão sendo ofertados pelos doadores no site ou
                postar as doações que a sua ONG está precisando.</div>
        </div>

        <div class="item">
            <div class="duvida">Há limite de doações que minha ONG pode gerenciar ao mesmo tempo?</div>
            <div class="resposta">Não há limite fixo, mas o sistema organiza as doações de forma eficiente para
                facilitar o gerenciamento.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso atualizar o status das doações (recebida, separada, entregue)?</div>
            <div class="resposta">Sim, o sistema permite atualizar o status de cada doação em tempo real.</div>
        </div>


        <div class="item">
            <div class="duvida">Minha ONG terá acesso apenas às informações necessárias?</div>
            <div class="resposta">Sim, o sistema fornece apenas os dados necessários para gerenciar doações e
                beneficiárias.</div>
        </div>


    </div>

    <script>
        const items = document.querySelectorAll('.item');

        items.forEach(item => {
            item.addEventListener('click', () => {
                const answer = item.querySelector('.resposta');
                if (answer.style.maxHeight) {
                    answer.style.maxHeight = null;
                } else {
                    document.querySelectorAll('.resposta').forEach(a => a.style.maxHeight = null);
                    answer.style.maxHeight = answer.scrollHeight + "px";
                }
            });
        });
    </script>
    <script src="../js/preferencias.js"></script>
    <script>
        const fontSizeSelect = document.getElementById("fontSize");
        const themeSelect = document.getElementById("theme");

        fontSizeSelect.addEventListener("change", () => {
            localStorage.setItem("fontSize", fontSizeSelect.value);
            aplicarPreferencias();
        });

        themeSelect.addEventListener("change", () => {
            localStorage.setItem("theme", themeSelect.value);
            aplicarPreferencias();
        });

        window.addEventListener("DOMContentLoaded", () => {
            if (localStorage.getItem("fontSize")) {
                fontSizeSelect.value = localStorage.getItem("fontSize");
            }
            if (localStorage.getItem("theme")) {
                themeSelect.value = localStorage.getItem("theme");
            }
            aplicarPreferencias();
        });
    </script>
</body>