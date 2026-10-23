<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte_Doador - Amamãe</title>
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
            <div class="duvida">Como faço para me cadastrar como doador?</div>
            <div class="resposta">Você pode se cadastrar clicando no botão “Cadastra-se”! Logo em seguida escolha a opção: "Sou um Doador!"e preencha seus dados pessoais. O cadastro é gratuito.</div>
        </div>
        
        <div class="item">
            <div class="duvida">O cadastro é gratuito?</div>
            <div class="resposta">Sim, não há custos para se cadastrar e realizar doações.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso alterar meus dados depois de me cadastrar?</div>
            <div class="resposta">Sim, você pode editar seus dados a qualquer momento no seu perfil.</div>
        </div>

        <div class="item">
            <div class="duvida">Posso doar sem criar uma conta?</div>
            <div class="resposta">Não. Para realizar doações é necessário se cadastrar no site.</div>
        </div>


        <div class="item">
            <div class="duvida">Que tipos de itens posso doar?</div>
            <div class="resposta">Você pode doar roupas, alimentos, fraldas, produtos de higiene, brinquedos e outros itens essenciais.</div>
        </div>

        <div class="item">
            <div class="duvida">Existe algum limite de quantidade para doar?</div>
            <div class="resposta">Não há um limite fixo, exceto nos casos em que as ONGs definem um limite de itens que precisam ser doados.</div>
        </div>

        <div class="item">
            <div class="duvida">Como faço para cadastrar os itens que quero doar?</div>
            <div class="resposta">Após login, aperte na opção "Doar algo que possuo". Caso já esteja dentro do site, vá até a seção “Nova postagem de doação” e preencha o formulário com os itens e quantidades.</div>
        </div>

        <div class="item">
            <div class="duvida">Preciso enviar as doações ou a ONG irá retirar comigo?</div>
            <div class="resposta">Depende. Algumas ONGS pediram o envio e outras iram retirar os itens pessoalmente.</div>
        </div>
        
        <div class="item">
            <div class="duvida">Posso agendar a doação para outro dia?</div>
            <div class="resposta">Sim, você pode selecionar uma data de entrega disponível no sistema.</div>
        </div>

        <div class="item">
            <div class="duvida">Como sei se minha doação foi recebida e aceita?</div>
            <div class="resposta">O sistema envia notificação de confirmação e atualiza o status da doação no seu perfil.</div>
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