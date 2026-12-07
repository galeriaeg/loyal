//==== BUSCAR CONSUMO ====
async function buscarConsumo() {
  const id = new URLSearchParams(location.search).get("id");
  const dia = new URLSearchParams(location.search).get("dia");

  console.log("dia", dia);

  // Validação: verifica se veio na URL, se é número inteiro e está entre 1 e 31
  const diaNum = Number(dia);
  if (
    !dia ||
    dia.trim() === "" ||
    !Number.isInteger(diaNum) ||
    diaNum < 1 ||
    diaNum > 31
  ) {
    alert("Dia inválido.");
    location.href = "/loyal/painel";
    return null;
  }

  const resp = await fetch(
    "/loyal/app/cliente/dao/buscarconsumo.dao.php?id=" + id,
  );
  const data = await resp.json();
  console.log(data);

  if (!data.sucesso) {
    alert("Consumo não encontrado.");
    location.href = "/loyal/painel";
    return null;
  }

  if (!data.consumo.nomevalidador || data.consumo.status != "VALIDADO") {
    alert("Consumo não validado.");
    location.href = "/loyal/painel";
    return null;
  }

  data.consumo.dia = diaNum;
  return data.consumo;
}

// Função auxiliar
function formataData(v) {
  if (!v) return { data: "", hora: "" };
  const [dt, h] = v.split(" ");
  const [a, m, d] = dt.split("-");
  return { data: `${d}/${m}/${a}`, hora: h ?? "" };
}

//==== EXIBE CONSUMO ====
async function exibeConsumo() {
  // Chama buscarConsumo()
  const consumo = await buscarConsumo();

  if (!consumo) return;

  const setText = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val ?? "";
  };

  const dc = formataData(consumo.dtconsumo);
  const dv = formataData(consumo.dtvalidacao);

  setText("dtconsumo", dc.data);
  setText("hrconsumo", dc.hora);
  setText("dtvalidacao", dv.data);
  setText("hrvalidacao", dv.hora);
  setText("tipoconsumo", consumo.tipo);
  setText("statusconsumo", consumo.status);
  setText("nomevalidador", consumo.nomevalidador);
  setText("diaconsumo", consumo.dia);
  /*
  setText("idconsumo", consumo.id);
  setText("dtconsumo", formataData(consumo.dtconsumo));
  setText("dtvalidacao", formataData(consumo.dtvalidacao));
  setText("tipoconsumo", consumo.tipo);
  setText("statusconsumo", consumo.status);
  */
}
