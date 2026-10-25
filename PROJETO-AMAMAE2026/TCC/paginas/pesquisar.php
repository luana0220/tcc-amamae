<?php

$paginaAtual = "pesquisar";
require '../includes/headers/headerPagina.php';

$tipos = [
    'mae' => 'Mães',
    'doador' => 'Doadores',
    'ong' => 'ONGs'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <title>Área de pesquisa</title>
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/pesquisar.css">
    <script src="../js/preferencias.js"></script>
</head>

<body>
    <div class="conteudo">
        <div class="container mt-5" style="max-width: 600px;">
            <a href="../feed.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para o feed</a>
            <div class="card shadow-sm p-4">
                <div class="mb-3">
                    <div class="search">
                        <label for="">
                            <span class="material-symbols-outlined">search</span>
                        </label>
                        <input type="text" id="searchInput" placeholder="Pesquisar...">
                    </div>
                </div>

                <aside class="filtro">
                    <h5>Filtros</h5>
                    <div class="categoria-opcoes">
                        <label class="filtro-option">
                            <input type="radio" name="categoria" value="todos" checked
                                onchange="filtrarPorCategoria(this.value)">
                            <span>Todos</span>
                        </label>
                        <?php foreach ($tipos as $chave => $tipo): ?>

                            <label class="filtro-option">
                                <input type="radio" name="categoria" value="<?= $chave ?>"
                                    onchange="filtrarPorCategoria(this.value)">
                                <span><?= htmlspecialchars($tipo) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </aside>
                <div id="searchresult"></div>
                <br>
                <hr>
                <br>
                <h6>Perfis próximos de você: </h6>
                <div id="PerfisProximos"></div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


    <script>
        $(document).ready(function () {

            $("#searchInput").keyup(function () {
                var input = $(this).val();
                if (input != "") {
                    $.ajax({
                        url: "pesquisar_config.php",
                        method: "POST",
                        data: {
                            input: input
                        },
                        success: function (data) {
                            $("#searchresult").html(data).show();
                        }
                    });
                } else {
                    $("#searchresult").css("display", "none");
                }
            });

            $.ajax({
                url: "perfis_proximos.php",
                method: "GET",
                success: function (data) {
                    $("#PerfisProximos").html(data);
                }
            });
            //Parte do CSS
            // <div class="lateral">
            //     <h3>Perfis próximos de você: </h3>
            //     <div id="PerfisProximos"></div>
            // </div>

        });
    </script>

</body>

</html>