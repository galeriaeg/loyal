document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCadastro");
  if (!form) return;

  const botao = form.querySelector(
    'input[type="submit"], button[type="submit"]',
  );

  // Guarda o texto original do botão para restaurar se precisar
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

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    setBotaoAguarde(true);

    fetch(form.action, {
      method: form.method || "POST",
      body: new FormData(form),
    })
      .then((res) => res.json())
      .then((resposta) => {
        if (resposta.sucesso === true) {
          //alert(resposta.mensagem); //Mensagem vem do back
          console.log(resposta.mensagem); // sucesso: só no console
          form.reset();
          window.location.href = "./cadastro-confirma";
        } else {
          alert(resposta.mensagem); // erro: exibe na tela
          setBotaoAguarde(false);
        }
      })
      .catch(() => {
        alert("Erro ao cadastrar.");
        setBotaoAguarde(false);
      });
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
