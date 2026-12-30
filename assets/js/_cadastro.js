document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCadastro");
  if (!form) return;

  const endpoint = "cadastra-cliente.php";
  const botao = form.querySelector(
    'input[type="submit"], button[type="submit"]',
  );
  const textoOriginal = botao
    ? botao.tagName === "INPUT"
      ? botao.value
      : botao.textContent
    : "";

  function setBotaoAguarde(aguardando) {
    if (!botao) return;
    botao.disabled = aguardando;

    const novoTexto = aguardando ? "Aguarde..." : textoOriginal;
    if (botao.tagName === "INPUT") {
      botao.value = novoTexto;
    } else {
      botao.textContent = novoTexto;
    }
  }

  async function cadastrarCliente() {
    setBotaoAguarde(true);

    try {
      const resp = await fetch(endpoint, {
        method: form.method || "POST",
        body: new FormData(form),
      });

      //const texto = await resp.text();
      //console.log("Resposta do PHP:", texto);
      //const data = JSON.parse(texto);

      const texto = await resp.text();
      console.log("Status HTTP:", resp.status);
      console.log("Resposta do PHP:", JSON.stringify(texto));
      if (!texto.trim()) {
        throw new Error("O PHP retornou uma resposta vazia.");
      }
      const data = JSON.parse(texto);

      if (data.sucesso === true) {
        alert(data.mensagem || "Cliente cadastrado com sucesso!");
        form.reset();
        window.location.href = "./cadastro-confirma";
      } else {
        alert(data.mensagem || "Erro ao cadastrar.");
        setBotaoAguarde(false);
      }
    } catch (err) {
      console.error("Erro detalhado:", err);
      alert("Erro: " + err.message);
      setBotaoAguarde(false);
    }
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    cadastrarCliente();
  });
});

// Mostra e esconde senha
function mostrarEscondeSenha() {
  const flg = document.getElementById("icon-pass");
  const img = document.getElementById("icon-pass");
  const inputsenha = document.getElementById("senha");

  if (flg.alt == "iconeSenhaOff") {
    img.src = "./assets/img/icon-senha-on.png";
    flg.alt = "iconeSenhaOn";
    inputsenha.type = "text";
  } else {
    img.src = "./assets/img/icon-senha-off.png";
    flg.alt = "iconeSenhaOff";
    inputsenha.type = "password";
  }
}
