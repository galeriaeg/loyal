<?php
include "../session.php";
$usuarioLogado = $_SESSION["idUsuarioLogado"];

//==== Importa as Funções DAO ====
require_once __DIR__ . '/dao/estabelecimento.dao.php';
require_once __DIR__ . '/dao/cartao.dao.php';
require_once __DIR__ . '/dao/cliente.dao.php';

//==== Guarda o retorno de cada Função DAO ====
$estab = buscarEstabelecimento($conn, $usuarioLogado);
$cliente = buscarCliente($conn, $usuarioLogado);
$cartao  = $cliente ? buscarCartao($conn, $cliente['id']) : null;

//==== Pega dados do form para salvar ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id    = (int)($_POST['id'] ?? 0);
  $nome  = (string)($_POST['nome'] ?? '');
  $email = (string)($_POST['email'] ?? '');
  $cel   = (string)($_POST['cel'] ?? '');
  $foto  = $_FILES['anexopre'] ?? null;

  $salvou = salvarCliente($conn, $id, $nome, $email, $cel, $foto);

  if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $foto = $salvou ? (buscarCliente($conn, (int)$_POST['id'])['foto'] ?? null) : null;
    if (ob_get_level()) {
      ob_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $salvou, 'foto' => $foto]);
    exit;
  }
}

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
  <script src="app/cliente/assets/js/removerfoto.js"></script>
  <title>Loyal</title>
</head>

<body>

  <div class="content">

    <header class="coltop mb">
      <h4><?= htmlspecialchars($estab['estabelecimento']) ?></h4>
      <img src="app/cliente/assets/img/btn-bars-mob.png" class="btn-menu" id="btnmenu" onclick="expandirMenu();" alt="btn-menu" />
      <div id="menu-modal" style="display: none;" class="modalmenu">
        <a href="/loyal/painel" class="a-primary">Início</a><br />
        <a href="/loyal/logout" class="a-primary">Sair</a>
      </div>
    </header>

    <main class="colmain">

      <!-- CLIENTE -->
      <form action="" id="form-cliente" method="POST" enctype="multipart/form-data">

        <section class="col12 mb">
          <div class="card">

            <h5 class="mb"><strong class="">Perfil:</strong></h5>

            <label for="nome">Nome</label>
            <input type="text" class="input mb-p" id="nome" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" />
            <label for="email">E-mail</label>
            <input type="text" class="input mb-p" id="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" />
            <label for="cel">Celular</label>
            <input type="text" class="input mb-p" name="cel" value="<?= htmlspecialchars($cliente['cel']) ?>" />

            <label for="anexo">Foto</label>
            <div id="area-foto" class="area-foto">
              <?php $foto = trim((string)($cliente['foto'] ?? '')); ?>
              <?php if ($foto !== ''): ?>
                <img src="app/cliente/files/<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>" alt="anexobd" id="anexobd" class="imganexo" />
                <button type="button" class="button-p mt-p" id="btn-remover-foto" onclick="removerFotoCliente('<?= htmlspecialchars($cliente['foto']) ?>')">Remover</button>
              <?php else: ?>
                <input type="file" id="anexo" class="input" name="anexopre" accept="image/*" onchange="iniciarCrop(this, 'preview')" />
                <button type="button" class="button-p mt-p" id="btn-cortar" onclick="aplicarCrop('anexo', 'preview')" style="display: none;">Cortar Imagem</button>
                <button type="button" class="button-p mt-p" id="btn-reset" onclick="resetarAnexo('anexo', 'preview')" style="display: none;">Limpar</button>
                <div class="mt-p">
                  <img id="preview" style="display: none; margin: 0 auto; max-width: 200px;" />
                </div>
              <?php endif; ?>
            </div>
            <input type="hidden" name="id" value="<?= (int)($cliente['id'] ?? 0) ?>" />

          </div>
        </section>

        <div class="col12 mt">
          <input class="button" type="submit" value="Salvar" />
        </div>
      </form>
    </main>
  </div>

  <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>
  <script>
    // ATUALIZA A TELA APOS SALVAR REGISTRO
    function posSalvarCliente(data) {
      if (!data?.ok) return alert("Erro ao salvar1");
      if (data.foto) {
        document.getElementById("area-foto").innerHTML = `<img src="app/cliente/files/${data.foto}?t=${Date.now()}" alt="anexobd" class="imganexo" />`;
      }
      mostrarAlerta();
    }

    // Escuta o form
    document.getElementById("form-cliente")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      try {
        const res = await fetch("", {
          method: "POST",
          body: new FormData(e.target),
          headers: {
            "X-Requested-With": "XMLHttpRequest"
          }
        });

        const texto = await res.text();
        console.log("Resposta do servidor:", texto);

        posSalvarCliente(JSON.parse(texto));
      } catch (err) {
        console.error("Detalhe do erro:", err);
        alert("Erro ao salvar");
      }
    });
  </script>

  <?php $conn->close(); ?>
</body>

</html>