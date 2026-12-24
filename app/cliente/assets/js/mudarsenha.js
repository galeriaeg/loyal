document.getElementById("form-senha").addEventListener("submit", async (e) => {
  e.preventDefault();

  const senha = document.getElementById("senha").value.trim();
  const senhaNovamente = document.getElementById("senhaNovamente").value.trim();

  if (senha !== senhaNovamente) {
    console.log("As senhas não conferem.");
    document.getElementById("senhaNovamente").value = "";
    document.getElementById("senha").value = "";
    return alert("As senhas não conferem.");
  }

  const res = await fetch("./dao/mudarsenha.dao.php", {
    method: "POST",
    body: new FormData(e.target),
  });

  const data = await res.json();
  console.log("Senhas alterada.");
  alert(
    data.sucesso
      ? "Senha alterada!"
      : "A senha deve ter no mínimo 8 caracteres.",
  );

  if (data.sucesso) {
    //window.location.href = "./painel";
    window.location.href = "../logout";
  } else {
    // Se retornar Erro limpa os campos
    document.getElementById("senhaNovamente").value = "";
    document.getElementById("senha").value = "";
  }
});
