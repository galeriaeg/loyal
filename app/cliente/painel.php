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
  <script src="app/cliente/assets/js/cliente.js"></script>
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop mb">
      <h4><?= htmlspecialchars($estab['estabelecimento']) ?></h4>
      <img src="app/cliente/assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
      <div id="menu-modal" style="display: none;" class="modalmenu">
        <a href="/loyal/perfil" class="a-primary">Perfil</a><br />
        <a href="/loyal/logout" class="a-primary">Sair</a>
      </div>
    </header>

    <main class="colmain">

      <div class="col12 mb">
        <div class="box-id-user">ID:<?= $cliente['id'] ?></div>
        <?php
        $srcFoto = !empty($cliente['foto'])
          ? 'app/cliente/files/' . htmlspecialchars($cliente['foto'], ENT_QUOTES, 'UTF-8')
          : 'app/cliente//assets/img/no-user.png';
        ?>
        <img src="<?= $srcFoto ?>" class="img-user" alt="usuario" />
      </div>

      <!-- CLIENTE -->
      <section class="col12 mb">
        <div class="card">
          <h5><strong class="">Cliente:</strong></h5>
          <div class="mt-p">
            <?= htmlspecialchars($cliente['nome']) ?><br />
            <?= htmlspecialchars($cliente['email']) ?><br />
            <?= htmlspecialchars($cliente['cel']) ?>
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
            if (!$cartao) {
              echo  "Você não possui um cartão de fidelidade.";
              exit();
            }
            ?>
            <span class="tag-status"><?= htmlspecialchars($cartao['status']) ?></span>
            <span class="tag-id-card">Nº: <?= htmlspecialchars($cartao['numcartao']) ?></span>
            <br />
            Início: <?= htmlspecialchars($cartao['dtinicio']) ?><br />
            Fim: <?= htmlspecialchars($cartao['dtfim']) ?>
            <div id="container" class="grid-container mt-p">
              <?php
              $i = 1;
              while ($i <= ($cartao['metaconsumo'])) {
                echo "<div class='item-box'>$i</div>";
                $i++;
              }
              ?>
            </div>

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
  <?php $conn->close(); ?>
</body>

</html>