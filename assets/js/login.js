function fecharAlerta() {
  const alerta = document.getElementById("alertErro");
  alerta.remove();
  if (window.location.search.includes("aut=false")) {
    window.history.replaceState({}, "", window.location.pathname);
  }
}
