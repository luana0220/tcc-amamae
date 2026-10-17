<?php
require_once __DIR__ . '/../includes/gestao.php';
validarPost();

$id = inteiroPost('id');
$nome = textoPost('nome', 150);
$renda = trim((string) ($_POST['renda_familiar'] ?? ''));
$renda = $renda === '' ? null : str_replace(',', '.', $renda);
$dependentes = inteiroPost('num_dependentes');
$consentimento = isset($_POST['consentimento']) ? 1 : 0;

$dados = [
    'nome' => $nome,
    'telefone' => textoPost('telefone', 20),
    'endereco' => textoPost('endereco', 255),
    'cidade' => textoPost('cidade', 100),
    'estado' => textoPost('estado', 50),
    'renda_familiar' => $renda,
    'num_dependentes' => $dependentes,
    'tipo_moradia' => textoPost('tipo_moradia', 50),
    'beneficio_social' => textoPost('beneficio_social', 150),
    'situacao_vulnerabilidade' => textoPost('situacao_vulnerabilidade', 5000),
];

$voltar = $id ? '../paginas/mae_form.php?id=' . $id : '../paginas/mae_form.php';
$erros = [];
if ($nome === null) {
    $erros[] = 'Informe o nome da mãe.';
}
if ($renda !== null && (!is_numeric($renda) || (float) $renda < 0)) {
    $erros[] = 'A renda precisa ser um número, por exemplo 1200,50.';
}
if ($dependentes !== null && ($dependentes < 0 || $dependentes > 255)) {
    $erros[] = 'O número de dependentes não é válido.';
}
if ($erros) {
    $_SESSION['gestao_form_mae'] = $dados + ['consentimento' => $consentimento];
    avisar('erro', implode(' ', $erros));
    redirecionar($voltar);
}

try {
    if ($id) {
        $stmt = $pdo->prepare("UPDATE maes_atendidas SET
                nome = :nome, telefone = :telefone, endereco = :endereco, cidade = :cidade, estado = :estado,
                renda_familiar = :renda_familiar, num_dependentes = :num_dependentes, tipo_moradia = :tipo_moradia,
                beneficio_social = :beneficio_social, situacao_vulnerabilidade = :situacao_vulnerabilidade,
                consentimento_em = CASE WHEN :consent_a = 1 THEN COALESCE(consentimento_em, NOW()) ELSE NULL END,
                consentimento = :consent_b
            WHERE id = :id AND ong_id = :ong");
        $stmt->execute($dados + ['consent_a' => $consentimento, 'consent_b' => $consentimento, 'id' => $id, 'ong' => $ongId]);
        avisar('sucesso', 'Cadastro atualizado.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO maes_atendidas
                (ong_id, nome, telefone, endereco, cidade, estado, renda_familiar, num_dependentes, tipo_moradia,
                 beneficio_social, situacao_vulnerabilidade, consentimento, consentimento_em)
            VALUES
                (:ong, :nome, :telefone, :endereco, :cidade, :estado, :renda_familiar, :num_dependentes, :tipo_moradia,
                 :beneficio_social, :situacao_vulnerabilidade, :consent_a, CASE WHEN :consent_b = 1 THEN NOW() ELSE NULL END)");
        $stmt->execute($dados + ['ong' => $ongId, 'consent_a' => $consentimento, 'consent_b' => $consentimento]);
        $id = (int) $pdo->lastInsertId();
        avisar('sucesso', 'Mãe cadastrada.');
    }
    redirecionar('../paginas/mae.php?id=' . $id);
} catch (PDOException $ex) {
    $_SESSION['gestao_form_mae'] = $dados + ['consentimento' => $consentimento];
    avisar('erro', mensagemBanco($ex, 'Não foi possível salvar agora. Tente de novo ou peça ajuda à equipe técnica.'));
    redirecionar($voltar);
}
