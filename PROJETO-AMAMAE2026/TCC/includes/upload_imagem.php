<?php
/**
 * Validação e armazenamento seguro de imagens enviadas por usuários.
 *
 * Por que não basta olhar $_FILES['x']['type'] ou a extensão?
 * Os dois vêm do navegador do usuário, então um atacante escolhe o que quiser
 * ("shell.php" pode chegar com type "image/png"). Aqui o servidor confere o
 * CONTEÚDO real do arquivo, limita o tamanho e escolhe sozinho o nome/extensão.
 */

const UPLOAD_IMAGEM_MAX_BYTES = 5 * 1024 * 1024;      // 5 MB por imagem
const UPLOAD_IMAGEM_MAX_ARQUIVOS = 10;                // imagens por postagem
const UPLOAD_IMAGEM_MAX_PIXELS = 40000000;            // evita "bomba de descompressão"
const UPLOAD_IMAGEM_TIPOS = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
];

/**
 * Confere o conteúdo de um arquivo no disco (sem depender de $_FILES).
 * Retorna ['ok' => bool, 'erro' => ?string, 'mime' => ?string, 'ext' => ?string].
 */
function upload_imagem_inspecionar(string $caminho): array
{
    $falha = static fn(string $erro): array => ['ok' => false, 'erro' => $erro, 'mime' => null, 'ext' => null];

    $tamanho = @filesize($caminho);
    if ($tamanho === false || $tamanho === 0) {
        return $falha('O arquivo enviado está vazio.');
    }
    if ($tamanho > UPLOAD_IMAGEM_MAX_BYTES) {
        return $falha('Cada imagem pode ter no máximo ' . (UPLOAD_IMAGEM_MAX_BYTES / 1024 / 1024) . ' MB.');
    }

    $info = @getimagesize($caminho);
    if ($info === false || empty($info['mime'])) {
        return $falha('O arquivo enviado não é uma imagem válida.');
    }
    $mime = $info['mime'];

    // segunda opinião: o tipo detectado pelo conteúdo precisa ser o mesmo
    if (class_exists('finfo')) {
        $detectado = (new finfo(FILEINFO_MIME_TYPE))->file($caminho);
        if ($detectado !== $mime) {
            return $falha('O arquivo enviado não é uma imagem válida.');
        }
    }

    if (!isset(UPLOAD_IMAGEM_TIPOS[$mime])) {
        return $falha('Formato não permitido. Envie imagens JPG, PNG, GIF ou WEBP.');
    }
    if (($info[0] * $info[1]) > UPLOAD_IMAGEM_MAX_PIXELS) {
        return $falha('A imagem tem dimensões grandes demais.');
    }

    return ['ok' => true, 'erro' => null, 'mime' => $mime, 'ext' => UPLOAD_IMAGEM_TIPOS[$mime]];
}

/** Valida um item de $_FILES (um arquivo só). */
function upload_imagem_validar(array $arquivo): array
{
    $erroUpload = $arquivo['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($erroUpload === UPLOAD_ERR_INI_SIZE || $erroUpload === UPLOAD_ERR_FORM_SIZE) {
        return ['ok' => false, 'erro' => 'A imagem é maior que o limite permitido.', 'mime' => null, 'ext' => null];
    }
    if ($erroUpload !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'erro' => 'Não foi possível receber a imagem. Tente novamente.', 'mime' => null, 'ext' => null];
    }

    $tmp = $arquivo['tmp_name'] ?? '';
    if (!is_string($tmp) || $tmp === '' || !is_uploaded_file($tmp)) {
        return ['ok' => false, 'erro' => 'Arquivo de upload inválido.', 'mime' => null, 'ext' => null];
    }

    return upload_imagem_inspecionar($tmp);
}

/**
 * Transforma $_FILES[$campo] em uma lista simples de arquivos, aceitando tanto
 * campo único (name="foto") quanto múltiplo (name="imagens[]"). Ignora
 * campos em que nenhum arquivo foi escolhido.
 */
function upload_imagem_lista(string $campo): array
{
    if (!isset($_FILES[$campo]) || !is_array($_FILES[$campo])) {
        return [];
    }
    $f = $_FILES[$campo];

    if (!is_array($f['name'])) {
        return ($f['error'] === UPLOAD_ERR_NO_FILE) ? [] : [$f];
    }

    $lista = [];
    foreach (array_keys($f['name']) as $i) {
        if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $lista[] = [
            'name' => $f['name'][$i],
            'type' => $f['type'][$i] ?? '',
            'tmp_name' => $f['tmp_name'][$i] ?? '',
            'error' => $f['error'][$i],
            'size' => $f['size'][$i] ?? 0,
        ];
    }
    return $lista;
}

/** Cria a pasta (se preciso) e impede que qualquer script rode dentro dela. */
function upload_pasta_segura(string $pasta): bool
{
    if (!is_dir($pasta) && !mkdir($pasta, 0755, true) && !is_dir($pasta)) {
        return false;
    }

    $htaccess = rtrim($pasta, '/\\') . '/.htaccess';
    if (!is_file($htaccess)) {
        @file_put_contents($htaccess, <<<'HT'
# Gerado automaticamente: nada desta pasta pode ser executado como script.
<IfModule mod_php.c>
    php_flag engine off
</IfModule>
<IfModule mod_php7.c>
    php_flag engine off
</IfModule>
<IfModule mod_php8.c>
    php_flag engine off
</IfModule>
<FilesMatch "\.(php[0-9]?|phtml|phar|pl|py|cgi|sh)$">
    Require all denied
</FilesMatch>
Options -ExecCGI -Indexes
HT
        );
    }

    return is_writable($pasta);
}

/** Nome imprevisível; a extensão vem do conteúdo detectado, nunca do usuário. */
function upload_nome_aleatorio(string $extensao): string
{
    return bin2hex(random_bytes(16)) . '.' . $extensao;
}
