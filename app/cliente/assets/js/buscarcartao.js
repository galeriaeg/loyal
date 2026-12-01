async function buscarCartao() {
  console.log("hi");
  const resp = await fetch("/loyal/app/cliente/dao/buscarcartao.dao.php");
  const data = await resp.json();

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
  }
  const cartao = data.cartao;

  // Mostra dados na tela
  status.textContent = data.cartao.status;
  num.textContent = data.cartao.numcartao;
  dtinicio.textContent = data.cartao.dtinicio;
  dtfim.textContent = (data.cartao.dtfim || "").trim() || "00/00/0000";
  // Renderiza os dias do cartão
  for (let i = 1; i <= cartao.metaconsumo; i++) {
    dias.innerHTML += `<div class="item-box">${i}</div>`;
    //dias.textContent = data.cartao.metaconsumo;
  }
}

document.addEventListener("DOMContentLoaded", buscarCartao);
