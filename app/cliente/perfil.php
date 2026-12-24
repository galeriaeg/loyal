<?php
include "../session.php";
$usuarioLogado = $_SESSION["idUsuarioLogado"];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css" />
  <link rel="stylesheet" href="./assets/css/cliente.style.css" />
  <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" />
  <script src="./assets/js/cliente.js"></script>
  <script src="./assets/js/salvarcliente.js"></script>
  <script src="./assets/js/removerfoto.js"></script>
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop">
      <h4 id="estab-nome"></h4>
      <img src="./assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
    </header>

    <nav id="menu-modal" style="display: none;" class="modalmenu"></nav>
    <script>
      fetch("./components/menu.php")
        .then(r => r.text())
        .then(html => {
          document.getElementById("menu-modal").innerHTML = html;
        });
    </script>


    <main class="colmain">

      <!-- CLIENTE -->
      <form action="" id="form-cliente" method="POST" enctype="multipart/form-data">

        <section class="col12 mb mt">
          <div class="card">

            <h5 class="mb"><strong class="">Perfil:</strong></h5>

            <label for="nome">Nome</label>
            <input type="text" required class="input mb-p" id="nome" name="nome" value="" />

            <label for="email">E-mail</label>
            <input type="email" required disabled readonly class="input mb-p" id="email" name="email" value="" />

            <label for="cel">Celular</label>
            <input type="text" id="cel" required class="input mb-p" maxlength="12" onkeyup="addMaskTel(this)" placeholder="00-000000000" name="cel" value="" />

            <!-- label for="anexo">Foto</label>
            <div id="area-foto" required class="area-foto">

              <div id="bloco-foto-bd" class="bloco-foto-bd">
                <img src="" alt="anexobd" id="anexobd" class="imganexo" />
                <button type="button" class="button-p" id="btn-remover-foto" onclick="removerFotoCliente()">&#128938; Remover</button>
              </div>

              <input type="file" id="anexo" class="input" name="anexopre" accept="image/*" onchange="iniciarCrop(this, 'preview')" />
              <button type="button" class="button-p mt-p" id="btn-cortar" onclick="aplicarCrop('anexo', 'preview')" style="display: none;">&#9984; Cortar Imagem</button>
              <button type="button" class="button-p mt-p" id="btn-reset" onclick="resetarAnexo('anexo', 'preview')" style="display: none;">Limpar</button>
              <div class="mt-p" style="background-color: #eee;">
                <img id="preview" style="display: none; margin: 0 auto; max-width: 200px;" />
              </div>

            </div>
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="foto" id="foto" value="" /-->

          </div>


          <div class="card mt">

            <h5 class="mb"><strong class="">Anexo:</strong></h5>
            <label for="anexo">Foto</label>
            <div id="area-foto" required class="area-foto">

              <div id="bloco-foto-bd" class="bloco-foto-bd">
                <img src="" alt="anexobd" id="anexobd" class="imganexo" />
                <button type="button" class="button-p flex" id="btn-remover-foto" onclick="removerFotoCliente()">
                  <img src="./assets/img/icon-excluir.webp" alt="icone excluir" style="margin-right:5px;" />
                  Remover
                </button>
              </div>

              <input type="file" id="anexo" class="input" name="anexopre" accept="image/*" onchange="iniciarCrop(this, 'preview')" />
              <button type="button" class="button-p mt-p" id="btn-cortar" onclick="aplicarCrop('anexo', 'preview')" style="display: none;">&#9984; Cortar Imagem</button>
              <button type="button" class="button-p mt-p" id="btn-reset" onclick="resetarAnexo('anexo', 'preview')" style="display: none;">Limpar</button>
              <div class="mt-p" style="background-color: #eee;">
                <img id="preview" style="display: none; margin: 0 auto; max-width: 200px;" />
              </div>

            </div>
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="foto" id="foto" value="" />

          </div>


        </section>

        <div class="col12 mt">
          <input class="button mb" type="submit" value="Salvar" />
          <button type="button" class="buttonSec" onclick="mudarsenhaVoltar();">
            <img src="./assets/img/icon-back.webp" class="icon-back" alt="back" /> Voltar
          </button>
        </div>

      </form>
    </main>
  </div>

  <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>
  <script src="./assets/js/buscarestabelecimento.js"></script>
  <script src="./assets/js/buscarcliente.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const cliente = await buscarCliente();
      exibeClienteEmPerfil(cliente);
      UpCase();
    });
  </script>
</body>

</html>