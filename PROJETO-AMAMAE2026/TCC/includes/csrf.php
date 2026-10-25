<?php
/**
 * Proteção CSRF centralizada de toda a aplicação.
 *
 * COMO FUNCIONA
 *  1. Cada sessão recebe um token aleatório e secreto (csrf_token()).
 *  2. Toda página com formulário POST coloca esse token num campo escondido:
 *         <?= csrf_campo() ?>
 *     Chamadas fetch/AJAX mandam o mesmo token no cabeçalho X-CSRF-Token
 *     (o valor vem da <meta name="csrf-token">, gerada por csrf_meta()).
 *  3. Todo script que recebe um POST começa com csrf_exigir(). Se o token não
 *     bater, a requisição é barrada ANTES de qualquer alteração no banco.
 *
 * Um site malicioso consegue fazer o navegador da vítima enviar o POST (com o
 * cookie de sessão), mas não consegue LER o token, então não consegue montar
 * uma requisição válida.
 *
 * Este arquivo só define funções: pode ser incluído em qualquer ponto do
 * script, inclusive antes do session_start().
 */

function csrf_sessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function csrf_token(): string
{
    csrf_sessao();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo escondido para formulários HTML. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/** Meta tag para o JavaScript ler o token (fetch / AJAX). Vai dentro do <head>. */
function csrf_meta(): string
{
    return '<meta name="csrf-token" content="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/** Token que chegou na requisição: cabeçalho X-CSRF-Token ou campo "csrf". */
function csrf_token_recebido(): string
{
    $cabecalho = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (is_string($cabecalho) && $cabecalho !== '') {
        return $cabecalho;
    }
    $campo = $_POST['csrf'] ?? '';
    return is_string($campo) ? $campo : '';
}

function csrf_valido(): bool
{
    csrf_sessao();
    $esperado = $_SESSION['csrf_token'] ?? '';
    $recebido = csrf_token_recebido();

    return is_string($esperado) && $esperado !== ''
        && $recebido !== ''
        && hash_equals($esperado, $recebido);
}

/**
 * Barra a requisição se não for um POST com token válido.
 * $formato: 'texto' (páginas/formulários) ou 'json' (fetch/AJAX).
 */
function csrf_exigir(string $formato = 'texto'): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método não permitido.');
    }

    if (csrf_valido()) {
        return;
    }

    http_response_code(403);
    $mensagem = 'Sua sessão expirou ou a requisição é inválida. Volte, recarregue a página e tente de novo.';

    if ($formato === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        // as duas chaves existem porque os endpoints do projeto usam "success" ou "sucesso"
        echo json_encode([
            'success' => false,
            'sucesso' => false,
            'message' => $mensagem,
            'mensagem' => $mensagem,
        ]);
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo $mensagem;
    }
    exit;
}
