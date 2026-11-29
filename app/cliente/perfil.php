<?php
include "../session.php";
$usuarioLogado = $_SESSION["idUsuarioLogado"];

require_once __DIR__ . '/dao/estabelecimento.dao.php';
require_once __DIR__ . '/dao/cartao.dao.php';
require_once __DIR__ . '/dao/cliente.dao.php';

$estab = buscarEstabelecimento($conn, $usuarioLogado);
$cliente = buscarCliente($conn, $usuarioLogado);
$cartao  = $cliente ? buscarCartao($conn, $cliente['id']) : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="app/cliente/assets/css/reset.css" />
  <link rel="stylesheet" href="app/cliente/assets/css/cliente.style.css" />
  <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" />
  <script src="app/cliente/assets/js/cliente.js"></script>
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop mb">
      <h4><?= htmlspecialchars($estab['estabelecimento']) ?></h4>
      <img src="app/cliente/assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
      <div id="menu-modal" style="display: none;" class="modalmenu">
        <a href="/loyal/painel" class="a-primary">Início</a><br />
        <a href="/loyal/perfil" class="a-primary">Perfil</a><br />
        <a href="/loyal/logout" class="a-primary">Sair</a>
      </div>
    </header>

    <main class="colmain">

      <!-- CLIENTE -->
      <section class="col12 mb">
        <div class="card">
          <h5 class="mb"><strong class="">Perfil:</strong></h5>
          <fomr>
            <label for="email">Nome</label>
            <input type="text" class="input mb-p" id="none" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" />
            <label for="email">E-mail</label>
            <input type="text" class="input mb-p" id="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" />
            <label for="email">Celular</label>
            <input type="text" class="input mb-p" name="cel" value="<?= htmlspecialchars($cliente['cel']) ?>" />
            <label for="email">Foto</label>
            <input type="file" id="anexo" class="input" name="anexo" accept="image/*" onchange="mostrarPreview(this, 'preview')" />
            <img id="preview" alt="anexo" style="display: none; max-width: 200px;" />
          </fomr>
        </div>
      </section>

      <div class="col12 mt">
        <input class="button" type="submit" value="Salvar" />
      </div>

    </main>


  </div>
  <?php $conn->close(); ?>
</body>

</html>