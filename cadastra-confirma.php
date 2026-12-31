<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css" />
  <link rel="stylesheet" href="./assets/css/layout.css" />
  <link rel="stylesheet" href="./assets/css/mov.css" />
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
      <h1 class="mb mt">Cadastro Realizado</h1>
    </header>
    <main>

      <div class="mb">
        <img src="./assets/img/mov-checado.png" alt="checado" class="center fade-in" />
      </div>

    </main>
    <h5 style="text-align: center;"><a href="home?p=<?php echo $paramUrl; ?>" class="a-primay">Fazer Login</a></h5>

  </div>
  <script src="./assets/js/cadastro.js"></script>
</body>

</html>