<?php
require_once '../config/conexao.php';
require_once '../includes/autenticarUsuario.php';
exigirLogin(['mae']);

header('Content-Type: application/json');

$rotulos = [
    'creche' => 'Creche',
    'ong' => 'ONG',
    'cras' => 'CRAS',
    'escola' => 'Escola pública infantil',
];

$tipo = trim($_GET['tipo'] ?? '');
if ($tipo !== '' && !isset($rotulos[$tipo])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Tipo inválido.']);
    exit;
}

$stmt = $pdo->prepare("SELECT cidade, estado, latitude, longitude FROM perfis WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$mae = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['cidade' => null, 'estado' => null, 'latitude' => null, 'longitude' => null];

$temLat = isset($_GET['lat']);
$temLon = isset($_GET['lon']);
if ($temLat || $temLon) {
    $lat = $_GET['lat'] ?? null;
    $lon = $_GET['lon'] ?? null;
    $valida = $temLat && $temLon
        && is_string($lat) && is_string($lon)
        && is_numeric($lat) && is_numeric($lon)
        && (float) $lat >= -90 && (float) $lat <= 90
        && (float) $lon >= -180 && (float) $lon <= 180;
    if (!$valida) {
        http_response_code(400);
        echo json_encode(['erro' => 'Localização inválida.']);
        exit;
    }
    $mae['latitude'] = (float) $lat;
    $mae['longitude'] = (float) $lon;
}

$temCoordenadas = $mae['latitude'] !== null && $mae['longitude'] !== null;

$ordem = $temCoordenadas
    ? "ORDER BY distancia ASC, i.nome ASC"
    : "ORDER BY (i.cidade = ?) DESC, (i.estado = ?) DESC, i.nome ASC";

$sql = "
    SELECT
        i.*,
        (
            6371 * ACOS(
                LEAST(
                    1,
                    GREATEST(
                        -1,
                        COS(RADIANS(?))
                        * COS(RADIANS(i.latitude))
                        * COS(
                            RADIANS(i.longitude) - RADIANS(?)
                        )
                        + SIN(RADIANS(?))
                        * SIN(RADIANS(i.latitude))
                    )
                )
            )
        ) AS distancia
    FROM (
        SELECT
            ia.id,
            'cadastro' AS origem,
            NULL AS usuario_id,
            ia.tipo,
            ia.nome,
            ia.descricao,
            ia.endereco,
            ia.bairro,
            ia.cidade,
            ia.estado,
            ia.telefone,
            ia.horario,
            ia.site,
            ia.latitude,
            ia.longitude
        FROM instituicoes_apoio ia
        WHERE ia.ativo = 1

        UNION ALL

        SELECT
            u.id,
            'plataforma',
            u.id,
            'ong',
            p.nome,
            p.descricao,
            CONCAT_WS(', ', p.cidade, p.estado),
            NULL,
            p.cidade,
            p.estado,
            p.telefone,
            NULL,
            NULL,
            p.latitude,
            p.longitude
        FROM usuarios u
        JOIN perfis p ON p.usuario_id = u.id
        WHERE u.tipo = 'ong'
          AND p.latitude IS NOT NULL
          AND p.longitude IS NOT NULL
    ) i
    WHERE (? = '' OR i.tipo = ?)
    $ordem
";

$parametros = [$mae['latitude'], $mae['longitude'], $mae['latitude'], $tipo, $tipo];
if (!$temCoordenadas) {
    $parametros[] = $mae['cidade'];
    $parametros[] = $mae['estado'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);

$instituicoes = array_map(function ($linha) use ($rotulos) {
    return [
        'id' => (int) $linha['id'],
        'origem' => $linha['origem'],
        'usuario_id' => $linha['usuario_id'] !== null ? (int) $linha['usuario_id'] : null,
        'tipo' => $linha['tipo'],
        'tipo_label' => $rotulos[$linha['tipo']],
        'nome' => $linha['nome'],
        'descricao' => $linha['descricao'],
        'endereco' => $linha['endereco'],
        'bairro' => $linha['bairro'],
        'cidade' => $linha['cidade'],
        'estado' => $linha['estado'],
        'telefone' => $linha['telefone'],
        'horario' => $linha['horario'],
        'site' => $linha['site'],
        'latitude' => (float) $linha['latitude'],
        'longitude' => (float) $linha['longitude'],
        'distancia_km' => $linha['distancia'] !== null ? round((float) $linha['distancia'], 1) : null,
    ];
}, $stmt->fetchAll(PDO::FETCH_ASSOC));

echo json_encode($instituicoes, JSON_UNESCAPED_UNICODE);
