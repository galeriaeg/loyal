async function removerFotoCliente() {
  const fotocliente = document.getElementById("foto").value;

  if (!confirm("Deseja remover sua foto?")) return;

  const fd = new FormData();
  fd.append("foto", fotocliente);

  const resp = await fetch("/loyal/app/cliente/dao/removerfoto.dao.php", {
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
