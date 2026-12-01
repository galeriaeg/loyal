<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT id, nome, email, cel, foto FROM t_cliente WHERE idusuario = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$cliente = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

echo json_encode(['sucesso' => (bool) $cliente, 'cliente' => $cliente]);
