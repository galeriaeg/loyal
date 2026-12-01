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

// CROP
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

// MOSTRA ALERTA APOS SALVAR
function mostrarAlerta() {
  alert("Salvo com sucesso.");
  window.location.href = "./perfil";
}

//==== REMOVER FOTO ====
/*
async function removerFoto(foto) {
  const fd = new FormData();
  fd.append("foto", foto);

  const res = await fetch("app/cliente/dao/removerfoto.php", {
    method: "POST",
    body: fd,
  });
  const data = await res.json();

  console.log(data);

  if (!data.sucesso) {
    alert("Erro ao remover foto");
    return;
  }
}
  */
