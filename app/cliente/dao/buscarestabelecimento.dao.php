<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);
$sql = "SELECT te.nome AS estabelecimento, tc.nome AS cliente
        FROM t_usuario tu
        INNER JOIN t_cliente tc ON tc.idusuario = tu.id
        INNER JOIN t_estabelecimento te ON te.id = tu.idestabelecimento
        WHERE tu.id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (ob_get_level()) ob_clean();
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'sucesso' => (bool) $row,
  'estabelecimento' => ['nome' => $row['estabelecimento'] ?? '']
]);
exit;
