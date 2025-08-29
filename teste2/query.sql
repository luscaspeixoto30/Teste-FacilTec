SELECT b.nome AS nome_banco,
       c.verba AS verba,
       MIN(ct.data_inclusao) AS data_contrato_mais_antigo,
       MAX(ct.data_inclusao) AS data_contrato_mais_novo,
       SUM(ct.valor) AS soma_valores
FROM Tb_contrato ct
JOIN Tb_convenio_servico cs ON cs.codigo = ct.convenio_servico
JOIN Tb_convenio c ON c.codigo = cs.convenio
JOIN Tb_banco b ON b.codigo = c.banco
GROUP BY b.nome, c.verba
ORDER BY b.nome, c.verba;