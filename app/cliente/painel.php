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
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop mb">
      <h4 id="estab-nome"></h4>
      <img src="app/cliente/assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
      <div id="menu-modal" style="display: none;" class="modalmenu">
        <a href="/loyal/perfil" class="a-primary">Perfil</a><br />
        <a href="/loyal/logout" class="a-primary">Sair</a>
      </div>
    </header>

    <main class="colmain">

      <div class="col12 mb">
        <div class="box-id-user">ID: <span id="idcliente"></span></div>
        <img src="" class="img-user" id="fotocliente" alt="usuario" />
      </div>

      <!-- CLIENTE -->
      <section class="col12 mb">
        <div class="card">
          <h5><strong class="">Cliente:</strong></h5>
          <div class="mt-p">
            <span id="nomecliente"></span><br />
            <span id="emailcliente"></span><br />
            <span id="celcliente"></span>
          </div>
        </div>
      </section>

      <!-- CARD CARTÃO -->
      <section class="col12">
        <div class="card" onclick="expandirCartao();" style="cursor:pointer;">
          <div style="cursor:pointer;display: flex; align-items: center;justify-content: space-between;">
            <h5><strong>Cartão fidelidade:</strong></h5>
            <img src="app/cliente/assets/img/seta.svg" alt="seta" id="icon" class="icon-arrow" />
          </div>

          <!-- dias -->
          <div style="display:none" id="details" class="mt">
            <?php
            // Bloquei se não existir cartao
            /*if (!$cartao) {
              echo  "Você não possui um cartão de fidelidade.";
              exit();
            }*/
            ?>
            <span class="tag-status"><span id="statuscartao"></span></span>
            <span class="tag-id-card">Nº: <span id="numcartao"></span></span>
            <br />
            Início: <span id="dtinicio"></span><br />
            Fim: <span id="dtfim"></span>

            <div id="alertacartao" class="alertErro"></div>

            <div id="diascartao" class="grid-container mt-p"></div>

          </div>
        </div>
      </section>

      <!-- CARD PREMIO -->
      <section class="col12 mt" style="display: none;">
        <div class="card-premio">
          <img src="app/cliente/assets/img/icon-premio.png" class="icon-premio" alt="premio" />
          PRÊMIO ADQUIRIDO
          <img src="app/cliente/assets/img/icon-premio.png" style="transform: scaleX(-1);" class="icon-premio" alt="premio" />
        </div>
      </section>

      <div class="col12 mt">
        <input class="button" type="submit" value="Solicitar Validação" />
      </div>

    </main>


  </div>

  <script src="app/cliente/assets/js/buscarestabelecimento.js"></script>
  <script src="app/cliente/assets/js/buscarcliente.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const cliente = await buscarCliente();
      exibeClienteEmPainel(cliente);
    });
  </script>
  <script src="/loyal/app/cliente/assets/js/buscarcartao.js"></script>
</body>

</html>