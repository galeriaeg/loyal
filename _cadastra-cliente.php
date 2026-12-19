
<?php

ob_start();

ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/conexao.php';


register_shutdown_function(function () {

  $erro = error_get_last();

  if ($erro !== null && in_array($erro['type'], [
    E_ERROR,
    E_PARSE,
    E_CORE_ERROR,
    E_COMPILE_ERROR
  ])) {

    while (ob_get_level()) {
      ob_end_clean();
    }

    http_response_code(500);

    echo json_encode([
      "sucesso" => false,
      "mensagem" => "Erro PHP: " . $erro['message'],
      "arquivo" => basename($erro['file']),
      "linha" => $erro['line']
    ], JSON_UNESCAPED_UNICODE);
  }
});


$nome  = mb_strtoupper(trim($_POST["nome"] ?? ""), "UTF-8");
$email = mb_strtolower(trim($_POST["email"] ?? ""), "UTF-8");
$senha = $_POST["senha"] ?? "";

// Valida os dados
if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode([
    "sucesso" => false,
    "mensagem" => "Dados inválidos."
  ], JSON_UNESCAPED_UNICODE);
  exit;
}

// Valida senha
if (mb_strlen($senha, "UTF-8") < 8) {
  echo json_encode([
    "sucesso" => false,
    "mensagem" => "A senha deve ter no mínimo 8 caracteres."
  ], JSON_UNESCAPED_UNICODE);
  exit;
}

try {

  // Inicia transação
  $conn->begin_transaction();

  // Verifica se e-mail já existe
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

  if ($existe) {
    $conn->rollback();

    echo json_encode([
      "sucesso" => false,
      "mensagem" => "E-mail já cadastrado."
    ], JSON_UNESCAPED_UNICODE);
    exit;
  }

  // Cadastra usuário
  $hash = sha1($senha);

  $stmt = $conn->prepare(
    "INSERT INTO t_usuario
        (email, senha, tipo, idestabelecimento, status)
        VALUES (?, ?, 2, 1, 'INATIVO')"
  );

  $stmt->bind_param("ss", $email, $hash);
  $stmt->execute();

  $idUsuario = $conn->insert_id;
  $stmt->close();

  error_log("CADASTRO USUARIO OK - ID: " . $idUsuario); //usuario

  // Cadastra cliente
  $stmt = $conn->prepare(
    "INSERT INTO t_cliente (idusuario, nome, email, cel, foto)
         VALUES (?, ?, ?, '', '')"
  );

  $stmt->bind_param("iss", $idUsuario, $nome, $email);
  $stmt->execute();
  $stmt->close();

  error_log("CADASTRO CLIENTE OK"); // cliente

  // Gera token
  $tokenHash = sha1(random_bytes(32));
  $hoje = date("d/m/Y H:i:s");

  // Cadastra token
  $stmt = $conn->prepare(
    "INSERT INTO t_token
        (idusuario, token, dttoken, dtativacao, ativo)
        VALUES (?, ?, ?, '', 'NAO')"
  );

  $stmt->bind_param("iss", $idUsuario, $tokenHash, $hoje);
  $stmt->execute();
  $stmt->close();

  error_log("CADASTRO TOKEN OK"); // token

  // Confirma cadastro
  $conn->commit();
} catch (Throwable $e) {

  $conn->rollback();

  error_log("ERRO CADASTRO: " . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    "sucesso" => false,
    "mensagem" => "Erro: " . $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);

  exit;
}

// Envia e-mail
$config = require __DIR__ . '/config/config.smtp.php';

$link = "http://localhost/loyal/validar-token.php?tkn=" . urlencode($tokenHash);

$assunto = "Bem vindo ao MyMenu";

$body = "
    <h2>Bem-vindo ao LOYAL!</h2>
    <p>Para concluir o seu cadastro, clique no botão abaixo para validar seu e-mail.</p>
    <p><a href='" . htmlspecialchars($link, ENT_QUOTES, "UTF-8") . "'>Validar</a></p>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: {$config['de']}\r\n";

@mail($email, $assunto, $body, $headers);

// Retorno
echo json_encode([
  "sucesso" => true,
  "mensagem" => "Cliente cadastrado com sucesso!"
], JSON_UNESCAPED_UNICODE);

exit;
