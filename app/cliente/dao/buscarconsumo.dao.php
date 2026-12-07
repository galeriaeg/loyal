<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$idusuario = (int) ($_SESSION['idUsuarioLogado'] ?? 0);
$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare(
  $conn,
  "SELECT c.dtconsumo, c.dtvalidacao, c.tipo, c.status, v.nome AS nomevalidador 
  FROM t_consumo c 
  LEFT JOIN t_validador v ON v.id = c.idvalidador 
  WHERE c.id = ? AND c.idusuario = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $idusuario);
mysqli_stmt_execute($stmt);
$consumo = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

echo json_encode(['sucesso' => (bool) $consumo, 'consumo' => $consumo]);
