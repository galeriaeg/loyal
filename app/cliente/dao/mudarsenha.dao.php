<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id = (int) ($_SESSION['idUsuarioLogado'] ?? 0);
$senha = $_POST["senha"] ?? "";
$senhaNovamente = $_POST["senhaNovamente"] ?? "";

if (!$id || !$senha || $senha !== $senhaNovamente || mb_strlen($senha, "UTF-8") < 8) {
  echo json_encode(["sucesso" => false]);
  exit;
}

$hash = sha1($senha);
$stmt = $conn->prepare("UPDATE t_usuario SET senha = ? WHERE id = ?");
$ok = $stmt->execute([$hash, $id]);

echo json_encode(["sucesso" => (bool) $ok]);
