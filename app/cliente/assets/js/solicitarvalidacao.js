//==== SOLICITAR VALIDAÇÃO ====
async function solicitarValidacao() {
  const resp = await fetch(
    "/loyal/app/cliente/dao/solicitarvalidacao.dao.php",
    {
      method: "POST",
    },
  );
  const data = await resp.json();

  alert(
    data.sucesso
      ? "Validação solicitada."
      : data.mensagem || "Erro ao solicitar validação.",
  );
  if (data.sucesso) {
    window.location.reload();
  }
  return data.sucesso;
}
