async function carregarEstabelecimento() {
  const resp = await fetch("./dao/buscarestabelecimento.dao.php");
  const data = await resp.json();

  if (!data.sucesso) {
    alert("Estab não encontrado.");
    return null;
  }

  document.getElementById("estab-nome").textContent =
    data.estabelecimento.nome ?? "sem nome";
}
document.addEventListener("DOMContentLoaded", carregarEstabelecimento);
