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
      <h1 class="mb mt">Cadastro</h1><br />
    </header>
    <main>

      <form action="" id="formCadastro" method="POST">
        <div class="col12 mb">
          <label for="nome">Nome</label>
          <input type="text" id="nome" required name="nome" class="input" />
        </div>
        <div class="col12 mb">
          <label for="email">E-mail</label>
          <input type="email" id="email" required name="email" class="input" />
        </div>
        <div class="col12 mb">
          <label for="senha">Senha</label>
          <img src="./assets/img/icon-senha-off.png" class="icon-pass" id="icon-pass" onclick="mostrarEscondeSenha()" alt="iconeSenhaOff" />
          <input type="password" id="senha" required name="senha" class="input" />
          <input type="hidden" id="paramUrl" required name="paramUrl" value="<?php echo  $paramUrl; ?>" class="input" />
        </div>
        <div class="col12 mb"><input class="button" type="submit" id="botao" value="ENVIAR" /></div>
      </form>

    </main>
    <h5 style="text-align: center;"><a href="home?p=<?php echo $paramUrl; ?>" class="a-primay">Fazer Login</a></h5>

  </div>
  <script src="./assets/js/cadastro.js"></script>
</body>

</html>