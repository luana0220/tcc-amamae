<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Preferências</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/preferencias.css">
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
</head>

<body>
    <div class="preferencias-card">
        <a href="#" class="btn-voltar" onclick="voltarPagina(event)">&larr; Voltar</a>
        <h2>Preferências</h2>
        <p class="preferencias-intro">Ajuste o site do seu jeito, com o tamanho de texto e o tema que forem mais confortáveis para você.</p>

        <div class="pref-item">
            <label for="fontSize">Tamanho da fonte</label>
            <select id="fontSize">
                <option value="14px">Pequena</option>
                <option value="18px" selected>Média</option>
                <option value="22px">Grande</option>
            </select>
        </div>

        <div class="pref-item">
            <label for="theme">Tema</label>
            <select id="theme">
                <option value="light">Claro</option>
                <option value="dark">Escuro</option>
            </select>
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

</html>