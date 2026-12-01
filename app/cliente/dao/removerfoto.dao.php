<?php
session_start();
//Inclui a conexão com o banco
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);
$foto = basename($_POST['foto'] ?? '');

// Só limpa se a foto enviada for a deste usuário
$stmt = mysqli_prepare($conn, "UPDATE t_cliente SET foto = NULL WHERE idusuario = ? AND foto = ?");
mysqli_stmt_bind_param($stmt, "is", $id, $foto);
mysqli_stmt_execute($stmt);
$ok = mysqli_stmt_affected_rows($stmt) > 0;

// Só apaga o arquivo se o banco foi atualizado
if ($ok) {
  @unlink(__DIR__ . './../files/' . $foto);
}

// mostra retorno no console
echo json_encode(['sucesso' => $ok]);
