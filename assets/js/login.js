function fecharAlerta() {
  const alerta = document.getElementById("alertErro");
  alerta.remove();
  /*if (window.location.search.includes("aut=false")) {
    window.history.replaceState({}, "", window.location.pathname);
  } else if (window.location.search.includes("aut=erro")) {
    window.history.replaceState({}, "", window.location.pathname);
  }*/
}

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
