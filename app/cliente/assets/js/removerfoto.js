async function removerFotoCliente(foto) {
  if (!confirm("Deseja remover sua foto?")) return;

  const fd = new FormData();
  fd.append("foto", foto);

  const resp = await fetch("/loyal/app/cliente/dao/removerfoto.php", {
    method: "POST",
    body: fd,
  });
  const data = await resp.json();

  if (data.sucesso) {
    alert("Foto removida com sucesso.");
    location.reload(); // atualiza a tela depois que o usuário fecha o alerta
  } else {
    alert("Não foi possível remover a foto.");
  }
}
