function posSalvarCliente(data) {
  if (!data?.ok && !data?.sucesso) {
    alert(data?.mensagem || "Erro ao salvar..");
    return;
  }

  if (data.foto) {
    const areaFoto = document.getElementById("area-foto");
    if (areaFoto) {
      areaFoto.innerHTML = `<img src="app/cliente/files/${data.foto}?t=${Date.now()}" alt="anexobd" class="imganexo" />`;
    }
  }

  if (data.sucesso) {
    alert("Cliente salvo com sucesso.");
    window.location.href = "./perfil";
  } else if (data.mensagem) {
    alert(data.mensagem);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-cliente");
  if (!form) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    try {
      const resp = await fetch("/loyal/app/cliente/dao/salvarcliente.dao.php", {
        method: "POST",
        body: new FormData(form),
        headers: {
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      const texto = await resp.text();
      const data = JSON.parse(texto);
      posSalvarCliente(data);
    } catch (err) {
      console.error("Erro ao salvar cliente:", err);
      alert("Erro ao salvar.");
    }
  });
});
