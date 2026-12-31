<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/conexao.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$nome  = mb_strtoupper(trim($_POST["nome"] ?? ""), "UTF-8");
$email = mb_strtolower(trim($_POST["email"] ?? ""), "UTF-8");
$senha = $_POST["senha"] ?? "";
$paramUrl = $_POST["paramUrl"] ?? "";


$param = base64_decode($paramUrl);
$idEstabelecimento = explode('-', $param)[0]; // Pega ID do estabelecimento


if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(["sucesso" => false, "mensagem" => "Dados inválidos."]);
  exit;
}

if (strlen($senha) < 8) {
  echo json_encode(["sucesso" => false, "mensagem" => "A senha deve ter no mínimo 8 caracteres."]);
  exit;
}

try {

  // Verifica e-mail
  $stmt = $conn->prepare(
    "SELECT u.email
     FROM t_usuario u
     WHERE TRIM(u.email) = ?
       AND u.idestabelecimento = ?
       AND EXISTS (
           SELECT 1
           FROM t_cliente c
           WHERE TRIM(c.email) = TRIM(u.email)
       )
     LIMIT 1"
  );


  $stmt->bind_param("si", $email, $idEstabelecimento);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    $stmt->close();
    echo json_encode(["sucesso" => false, "mensagem" => "E-mail já cadastrado."]);
    exit;
  }

  $stmt->close();

  // Inicia transação
  $conn->begin_transaction();

  // Usuário
  $hash = sha1($senha);

  $stmt = $conn->prepare(
    "INSERT INTO t_usuario (email, senha, tipo, idestabelecimento, status)
         VALUES (?, ?, 2, $idEstabelecimento, 'INATIVO')"
  );

  $stmt->bind_param("ss", $email, $hash);
  $stmt->execute();

  $idUsuario = $conn->insert_id;

  // Cliente
  $stmt = $conn->prepare(
    "INSERT INTO t_cliente (idusuario, nome, email, cel, foto)
         VALUES (?, ?, ?, '', '')"
  );

  $stmt->bind_param("iss", $idUsuario, $nome, $email);
  $stmt->execute();

  // Token
  $tokenHash = sha1(random_bytes(32));
  $hoje = date("d/m/Y H:i:s");

  $stmt = $conn->prepare(
    "INSERT INTO t_token (idusuario, token, dttoken, dtativacao, ativo)
         VALUES (?, ?, ?, '', 'NAO')"
  );

  $stmt->bind_param("iss", $idUsuario, $tokenHash, $hoje);
  $stmt->execute();

  $conn->commit();

  // Envia e-mail
  /*
  $config = require __DIR__ . '/config/config.smtp.php';
  $link = "https://taglab.click/validar-token.php?tkn=" . urlencode($tokenHash);
  $assunto = "Bem-vindo ao LOYAL";
  $body = "
        <h2>Bem-vindo ao LOYAL!</h2>
        <p>Para concluir seu cadastro, clique abaixo:</p>
        <p><a href='$link'>Validar e-mail</a></p>
    ";
  $headers  = "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
  $headers .= "From: {$config['de']}\r\n";
  @mail($email, $assunto, $body, $headers);
  */
  // Fim email

  #### envia email desenv #####
  $config = require 'config/config.smtp.php';

  $link = "http://localhost/loyal/validar-token?tkn=" . urlencode($tokenHash) . "&p=" . $paramUrl;
  $assunto = "CADASTRO LOYAL TESTE";
  $body = "
        <h2>Bem-vindo ao LOYAL!</h2>
        <p>Para concluir seu cadastro, clique abaixo:</p>
        <p><a href='$link'>Validar e-mail</a></p>
    ";

  ini_set('SMTP', $config['smtp_host']);
  ini_set('smtp_port', $config['smtp_port']);
  ini_set('sendmail_from', $config['de']);

  $headers  = "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
  $headers .= "From: {$config['de']}\r\n";
  @mail($email, $assunto, $body, $headers);

  #### desenv #####



  echo json_encode([
    "sucesso" => true,
    "mensagem" => "Cliente cadastrado com sucesso!"
  ]);
} catch (Throwable $e) {

  $conn->rollback();

  error_log("Erro no cadastro: " . $e->getMessage());

  echo json_encode([
    "sucesso" => false,
    "mensagem" => "Erro ao cadastrar."
  ]);
}

exit;
