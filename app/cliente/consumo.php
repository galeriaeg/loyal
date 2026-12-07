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
        <a href="/loyal/painel" class="a-primary">Início</a><br />
        <a href="/loyal/perfil" class="a-primary">Perfil</a><br />
        <a href="/loyal/logout" class="a-primary">Sair</a>
      </div>
    </header>

    <main class="colmain">

      <section class="col12 mb">
        <span class="box-dia" id="diaconsumo"></span>
      </section>

      <!-- CONSUMO -->
      <section class="col12 mb">
        <div class="card">
          <h5><strong class="">Consumo:</strong></h5>
          <div class="mt-p">
            <span class="label">Data:</span> <span id="dtconsumo"></span><br />
            <span class="label">Hora:</span> <span id="hrconsumo"></span><br />
            <span class="label">Tipo:</span> <span id="tipoconsumo"></span><br />
            <span class="label">Status:</span> <span id="statusconsumo"></span>
          </div>
        </div>
      </section>

      <!-- VALIDAÇÃO -->
      <section class="col12">
        <div class="card">
          <h5><strong>Validação:</strong></h5>
          <div class="mt-p">
            <span class="label">Data:</span> <span id="dtvalidacao"></span><br />
            <span class="label">Hora:</span> <span id="hrvalidacao"></span><br />
            <span class="label">Validador:</span> <span id="nomevalidador"></span>
          </div>
        </div>
      </section>

      <div class="col12 mt">
        <input class="button" type="submit" onclick="voltar();" value="Voltar" />
      </div>

    </main>
  </div>

  <script src="app/cliente/assets/js/buscarestabelecimento.js"></script>
  <script src="app/cliente/assets/js/buscarconsumo.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      exibeConsumo();
    });
  </script>
</body>

</html>