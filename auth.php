<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

// Só aceita envio do formulário
if (!isset($_POST['btnLogin'])) {
  header("Location: index.php");
  exit();
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$entidadeHash = $_POST['entidade'] ?? '';

$entidade = base64_decode($entidadeHash);
$idEstabelecimento = explode('-', $entidade)[0]; // Pega ID do estabelecimento


if ($email === '' || $senha === '') {
  header("Location: index.php?aut=false");
  exit();
}

// Busca o usuário pelo e-mail e estabelecimento
$sql = "SELECT tu.id, tu.email, tu.senha, tu.tipo, tu.idestabelecimento, tc.nome
        FROM t_usuario tu
        INNER JOIN t_cliente tc ON tc.idusuario = tu.id
        AND tu.idestabelecimento = ?
        WHERE tu.email = ?
          AND tu.tipo = 2
          AND tu.status = 'ATIVO'
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "is", $idEstabelecimento, $email);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$quantidade = mysqli_num_rows($resultado);
$user = mysqli_fetch_assoc($resultado);

echo "Qtde: " . $quantidade . "<br />";

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Senha do banco
echo $hashBanco = $user['senha'] ?? '';
echo "<br />";
echo $hashForm = sha1($senha);

//exit;

// compara as senhas
if ($user && hash_equals($hashBanco, $hashForm)) {
  session_regenerate_id(true);

  $_SESSION["idUsuarioLogado"]   = $user['id'];
  $_SESSION["nomeUsuarioLogado"] = $user['nome'];
  $_SESSION["tipoUsuarioLogado"] = $user['tipo'];
  $_SESSION["idEstabelecimento"] = $user['estabelecimento'];
  $_SESSION["hashEstabelecimento"] =   $entidadeHash;



  if ($_SESSION["tipoUsuarioLogado"] == 2) {
    header("Location: ./app/cliente/painel");
    exit();
  }
  if ($_SESSION["tipoUsuarioLogado"] == 1) {
    header("Location: app/estabelecimento/painel");
    exit();
  }

  header("Location: home?aut=false");
  exit();
} else {
  header("Location: home?p=" . $entidadeHash . "&aut=false");
  exit();
}
