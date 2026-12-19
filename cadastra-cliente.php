<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/config/conexao.php';

// Pega dados do formulário
$nome  = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$nome = mb_strtoupper(trim($nome), 'UTF-8');

// Valida dados
if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(["sucesso" => false, "mensagem" => "Dados inválidos."]);
  exit;
}

// Valida senha
if (mb_strlen($senha, "UTF-8") < 8) {
  echo json_encode(["sucesso" => false, "mensagem" => "A senha deve ter no mínimo 8 caracteres."], JSON_UNESCAPED_UNICODE);
  exit;
}

// verifica se usuário já existe na base
// verifica se o e-mail já existe em t_usuario OU em t_cliente
$stmt = $conn->prepare(
  "SELECT email FROM t_usuario WHERE TRIM(email) = ?
   UNION
   SELECT email FROM t_cliente WHERE TRIM(email) = ?"
);
$stmt->bind_param("ss", $email, $email);
$stmt->execute();
$stmt->store_result();
$existe = $stmt->num_rows > 0;
$stmt->close();

// retorno em json se ja existir
if ($existe) {
  echo json_encode(["sucesso" => false, "mensagem" => "E-mail já cadastrado."], JSON_UNESCAPED_UNICODE);
  exit;
}

$hash = sha1($senha);
//variaveis de controle
$ok = false;
$okCliente = false;
$okUsuario = false;

// Insere em t_usuario
$stmt = $conn->prepare("INSERT INTO t_usuario (email, senha, tipo, idestabelecimento, status) VALUES (?, ?, 2, 1, 'INATIVO' )");
$stmt->bind_param("ss", $email, $hash);
$okUsuario = $stmt->execute();
$idUsuario = $conn->insert_id; // id gerado em t_usuario
$stmt->close();

// retorno em json se email ja existir na base
if ($existe) {
  echo json_encode(["sucesso" => false, "mensagem" => "E-mail já cadastrado."], JSON_UNESCAPED_UNICODE);
  exit;
}

// Insere em t_cliente
if ($okUsuario) {
  $stmt = $conn->prepare("INSERT INTO t_cliente (idusuario, nome, email, cel, foto) VALUES (?, ?, ?, '', '')");
  $stmt->bind_param("iss", $idUsuario, $nome, $email);
  $okCliente = $stmt->execute();
  $stmt->close();
}

// Insere Token temporario
$tokenHash = "";
if ($okCliente) {
  $tokenHash = sha1(random_bytes(32)); // 64 caracteres hexadecimais aleatórios
  $hoje = date('d/m/Y H:i:s');
  $stmt = $conn->prepare("INSERT INTO t_token (idusuario, token, dttoken, dtativacao, ativo) VALUES (?, ?, ?, '', 'NAO')");
  $stmt->bind_param("iss", $idUsuario, $tokenHash, $hoje);
  $ok = $stmt->execute();
  $stmt->close();
}



//===== ENVIA EMAIL COM TOKEN DESENV ====
if ($okCliente && $idUsuario > 0) {

  $config = require __DIR__ . '/config/config.smtp.php';

  ini_set('SMTP', $config['smtp_host']);
  ini_set('smtp_port', $config['smtp_port']);
  ini_set('sendmail_from', $config['de']);

  $link = "http://localhost/loyal/validar-token.php?tkn=" . $tokenHash;
  $assunto = "Bem vindo ao MyMenu";
  $body = "
    <h2>Bem-vindo ao lOYAL!</h2>
    <p>Para concluir o seu cadastro, clique no botão abaixo para validar o seu e-mail.</p>
    <p><a href='$link'>Validar</a></p>
  ";

  $headers  = "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
  $headers .= "From: {$config['de']}\r\n";

  @mail($email, $assunto, $body, $headers); // Envia
}
//==== ENVIA EMAIL COM TOKEN ====

echo json_encode([
  "sucesso"  => $ok,
  "mensagem" => $ok ? "Cliente cadastrado com sucesso!" : "Erro ao cadastrar."
], JSON_UNESCAPED_UNICODE);
exit;
