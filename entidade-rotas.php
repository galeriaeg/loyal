<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

//Consulta estabelecimento pelo param_url
$param = trim($_GET['p'] ?? '');

$sql = "SELECT id, nome, anexo, tam_anexo, param_url
        FROM t_estabelecimento
        WHERE param_url = ? AND status = 'ATIVO'
        LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $param);
mysqli_stmt_execute($stmt);
$entidade = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$entidade) {
  exit("Estabelecimento não encontrado.");
} else {
  //echo "Param URL:" . $entidade['param_url'];
  //echo $entidade['id'];
}

$_SESSION['idEstabelecimento']     = (int) $entidade['id'];
$_SESSION['anexoEstabelecimento']    = "app/estabelecimento/files/" . $entidade['anexo'];
$_SESSION['tamAnexoEstabelecimento'] = $entidade['tam_anexo'];
$_SESSION['paramUrl']               = $entidade['param_url'];

$idEstabelecimento        = $_SESSION['idEstabelecimento'];
$anexoEstabelecimento     = $_SESSION['anexoEstabelecimento'];
$tamAnexoEstabelecimento = $_SESSION['tamAnexoEstabelecimento'];
$param_url = $_SESSION['paramUrl'];
$nomeEstabelecimento      = $entidade['nome'];

//echo json_encode($entidade);
