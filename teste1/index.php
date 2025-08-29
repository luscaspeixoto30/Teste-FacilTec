<?php
$DB_DRIVER = 'mysql';
$DB_HOST   = 'localhost';
$DB_PORT   = '3306';
$DB_NAME   = 'db_contratos';
$DB_USER   = 'user_contratos';
$DB_PASS   = '12345';
$DB_CHARSET= 'utf8mb4';

if ($DB_DRIVER === 'pgsql') {
    $dsn = "pgsql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME}";
} else {
    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset={$DB_CHARSET}";
}

$sql = "SELECT b.nome AS nome_banco, c.verba AS verba, ct.codigo AS codigo_contrato, ct.data_inclusao AS data_inclusao, ct.valor AS valor, ct.prazo AS prazo
FROM Tb_contrato ct
JOIN Tb_convenio_servico cs ON cs.codigo = ct.convenio_servico
JOIN Tb_convenio c ON c.codigo = cs.convenio
JOIN Tb_banco b ON b.codigo = c.banco
ORDER BY b.nome, c.verba, ct.data_inclusao, ct.codigo";

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
    if (empty($rows)) {
        echo "Nenhum registro encontrado.\n";
    } else {
        foreach ($rows as $r) {
            echo "{$r['nome_banco']} | {$r['verba']} | {$r['codigo_contrato']} | {$r['data_inclusao']} | {$r['valor']} | {$r['prazo']}\n";
        }
    }
} catch (Throwable $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}