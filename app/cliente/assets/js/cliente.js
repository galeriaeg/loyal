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

//Expandir menu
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

//Mostrar preview do anexo
function mostrarPreview(input, previewId) {
  const preview = document.getElementById(previewId);
  const file = input.files && input.files[0];
  preview.src = file ? URL.createObjectURL(file) : "";
  preview.style.display = file ? "block" : "none";
}

// Cortar anexo
let cropper = null;
function iniciarCrop(input, previewId) {
  const img = document.getElementById(previewId);
  const btn = document.getElementById("btn-cortar");
  const btnReset = document.getElementById("btn-reset");
  const file = input.files && input.files[0];

  if (cropper) {
    cropper.destroy();
    cropper = null;
  }

  if (!file) {
    img.style.display = "none";
    btn.style.display = "none";
    if (btnReset) btnReset.style.display = "none";
    return;
  }

  img.src = URL.createObjectURL(file);
  img.style.display = "block";
  btn.style.display = "inline-block";
  if (btnReset) btnReset.style.display = "inline-block";

  cropper = new Cropper(img, {
    aspectRatio: 1,
    viewMode: 1,
    autoCropArea: 0.8,
  });
}

//Aplicar crop no preview
function aplicarCrop(inputId, previewId) {
  if (!cropper) return;

  const input = document.getElementById(inputId);
  const img = document.getElementById(previewId);
  const btn = document.getElementById("btn-cortar");
  const nomeOriginal = (input.files[0] && input.files[0].name) || "crop.png";

  cropper.getCroppedCanvas({ maxWidth: 1200 }).toBlob((blob) => {
    if (!blob) return;

    const dt = new DataTransfer();
    dt.items.add(
      new File([blob], nomeOriginal, { type: blob.type || "image/png" }),
    );
    input.files = dt.files;

    cropper.destroy();
    cropper = null;
    btn.style.display = "none";
    img.src = URL.createObjectURL(input.files[0]);
  });
}

//Limpar preview do anexo
function resetarAnexo(inputId, previewId) {
  const input = document.getElementById(inputId);
  const img = document.getElementById(previewId);
  const btnCortar = document.getElementById("btn-cortar");
  const btnReset = document.getElementById("btn-reset");

  if (cropper) {
    cropper.destroy();
    cropper = null;
  }

  input.value = "";
  img.removeAttribute("src");
  img.style.display = "none";
  btnCortar.style.display = "none";
  if (btnReset) btnReset.style.display = "none";
}

function consumoVoltar() {
  window.location.href = "/loyal/painel";
}

function mudarsenhaVoltar() {
  window.location.href = "/loyal/painel";
}

// ADD MASCARA TELEFONE
function addMaskTel(input) {
  if (!input) return;

  const v = input.value.replace(/\D/g, "").slice(0, 11);
  input.value = v.replace(/^(\d{2})(\d)/, "$1-$2");
}

// CONVERTE NOME PARA MAIUSCULO
function UpCase() {
  const nome = document.getElementById("nome");
  if (!nome) return;

  nome.addEventListener("input", function () {
    this.value = this.value.toUpperCase();
  });
}
