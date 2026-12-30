<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);

if ($id <= 0) {
  echo json_encode([
    'sucesso' => false,
    'cartao' => null,
    'consumos_validados' => []
  ]);
  exit;
}

// Consulta cartão
$sqlCartao = "
SELECT
  c.*,
  c.id AS idcartao,
  MAX(co.id) AS idconsumo,
  COUNT(co.id) AS total_consumos_validados
FROM t_cartao_fidelidade AS c
LEFT JOIN t_consumo AS co
  ON co.idcartao = c.id
 AND co.status = 'VALIDADO'
WHERE c.idcliente = (
  SELECT id FROM t_cliente WHERE idusuario = ? LIMIT 1
)
GROUP BY c.id
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sqlCartao);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$cartao = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$cartao) {
  echo json_encode([
    'sucesso' => false,
    'cartao' => null,
    'consumos_validados' => []
  ]);
  exit;
}

$idCartao = (int) $cartao['id'];

// Consumos validados
$sqlConsumos = "
SELECT id
FROM t_consumo
WHERE idcartao = ?
  AND status = 'VALIDADO'
ORDER BY id ASC
";
$stmtConsumos = mysqli_prepare($conn, $sqlConsumos);
mysqli_stmt_bind_param($stmtConsumos, "i", $idCartao);
mysqli_stmt_execute($stmtConsumos);
$resConsumos = mysqli_stmt_get_result($stmtConsumos);

$idsValidados = [];
while ($row = mysqli_fetch_assoc($resConsumos)) {
  $idsValidados[] = (int) $row['id'];
}

// Consumos Pendentes
$sqlPendentes = "
SELECT id
FROM t_consumo
WHERE idcartao = ?
  AND status = 'PENDENTE'
ORDER BY id ASC
";
$stmtPendentes = mysqli_prepare($conn, $sqlPendentes);
mysqli_stmt_bind_param($stmtPendentes, "i", $idCartao);
mysqli_stmt_execute($stmtPendentes);
$resPendentes = mysqli_stmt_get_result($stmtPendentes);

$idsPendentes = [];
while ($row = mysqli_fetch_assoc($resPendentes)) {
  $idsPendentes[] = (int) $row['id'];
}

echo json_encode([
  'sucesso' => true,
  'cartao' => $cartao,
  'consumos_validados' => $idsValidados,
  'consumos_pendentes' => $idsPendentes
]);
