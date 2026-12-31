<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css" />
  <link rel="stylesheet" href="./assets/css/layout.css" />
  <script src="./assets/js/login.js"></script>
  <title>Loyal</title>
  <?php
  // Pega codigo base64 do estabelecimento
  require_once __DIR__ . '/entidade-rotas.php';

  @$aut = $_GET['aut'];
  @$cadastro = $_GET['cadastro'];
  if ((!empty($aut)) && ($aut == 'false')) {
    $msg = "Login ou Senha incorretos.";
  } else {
    $msg = "Erro inesperado.";
  }
  ?>
</head>

<body>
  <div class="content">

    <header>
      <div class="col12 mb">
        <img src="<?php echo $anexoEstabelecimento; ?>" alt="logo" width="<?php echo $tamAnexoEstabelecimento; ?>" class="logoEst" />
      </div>
      <h1 class="mb mt">Login</h1>
    </header>

    <main>
      <form action="auth" method="POST">

        <div class="alertErro" id="alertErro" style="display:none"><?php echo $msg; ?> <span onclick="fecharAlerta();">&#10006;</span></div>
        <?php
        @$aut = $_GET['aut'];
        if ($aut == 'false' || $aut == 'erro') {
          echo "<script>";
          echo "document.getElementById('alertErro').style.display='flex';";
          echo "</script>";
        }
        if ($cadastro == 'true') {
          echo "<script>";
          echo "document.getElementById('alertErro').style.display='flex';";
          echo "</script>";
        }
        ?>
        <div class="col12 mb">
          <label for="email">E-mail</label>
          <input type="email" id="email" required name="email" class="input" />
        </div>
        <div class="col12 mb">
          <label for="senha">Senha</label>
          <img src="./assets/img/icon-senha-off.png" class="icon-pass" id="icon-pass" onclick="mostrarEscondeSenha()" alt="iconeSenhaOff" />
          <input type="password" id="senha" required name="senha" class="input" />
          <input type="hidden" id="entidade" required name="entidade" value="<?php echo  $param_url; ?>" class="input" />
        </div>
        <div class="col12 mb">
          <input class="button" type="submit" name="btnLogin" value="ENTRAR" />
        </div>
      </form>
    </main>

    <h5 style="text-align: center;" class="mb"><a href="recuperar-senha" class="a-primay">Recuperar senha</a></h5>

    <h5 style="text-align: center;"><a href="cadastro" class="a-primay">Criar Conta</a></h5>

  </div>
</body>

</html>