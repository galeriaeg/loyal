<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT id, idcliente, numcartao, idestabelecimento, dtinicio, dtfim, metaconsumo, status FROM t_cartao_fidelidade WHERE idcliente = (SELECT id FROM t_cliente WHERE idusuario = ?) LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$cartao = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

echo json_encode(['sucesso' => (bool) $cartao, 'cartao' => $cartao]);
