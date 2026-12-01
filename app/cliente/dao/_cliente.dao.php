<?php
//Inclui a conexão com o banco
require_once dirname(__DIR__, 2) . '../../config/conexao.php';

//==== Buscar cliente ====
/*
function buscarCliente(mysqli $conn, int $idCliente): ?array
{
  $sql = "SELECT * FROM t_cliente WHERE id = ? LIMIT 1";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "i", $idCliente);
  mysqli_stmt_execute($stmt);
  $clienteDados = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  mysqli_stmt_close($stmt);

  return $clienteDados ?: null; // null se não existir
}
*/

//==== Salvar cliente ====
/*
function salvarCliente(mysqli $conn, int $id, string $nome, string $email, string $cel, ?array $arquivoFoto = null, string $pastaDestino = 'app/cliente/assets/img'): bool
{
  $nome = trim($nome);
  $email = trim($email);
  $cel = trim($cel);

  if ($id <= 0 || $nome === '') {
    return false;
  }
  $nomeArquivo = null;
  $temNovaFoto = false;
  if ($arquivoFoto && ($arquivoFoto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if (($arquivoFoto['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
      return false;
    }
    if (($arquivoFoto['size'] ?? 0) > 3 * 1024 * 1024) {
      return false;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($arquivoFoto['tmp_name']);
    $extensoesPermitidas = [
      'image/jpeg' => 'jpg',
      'image/png'  => 'png',
      'image/webp' => 'webp',
    ];
    if (!isset($extensoesPermitidas[$mime])) {
      return false;
    }
    $pasta = rtrim("./files", '/\\');
    if (!is_dir($pasta) && !mkdir($pasta, 0755, true) && !is_dir($pasta)) {
      return false;
    }
    $nomeArquivo = 'u-' . $id . '-' . bin2hex(random_bytes(6)) . '.' . $extensoesPermitidas[$mime];
    $caminhoFinal = $pasta . DIRECTORY_SEPARATOR . $nomeArquivo;
    if (!move_uploaded_file($arquivoFoto['tmp_name'], $caminhoFinal)) {
      return false;
    }
    $temNovaFoto = true;
  }
  if ($temNovaFoto) {
    $sql = "UPDATE t_cliente SET nome = ?, email = ?, cel = ?, foto = ? WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $cel, $nomeArquivo, $id);
  } else {
    $sql = "UPDATE t_cliente SET nome = ?, email = ?, cel = ? WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nome, $email, $cel, $id);
  }

  $ok = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  return $ok;
  reload();
}
*/

//==== Remover Foto ====
/*
function removerFoto(mysqli $conn, int $id): bool
{
  if ($id <= 0) {
    return false;
  }

  $cliente = buscarCliente($conn, $id);
  $fotoAtual = trim((string)($cliente['foto'] ?? ''));

  $stmt = mysqli_prepare($conn, "UPDATE t_clientes SET foto = NULL WHERE id = ?");
  if (!$stmt) {
    return false;
  }

  mysqli_stmt_bind_param($stmt, "i", $id);
  $ok = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  if ($ok && $fotoAtual !== '') {
    $caminho = __DIR__ . '/../files/' . basename($fotoAtual);
    if (is_file($caminho)) {
      @unlink($caminho);
    }
  }

  return (bool)$ok;
}
*/