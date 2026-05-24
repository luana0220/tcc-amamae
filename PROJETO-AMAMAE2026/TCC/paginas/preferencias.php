<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Preferências</title>
    <link rel="stylesheet" href="../css/preferencias.css">
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
</head>

<body>
    <h2>Preferências</h2>
    <select id="fontSize">
        <option value="14px">Pequena</option>
        <option value="18px" selected>Média</option>
        <option value="22px">Grande</option>
    </select>

    <select id="theme">
        <option value="light">Claro</option>
        <option value="dark">Escuro</option>
    </select>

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