// js/app.js

document.addEventListener('DOMContentLoaded', function(){
  // Demo notificaciones: en producción, hacer fetch a endpoint que devuelva conteo real
  const notifCountEl = document.getElementById('notifCount');
  if (notifCountEl) {
    // petición simple a endpoint /notificaciones_count.php (puedes implementarlo luego)
    // por ahora mostramos el valor real de la BD vía fetch si implementas notificaciones API
    notifCountEl.textContent = '0';
    // animación ligera
    setTimeout(()=> notifCountEl.textContent = '1', 600);
  }
});

function validarFormularioRegistro() {
  const nombre = document.querySelector('[name="nombre"]').value.trim();
  const telefono = document.querySelector('[name="telefono"]').value.trim();
  const peso = document.querySelector('[name="peso"]').value.trim();
  const password = document.querySelector('[name="password"]').value;

  const nameRegex = /^[A-Za-zÀ-ÿ\s]+$/;
  if (!nameRegex.test(nombre)) {
    alert('El nombre solo debe contener letras y espacios.');
    return false;
  }
  const phoneRegex = /^[0-9]{7,15}$/;
  if (!phoneRegex.test(telefono)) {
    alert('Teléfono inválido. Solo números (7-15 dígitos).');
    return false;
  }
  if (peso !== '' && isNaN(peso)) {
    alert('El peso debe ser un número.');
    return false;
  }
  if (password.length < 6) {
    alert('La contraseña debe tener al menos 6 caracteres.');
    return false;
  }
  return true;
}

// validar cita: ya hay versión inline en agendar_cita.php, pero la dejamos aquí por si la llamas
function validarCita(){
  const f = document.querySelector('[name="fecha_cita"]').value;
  if (!f) { alert('Selecciona fecha y hora'); return false; }
  const selected = new Date(f);
  if (selected <= new Date()) { alert('La fecha debe ser futura'); return false; }
  return true;
}

// === Actualización automática de notificaciones ===
async function cargarNotificaciones() {
  try {
    const resp = await fetch('/appdonar/includes/notificaciones_api.php');
    const data = await resp.json();
    const badge = document.getElementById('notifBadge');
    if (badge && data.count !== undefined) {
      if (data.count > 0) {
        badge.textContent = data.count;
        badge.style.display = 'inline';
      } else {
        badge.style.display = 'none';
      }
    }
  } catch (err) {
    console.error("Error cargando notificaciones:", err);
  }
}

// Llamar al cargar y luego cada 10 segundos
document.addEventListener('DOMContentLoaded', () => {
  cargarNotificaciones();
  setInterval(cargarNotificaciones, 10000); // cada 10s
});

