<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css" />
  <link rel="stylesheet" href="./assets/css/layout.css" />
  <title>Loyal</title>
</head>

<body>
  <div class="content">
    <header>
      <div class="col12 mb"><img src="assets/img/logo.png" alt="logo" class="logoEst" /></div>
      <h1 class="mb mt">Cadastro</h1><br />
    </header>
    <main>

      <form action="cadastra-cliente" id="formCadastro" method="POST">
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
        </div>
        <div class="col12 mb"><input class="button" type="submit" id="botao" value="ENVIAR" /></div>
      </form>

    </main>
    <h5 style="text-align: center;"><a href="login" class="a-primay">Fazer Login</a></h5>

  </div>
  <script src="./assets/js/cadastro.js"></script>
</body>

</html>