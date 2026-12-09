document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCadastro");
  if (!form) return;

  const botao = form.querySelector(
    'input[type="submit"], button[type="submit"]',
  );

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    if (botao) botao.disabled = true;

    fetch(form.action, {
      method: form.method || "POST",
      body: new FormData(form),
    })
      .then((res) => res.json())
      .then((resposta) => {
        alert(resposta.mensagem);

        if (resposta.sucesso === true) {
          window.location.href = "./cadastro";
        } else if (botao) {
          botao.disabled = false;
        }
      })
      .catch(() => {
        alert("Erro ao cadastrar.");
        if (botao) botao.disabled = false;
      });
  });
});
