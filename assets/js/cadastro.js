document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCadastro");
  const botao = document.getElementById("botao");

  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    botao.disabled = true;
    botao.value = "Aguarde...";

    try {
      const resp = await fetch("cadastra-cliente.php", {
        method: "POST",
        body: new FormData(form),
      });

      const data = await resp.json();

      if (data.sucesso) {
        alert(data.mensagem);
        form.reset();
        window.location.href = "./cadastro-confirma";
      } else {
        alert(data.mensagem);
        botao.disabled = false;
        botao.value = "ENVIAR";
      }
    } catch (erro) {
      console.error(erro);
      alert("Erro ao cadastrar. Tente novamente.");

      botao.disabled = false;
      botao.value = "ENVIAR";
    }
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
