<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/config/conexao.php';

// Pega dados do formulário
$nome  = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

// Valida dados
if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
  echo json_encode(["sucesso" => false, "mensagem" => "Dados inválidos."]);
  exit;
}

// verifica se usuário já existe na base
$stmt = $conn->prepare("SELECT tu.id, tu.email FROM t_usuario AS tu, t_cliente AS tc WHERE tu.email = ? AND tu.email = tc.email LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

// retorno em json se ja existir
if ($stmt->num_rows > 0) {
  echo json_encode(["sucesso" => false, "mensagem" => "E-mail já cadastrado."]);
  exit;
}
$stmt->close();

$hash = sha1($senha);
$ok = false;

// Insere em t_usuario
$stmt = $conn->prepare("INSERT INTO t_usuario (email, senha, tipo, idestabelecimento, status) VALUES (?, ?, 2, 1, 'INATIVO' )");
$stmt->bind_param("ss", $email, $hash);
$okUsuario = $stmt->execute();
$idUsuario = $conn->insert_id; // id gerado em t_usuario
$stmt->close();

// Insere em t_cliente
if ($okUsuario) {
  $stmt = $conn->prepare("INSERT INTO t_cliente (idusuario, nome, email, cel, foto) VALUES (?, ?, ?, '', '')");
  $stmt->bind_param("iss", $idUsuario, $nome, $email);
  $ok = $stmt->execute();
  $stmt->close();
}

$ok = true;
echo json_encode([
  "sucesso"  => $ok,
  "mensagem" => $ok ? "Cliente cadastrado com sucesso!" : "Erro ao cadastrar."
], JSON_UNESCAPED_UNICODE);
exit;
