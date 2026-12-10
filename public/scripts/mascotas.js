// Módulo de mascotas del frontend de PetLab.
// Consume la API REST de Laravel (/api/mascotas) para el CRUD completo.

const API = "/api/mascotas";
const CABECERAS = { "Content-Type": "application/json", "Accept": "application/json" };

// TEMPORAL: dueño fijo (usuario 1) hasta que exista el login
const ID_USUARIO_TEMPORAL = 1;

// Lista en memoria con lo último que devolvió la API
let mascotasCache = [];

const iconosEspecie = {
  Perro: "bi-emoji-smile",
  Gato: "bi-emoji-sunglasses",
  Ave: "bi-feather",
  Conejo: "bi-flower1",
  Otro: "bi-heart"
};

// Evita que texto con etiquetas HTML se ejecute en la página
const esc = t => (t ?? "").toString().replace(/[&<>"']/g,
  c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

// Calcula la edad a partir de la fecha de nacimiento
function calcularEdad(fecha) {
  if (!fecha) return "Edad no registrada";
  const hoy = new Date();
  const nac = new Date(fecha);
  let años = hoy.getFullYear() - nac.getFullYear();
  const cumpleHaPasado = hoy >= new Date(hoy.getFullYear(), nac.getMonth(), nac.getDate());
  if (!cumpleHaPasado) años--;
  return años === 1 ? "1 año" : `${años} años`;
}

// Muestra un mensaje en pantalla (tipo: success o danger)
function mostrarMensaje(texto, tipo = "success") {
  document.getElementById("mensaje").innerHTML =
    `<div class="alert alert-${tipo}">${esc(texto)}</div>`;
}

// CONSULTAR: GET /api/mascotas y dibuja las tarjetas
async function renderMascotas() {
  const container = document.getElementById("mascotasContainer");
  const vacio = document.getElementById("mascotasVacio");

  const respuesta = await fetch(API, { headers: CABECERAS });
  mascotasCache = await respuesta.json();

  container.innerHTML = "";

  if (mascotasCache.length === 0) {
    vacio.classList.remove("d-none");
    return;
  }
  vacio.classList.add("d-none");

  mascotasCache.forEach(m => {
    const col = document.createElement("div");
    col.className = "col-12 col-md-6 col-lg-4";
    col.innerHTML = `
      <div class="card-mascota">
        <div class="card-mascota-icono">
          <i class="bi ${iconosEspecie[m.especie] || "bi-heart"}"></i>
        </div>
        <div class="card-mascota-info">
          <h5>${esc(m.nombre)}</h5>
          <p class="mb-1">${esc(m.especie)}${m.raza ? " · " + esc(m.raza) : ""}</p>
          <p class="text-muted mb-0">${esc(m.sexo)} · ${calcularEdad(m.fecha_nacimiento)}</p>
        </div>
        <div class="card-mascota-acciones">
          <button class="btn-icon-mascota" onclick="editarMascota(${m.id_mascota})" title="Editar">
            <i class="bi bi-pencil"></i>
          </button>
          <button class="btn-icon-mascota text-danger" onclick="confirmarEliminarMascota(${m.id_mascota})" title="Eliminar">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </div>`;
    container.appendChild(col);
  });
}

// Prepara el modal vacío para registrar una mascota nueva
function abrirModalNueva() {
  document.getElementById("modalMascotaTitulo").textContent = "Añadir mascota";
  document.getElementById("formMascota").reset();
  document.getElementById("mascotaId").value = "";
}

// Carga una mascota en el modal para editarla
function editarMascota(id) {
  const m = mascotasCache.find(x => x.id_mascota === id);
  if (!m) return;

  document.getElementById("modalMascotaTitulo").textContent = "Editar mascota";
  document.getElementById("mascotaId").value = m.id_mascota;
  document.getElementById("mascotaNombre").value = m.nombre;
  document.getElementById("mascotaEspecie").value = m.especie;
  document.getElementById("mascotaRaza").value = m.raza ?? "";
  document.getElementById("mascotaSexo").value = m.sexo;
  document.getElementById("mascotaFechaNacimiento").value = m.fecha_nacimiento
    ? m.fecha_nacimiento.substring(0, 10) : "";

  new bootstrap.Modal(document.getElementById("modalMascota")).show();
}

// ELIMINAR: DELETE /api/mascotas/{id} (la API responde 204)
async function confirmarEliminarMascota(id) {
  if (!confirm("¿Eliminar esta mascota? Esta acción no se puede deshacer.")) return;

  const respuesta = await fetch(`${API}/${id}`, { method: "DELETE", headers: CABECERAS });
  if (respuesta.status === 204) {
    mostrarMensaje("Mascota eliminada correctamente.");
    renderMascotas();
  } else {
    mostrarMensaje("No se pudo eliminar la mascota.", "danger");
  }
}

// INSERTAR o ACTUALIZAR: POST si es nueva (201), PUT si ya existe (200)
document.getElementById("btnGuardarMascota").addEventListener("click", async () => {
  const form = document.getElementById("formMascota");
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const id = document.getElementById("mascotaId").value;

  // Datos con los nombres de columna que espera la API
  const datos = {
    nombre: document.getElementById("mascotaNombre").value.trim(),
    especie: document.getElementById("mascotaEspecie").value,
    raza: document.getElementById("mascotaRaza").value.trim() || null,
    sexo: document.getElementById("mascotaSexo").value,
    fecha_nacimiento: document.getElementById("mascotaFechaNacimiento").value || null,
    id_usuario: ID_USUARIO_TEMPORAL,
  };

  const respuesta = await fetch(id ? `${API}/${id}` : API, {
    method: id ? "PUT" : "POST",
    headers: CABECERAS,
    body: JSON.stringify(datos),
  });

  if (respuesta.ok) {
    bootstrap.Modal.getInstance(document.getElementById("modalMascota")).hide();
    mostrarMensaje(id ? "Mascota actualizada correctamente." : "Mascota registrada correctamente.");
    renderMascotas();
  } else {
    // 422 = datos inválidos: se muestran los errores que devuelve Laravel
    const error = await respuesta.json();
    mostrarMensaje(Object.values(error.errors ?? { e: [error.message] }).flat().join(" "), "danger");
  }
});

// Al abrir la página se cargan las mascotas desde la API
document.addEventListener("DOMContentLoaded", renderMascotas);