<?php
require_once "../includes/autenticarUsuario.php";
exigirLogin(['mae']);

$paginaAtual = "instituicoes";
require '../includes/headers/headerPagina.php';

$tipos = [
    'creche' => 'Creches',
    'ong' => 'ONGs',
    'cras' => 'CRAS',
    'escola' => 'Escolas públicas infantis'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Instituições de apoio</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/feed.css">
    <link rel="stylesheet" href="../css/postagens.css">
    <link rel="stylesheet" href="../css/instituicoesApoio.css">
    <script src="../js/preferencias.js"></script>
</head>

<body>

    <div class="sidebar escondida" id="sidebar">
        <div class="sidebar-header">
            <h3>Mais Opções</h3>
            <button class="sidebar-close" id="sidebar-close">&times;</button>
        </div>
        <ul class="sidebar-menu">
            <?php if ($usuario['tipo'] !== 'mae'): ?>
                <li><button class="novaPostagem-btn" onclick="openNovaPostagem()">
                        <svg class="icon" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                        Nova Postagem de Doação
                    </button>
                </li>
            <?php endif; ?>
            <?php if ($usuario['tipo'] === 'mae'): ?>
                <li>
                    <a href="paginas/instituicoesApoio.php" class="link">
                        <svg class="icon" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8" />
                        </svg>
                        Instituições de apoio
                    </a>
                </li>
            <?php endif; ?>
            <strong>
                <li class="logout"><strong>
                        <a href="actions/logins/logout.php" class="link">
                            <svg class="icon" viewBox="0 0 24 24" fill="none">
                                <path d="M15 4h2a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-2M10 8l-4 4 4 4M6 12h12"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            Sair
                        </a>
                </li>
            </strong>
        </ul>
    </div>
    <div class="container instituicoes-pagina">
        <a href="../feed.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para
            o feed</a>
        <div class="instituicoes-topo">
            <h1>Instituições de apoio perto de você</h1>
            <p>Creches, ONGs, CRAS e escolas públicas de educação infantil, ordenadas pela distância do seu endereço.
            </p>
            <div class="localizacao" id="localizacao">
                <p class="localizacao-texto" id="localizacao-texto" role="status">Ordenado pelo endereço do seu
                    cadastro.</p>
                <button type="button" class="btn btn-primary localizacao-botao" id="localizacao-botao">Usar minha
                    localização</button>
            </div>
        </div>

        <div class="instituicoes-container">
            <div class="barra-esquerda">
                <aside class="filtro">
                    <h3>Tipo de instituição</h3>
                    <div class="categoria-opcoes">
                        <label class="filtro-option">
                            <input type="radio" name="tipo" value="" checked>
                            <span>Todas</span>
                        </label>
                        <?php foreach ($tipos as $chave => $rotulo): ?>
                            <label class="filtro-option">
                                <input type="radio" name="tipo" value="<?= htmlspecialchars($chave) ?>">
                                <span><?= htmlspecialchars($rotulo) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>

            <main>
                <p class="instituicoes-estado" id="instituicoes-estado" role="status">Carregando instituições...</p>
                <div class="instituicoes-lista" id="instituicoes-lista"></div>
            </main>
        </div>
    </div>

    <script src="../js/instituicoesApoio.js"></script>
    <script src="../js/feed_interacoes.js"></script>
    <script src="../js/preferencias.js"></script>
    <script src="../js/feed_sidebarEnotificacoes.js"></script>
</body>

</html>