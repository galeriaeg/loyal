<?php
include "../session.php";
$usuarioLogado = $_SESSION["idUsuarioLogado"];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="app/cliente/assets/css/reset.css" />
  <link rel="stylesheet" href="app/cliente/assets/css/cliente.style.css" />
  <script src="app/cliente/assets/js/cliente.js"></script>
  <script src="app/cliente/assets/js/salvarsenha.js"></script>
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop">
      <h4 id="estab-nome"></h4>
      <img src="app/cliente/assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
    </header>

    <nav id="menu-modal" style="display: none;" class="modalmenu"></nav>
    <script>
      fetch("app/cliente/components/menu.php")
        .then(r => r.text())
        .then(html => {
          document.getElementById("menu-modal").innerHTML = html;
        });
    </script>

    <main class="colmain">

      <!-- SENHA  -->
      <form action="" id="form-senha" method="POST" enctype="multipart/form-data">

        <section class="col12 mb mt">
          <div class="card">

            <h5 class="mb"><strong class="">Mudar Senha:</strong></h5>

            <label for="senha">Nova senha</label>
            <input type="text" required class="input mb-p" id="senha" name="senha" value="" />

            <label for="senhaNovamente">Repetir Nova senha</label>
            <input type="text" required class="input mb-p" id="senhaNovamente" name="senhaNovamente" value="" />

            <input type="hidden" name="id" id="id" value="" />

          </div>
        </section>

        <div class="col12 mt">
          <input class="button mb" type="submit" value="Salvar" />
          <button type="button" class="buttonSec" onclick="mudarsenhaVoltar();">&#129128; Voltar</button>
        </div>

      </form>
    </main>
  </div>

  <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>
  <script src="app/cliente/assets/js/buscarestabelecimento.js"></script>
  <script src="app/cliente/assets/js/mudarsenha.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const cliente = await buscarCliente();
      exibeClienteEmPerfil(cliente);
    });
  </script>
</body>

</html>