async function buscarCartao() {
  const resp = await fetch("/loyal/app/cliente/dao/buscarcartao.dao.php");
  const data = await resp.json();

  console.log("data completo:", data);
  console.log("consumos_validados:", data.consumos_validados);

  // Captura os elementos html
  const status = document.getElementById("statuscartao");
  const num = document.getElementById("numcartao");
  const dtinicio = document.getElementById("dtinicio");
  const dtfim = document.getElementById("dtfim");
  const icone =
    "<img src='app/cliente/assets/img/icon-aleta.png' alt='alert' style='margin-right:5px' />";

  const dias = document.getElementById("diascartao");
  dias.innerHTML = "";

  if (!data.sucesso) {
    status.textContent = "Sem cartão";
    num.textContent = "-";
    document.getElementById("alertacartao").innerHTML =
      icone + " Você não possui cartão fidelidade";
    return;
  } else {
    document.getElementById("alertacartao")?.remove();
  }
  const cartao = data.cartao;
  const consumosValidados = Array.isArray(data.consumos_validados)
    ? data.consumos_validados
    : [];

  // Mostra dados na tela
  status.textContent = data.cartao.status;
  num.textContent = data.cartao.numcartao;
  dtinicio.textContent = data.cartao.dtinicio;
  dtfim.textContent = (data.cartao.dtfim || "").trim() || "00/00/0000";

  // Renderiza os dias do cartão
  for (let i = 1; i <= cartao.metaconsumo; i++) {
    const idConsumo = consumosValidados[i - 1];
    if (idConsumo) {
      dias.innerHTML += `<div onclick="abreConsumo(${Number(idConsumo)});" class="item-box validado">${i}</div>`;
    } else {
      dias.innerHTML += `<div onclick="solicitaValidacao();" class="item-box">${i}</div>`;
    }
  }
}

document.addEventListener("DOMContentLoaded", buscarCartao);

// CONSULTA CONSUMO
function abreConsumo(el) {
  if (!el) return;
  window.location.href = "consumo?id=" + el;
}

// SOLICITA VALIDAÇÃO DE CONSUMO
function solicitaValidacao(el) {
  if (!el) return;
  window.location.href = "consumo?id=" + el;
}
