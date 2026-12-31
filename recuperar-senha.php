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
      <h1 class="mb mt">Recuperar senha</h1><br />
    </header>
    <main>

      <form>
        <div class="col12 mb">
          <label for="email">E-mail</label>
          <input type="email" id="email" required name="email" class="input" />
          <input type="hidden" id="paramUrl" required name="paramUrl" value="<?php echo  $paramUrl; ?>" class="input" />
        </div>
        <div class="col12 mb"><input class="button" type="submit" value="ENVIAR" /></div>
      </form>

    </main>
    <h5 style="text-align: center;"><a href="home?p=<?php echo $paramUrl; ?>" class="a-primay">Fazer Login</a></h5>

  </div>

</body>

</html>