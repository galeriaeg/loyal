<?php
require_once __DIR__ . '/config/conexao.php';

$token = trim($_GET['tkn'] ?? '');

// Valida formato do token
if (!preg_match('/^[a-f0-9]{40}$/', $token)) {
  exit;
}

$stmt = $conn->prepare("SELECT idusuario, token FROM t_token WHERE token = ? AND ativo = 'NAO' LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->bind_result($idUsuario, $tokenBanco);
$stmt->fetch();
$stmt->close();

$hoje = date('d/m/Y H:i:s');

if ($tokenBanco && hash_equals($tokenBanco, $token)) {
  // Ativa usuario
  $sql = "UPDATE t_usuario SET status='ATIVO' WHERE id = '$idUsuario'";
  $update = mysqli_query($conn, $sql);
  // Apaga Token
  $sql = "UPDATE t_token SET ativo='SIM', dtativacao='$hoje' WHERE idusuario = '$idUsuario'";
  $update = mysqli_query($conn, $sql);
  //$sql = "DELETE FROM t_token WHERE idusuario='$idUsuario'";
  //$qry = mysqli_query($conn, $sql);
  $sucesso = 'true';
} else {
  $sucesso = 'false';
}
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css" />
  <link rel="stylesheet" href="./assets/css/layout.css" />
  <title>Loyal</title>
  <?php
  require_once 'session.php';

  // Pega dados da sessão
  $idEstabelecimento        = $_SESSION['idEstabelecimento'] ?? null;
  $anexoEstabelecimento     = $_SESSION['anexoEstabelecimento'] ?? null;
  $tamAnexoEstabelecimento = $_SESSION['tamAnexoEstabelecimento'] ?? null;
  $paramUrl = $_SESSION['paramUrl'] ?? null;

  if (!$idEstabelecimento) {
    exit("Estabelecimento não encontrado na sessão.");
  }
  ?>
</head>

<body>

  <div class="content">
    <header>
      <div class="col12 mb"><img src="<?php echo $anexoEstabelecimento; ?>" alt="logo" width="<?php echo $tamAnexoEstabelecimento; ?>" class="logoEst" /></div>
      <h1 class="mb mt">Validar Email</h1><br />
    </header>
    <main>

      <div id="alerta">
        <div id="textoAlerta">Email validado com sucesso.</div>
      </div>
      <script>
        const alert = document.getElementById("alerta");
        const text = document.getElementById("textoAlerta");

        const sucesso = true;
        if (<?php echo $sucesso ?> == sucesso) {
          alert.className = "alertSucess";
          text.innerHTML = "&#10004; E-mail validado com sucesso.";
          console.log('true');

        } else {
          alert.className = "alertErro";
          text.innerHTML = "&#128938; Token inválido ou já utilizado.";
          console.log('false');

        }
      </script>

    </main>
    <h5 style="text-align: center;"><a href="home?p=<?php echo $paramUrl; ?>" class="a-primay">Fazer Login</a></h5>

  </div>

</body>

</html>