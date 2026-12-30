<?php
session_start();
require_once dirname(__DIR__, 3) . '/config/conexao.php';

$id    = (int) ($_SESSION['idUsuarioLogado'] ?? 0);
$nome  = trim($_POST['nome'] ?? '');
//$email = trim($_POST['email'] ?? '');
$cel   = trim($_POST['cel'] ?? '');
$arq   = $_FILES['anexopre'] ?? null;
$foto  = null;

if ($id <= 0 || $nome === '') {
  echo json_encode(['sucesso' => false, 'mensagem' => 'Informe o nome-.']);
  exit();
}

// Upload opcional
if ($arq && $arq['error'] !== UPLOAD_ERR_NO_FILE) {
  $mime = $arq['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($arq['tmp_name']) : '';
  $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;

  if (!$ext || $arq['size'] > 3 * 1024 * 1024) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Imagem inválida ou maior que 3 MB.']);
    exit();
  }

  // FORMATAR NOME DO ANEXO
  $foto = 'u-' . $id . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
  move_uploaded_file($arq['tmp_name'], __DIR__ . '/../files/' . $foto);
}

// COALESCE: sem foto nova, mantém a atual
$stmt = mysqli_prepare($conn, "UPDATE t_cliente SET nome = ?, cel = ?, foto = COALESCE(?, foto) WHERE idusuario = ?");
mysqli_stmt_bind_param($stmt, "sssi", $nome, $cel, $foto, $id);
$ok = mysqli_stmt_execute($stmt);

// se atualizou t_cliente, atualiza o email em t_usuario
/*if ($ok) {
  $stmtUsuario = mysqli_prepare($conn, "UPDATE t_usuario SET email = ? WHERE id = ?");
  mysqli_stmt_bind_param($stmtUsuario, "si", $email, $id);
  $ok = mysqli_stmt_execute($stmtUsuario);
  mysqli_stmt_close($stmtUsuario);
}*/


echo json_encode(['sucesso' => $ok, 'foto' => $foto]);
