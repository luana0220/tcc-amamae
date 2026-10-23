<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte_Mãe - Amamãe</title>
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
            <div class="duvida">Como faço para me cadastrar no site?</div>
            <div class="resposta">Você pode se cadastrar clicando no botão “Cadastra-se”! Logo em seguida escolha a opção: "Sou uma Mamãe!"e preencha seus dados pessoais. O cadastro é gratuito.</div>
        </div>

        <div class="item">
            <div class="duvida">Quem pode se cadastrar para receber doações?</div>
            <div class="resposta">Gestantes e mães em situação de vulnerabilidade social podem se cadastrar.</div>
        </div>

        <div class="item">
            <div class="duvida">Meus dados pessoais estarão seguros?</div>
            <div class="resposta">Sim, todos os dados são armazenados de forma segura e só são acessíveis por pessoas autorizadas.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso me cadastrar se já recebi doações antes?</div>
            <div class="resposta">Sim, você pode continuar recebendo as doações caso precise.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso alterar meus dados após o cadastro?</div>
            <div class="resposta">Sim, você pode editar seus dados a qualquer momento no seu perfil.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso usar o site pelo celular?</div>
            <div class="resposta">Sim, o site é responsivo e funciona tanto em celular quanto em computador.</div>
        </div>

        <div class="item">
            <div class="duvida">Que tipos de itens posso receber?</div>
            <div class="resposta">O site disponibiliza a doação de itens essenciais como roupas de bebê, fraldas, alimentos, produtos de higiene e brinquedos.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso escolher os itens que quero receber?</div>
            <div class="resposta">Sim, você pode selecionar os itens disponíveis para doação conforme sua necessidade.</div>
        </div>

        <div class="item">
            <div class="duvida">Quantos itens posso solicitar de uma vez?</div>
            <div class="resposta">O número de itens varia conforme as doações disponíveis.</div>
        </div>

        <div class="item">
            <div class="duvida">As doações são entregues em casa ou preciso ir buscar?</div>
            <div class="resposta">Depende. Algumas doações são entregues, outras precisam ser retiradas diretamente com a ONG. Cada situação pode ser acordada com a ONG responsável pela doação.</div>
        </div>

        <div class="item">
            <div class="duvida">Há atendimento por outro meio de comunicação além do site?</div>
            <div class="resposta">Sim, além do chat disponível no site você pode entrar em contato com a ONG pelo email ou telefone</div>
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

</html>