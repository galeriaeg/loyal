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
  <script src="./assets/js/cliente.js"></script>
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

      <section class="col12 mb mt flex">
        <span class="box-dia" id="diaconsumo"></span>
        <img src="./assets/img/icon-consumo-ok.png" alt="icone consumo" class="ml" />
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
        <button type="button" onclick="consumoVoltar();" class="buttonSec" onclick="mudarsenhaVoltar();">
          <img src="./assets/img/icon-back.webp" class="icon-back" alt="back" /> Voltar
        </button>
      </div>

    </main>
  </div>

  <script src="./assets/js/buscarestabelecimento.js"></script>
  <script src="./assets/js/buscarconsumo.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      exibeConsumo();
    });
  </script>
</body>

</html>