<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
$nome = textoPost('nome', 150);
$email = textoPost('email', 150);
$telefone = textoPost('telefone', 20);
$papel = $_POST['papel'] ?? '';
$ativo = $id ? (isset($_POST['ativo']) ? 1 : 0) : 1;

$_SESSION['gestao_form_membro'] = [
    'nome' => $nome, 'email' => $email, 'telefone' => $telefone,
    'papel' => is_string($papel) ? $papel : 'voluntario', 'ativo' => $ativo,
];
$voltar = '../paginas/equipe.php' . ($id ? '?editar=' . $id : '') . '#formulario';

$erros = [];
if ($nome === null) {
    $erros[] = 'Informe o nome.';
}
if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'O e-mail não é válido.';
}
if (!is_string($papel) || !isset(GESTAO_PAPEIS[$papel])) {
    $erros[] = 'Escolha a função.';
}
if ($erros) {
    avisar('erro', implode(' ', $erros));
    redirecionar($voltar);
}

try {
    if ($id) {
        $stmt = $pdo->prepare("UPDATE ong_membros SET nome = ?, email = ?, telefone = ?, papel = ?, ativo = ? WHERE id = ? AND ong_id = ?");
        $stmt->execute([$nome, $email, $telefone, $papel, $ativo, $id, $ongId]);
        avisar('sucesso', 'Dados atualizados.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO ong_membros (ong_id, nome, email, telefone, papel) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$ongId, $nome, $email, $telefone, $papel]);
        avisar('sucesso', 'Pessoa adicionada à equipe.');
    }
    unset($_SESSION['gestao_form_membro']);
    redirecionar('../paginas/equipe.php');
} catch (PDOException $ex) {
    if ($ex->getCode() === '23000') {
        avisar('erro', 'Já existe uma pessoa da equipe com esse e-mail.');
    } else {
        avisar('erro', mensagemBanco($ex, 'Não foi possível salvar agora. Tente de novo.'));
    }
    redirecionar($voltar);
}
