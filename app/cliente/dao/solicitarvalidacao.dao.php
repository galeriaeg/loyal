<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);

// Cartão do usuário logado (nunca vem do JS)
$stmt = mysqli_prepare($conn, "SELECT cf.id FROM t_cartao_fidelidade cf
  INNER JOIN t_cliente tc ON tc.id = cf.idcliente
  WHERE tc.idusuario = ? AND cf.status = 'ATIVO' LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$idCartao = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['id'] ?? 0);

if ($idCartao === 0) {
  echo json_encode(['sucesso' => false, 'mensagem' => 'Cartão não encontrado ou inativo.']);
  exit();
}

// Impede solicitações repetidas
$stmt = mysqli_prepare($conn, "SELECT id FROM t_consumo WHERE idcartao = ? AND status = 'PENDENTE' LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $idCartao);
mysqli_stmt_execute($stmt);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
  echo json_encode(['sucesso' => false, 'mensagem' => 'Já existe uma solicitação pendente.']);
  exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO t_consumo (idcartao, idusuario, dtconsumo, tipo, status) VALUES (?, ?, NOW(), 'PAGO', 'PENDENTE')");
mysqli_stmt_bind_param($stmt, "ii", $idCartao, $id);
$ok = mysqli_stmt_execute($stmt);

echo json_encode(['sucesso' => $ok]);
