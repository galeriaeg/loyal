//==== BUSCAR CLIENTE ====
async function buscarCliente() {
  const resp = await fetch("/loyal/app/cliente/dao/buscarcliente.dao.php");
  const data = await resp.json();

  if (!data.sucesso) {
    alert("Cliente não encontrado.");
    return null;
  }
  return data.cliente;
}

//==== EXIBE CLIENTE NO PAINEL ====
async function exibeClienteEmPainel() {
  const cliente = await buscarCliente();
  if (!cliente) return;

  const setText = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val ?? "";
  };

  setText("idcliente", cliente.id);
  setText("nomecliente", cliente.nome);
  setText("emailcliente", cliente.email);
  setText("celcliente", cliente.cel);

  const img = document.getElementById("fotocliente");
  if (!img) return;
  const foto = (cliente?.foto || "").trim();
  img.src = foto
    ? `app/cliente/files/${foto}?t=${Date.now()}`
    : "app/cliente/assets/img/no-user.png";
}

//==== EXIBE PERFIL DO CLIENTE ====
function exibeClienteEmPerfil(cliente) {
  if (!cliente) return;

  const setVal = (selector, val) => {
    const el = document.querySelector(selector);
    if (el) el.value = val ?? "";
  };

  setVal('[name="id"]', cliente.id);
  setVal('[name="nome"]', cliente.nome);
  setVal('[name="email"]', cliente.email);
  setVal('[name="cel"]', cliente.cel);
  setVal('[name="foto"]', cliente.foto);

  const img = document.getElementById("anexobd");
  const box = document.getElementById("bloco-foto-bd");
  const inputanexo = document.getElementById("anexo");
  const foto = (cliente.foto || "").trim();

  if (img) {
    img.src = foto
      ? `app/cliente/files/${foto}?t=${Date.now()}`
      : "app/cliente/assets/img/no-user.png";
  }

  if (foto) {
    if (box) {
      box.style.display = "flex";
      box.style.alignItems = "flex-start";
    }
    inputanexo?.remove();
  } else {
    box?.remove();
  }
}
