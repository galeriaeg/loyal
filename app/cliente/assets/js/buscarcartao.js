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
    document.getElementById("blocoSemCartao").remove();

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

  const consumosPendentes = Array.isArray(data.consumos_pendentes)
    ? data.consumos_pendentes
    : [];

  // Mostra dados na tela
  status.textContent = data.cartao.status;
  num.textContent = data.cartao.numcartao;
  dtinicio.textContent = data.cartao.dtinicio;
  dtfim.textContent = (data.cartao.dtfim || "").trim() || "00/00/0000";

  // Renderiza os dias do cartão
  for (let i = 1; i <= cartao.metaconsumo; i++) {
    const idValidado = consumosValidados[i - 1];
    const idPendente = consumosPendentes[i - 1 - consumosValidados.length];

    if (idValidado) {
      dias.innerHTML += `<div onclick="abreConsumo(${Number(idValidado)}, ${i});" class="item-box validado">${i}</div>`;
    } else if (idPendente) {
      dias.innerHTML += `<div class="item-box pendente">${i}</div>`;
      //dias.innerHTML += `<div onclick="abreConsumo();" class="item-box pendente">${i}</div>`;
    } else {
      dias.innerHTML += `<div class="item-box">${i}</div>`;
      //dias.innerHTML += `<div onclick="solicitarValidacao(${Number(cartao.id)});" class="item-box">${i}</div>`;
    }
  }
}

document.addEventListener("DOMContentLoaded", buscarCartao);

// CONSULTA CONSUMO
function abreConsumo(id, dia) {
  if (!id) return;
  window.location.href = "/loyal/consumo?id=" + id + "&dia=" + dia;
}
/*
function abreConsumo(el) {
  if (!el) return;
  window.location.href = "/loyal/consumo?id=" + el;
}*/

// SOLICITA VALIDAÇÃO DE CONSUMO
function solicitaValidacao(e) {
  solicitarValidacao(e);
}
