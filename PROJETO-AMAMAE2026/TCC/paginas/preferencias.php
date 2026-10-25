<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <script src="../js/preferencias.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferências</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/preferencias.css">
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
</head>

<body>
    <div class="preferencias-card">
        <a href="configuracoes.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para configurações</a>
        <h2>Preferências</h2>
        <p class="preferencias-intro">Ajuste o site do seu jeito, com o tamanho de texto e o tema que forem mais confortáveis para você.</p>

        <div class="pref-item">
            <label for="fontSize">Tamanho da fonte</label>
            <select id="fontSize">
                <option value="pequena">Pequena</option>
                <option value="media" selected>Média</option>
                <option value="grande">Grande</option>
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

        const prefs = obterPreferencias();
        fontSizeSelect.value = prefs.fonte;
        themeSelect.value = prefs.tema;
    </script>
</body>

</html>