//Abre Cartão Fidelidade
function expandirCartao() {
  const el = document.getElementById("details");
  const icon = document.getElementById("icon");

  if (!el) return;

  if (el.style.display === "none") {
    el.style.display = "block";
    icon.style.rotate = "269deg";
  } else {
    el.style.display = "none";
    icon.style.rotate = "90deg";
  }
}

function expandirMenu() {
  const el = document.getElementById("menu-modal");
  const btmenu = document.getElementById("btnmenu");
  if (!el) return;
  if (el.style.display === "none") {
    el.style.display = "block";
    btmenu.src = "app/cliente/assets/img/btn-close-mob.png";
  } else {
    el.style.display = "none";
    btmenu.src = "app/cliente/assets/img/btn-bars-mob.png";
  }
}

function mostrarPreview(input, previewId) {
  const preview = document.getElementById(previewId);
  const file = input.files && input.files[0];
  preview.src = file ? URL.createObjectURL(file) : "";
  preview.style.display = file ? "block" : "none";
}
