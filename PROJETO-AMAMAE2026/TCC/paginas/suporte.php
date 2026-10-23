<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte - Amamãe</title>
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/suporte.css">
</head>

<body>
    <div class="titulo">
        <h2>Suporte</h2>
        <div class="buttons">
            <a href="../home.html" class="button">Home</a>
            <a href="../TipoDeUsuarioLogin.php" class="button">Login</a>
        </div>
    </div>

    <div class="container">
        <div class="container-left">
            <h2>Para ajudar melhor, precisamos saber quem você é.</h2><br /><br /><br />
            <p><br />Selecione o perfil que representa você.</p>
        </div>

        <div class="container-right">
            <div class="div2">
                <div class="buttons">
                    <a href="suporte_mae.php" class="button2">Sou uma Mamãe!</a>
                    <a href="suporte_doador.php" class="button2">Sou um Doador!</a>
                    <a href="suporte_ong.php" class="button2">Sou uma ONG!</a>
                </div>
            </div>

        </div>
    </div>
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