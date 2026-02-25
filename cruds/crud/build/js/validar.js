document.addEventListener("DOMContentLoaded", () => {
  const forms = document.querySelectorAll("form");
  if (!forms.length) return;

  forms.forEach((form) => {
    // Si no existe el campo "nombre", no es un formulario de alta/edición (ej. eliminar), así que no lo validamos.
    const nombreInput = form.querySelector("[name='nombre']");
    if (!nombreInput) return;

    form.addEventListener("submit", (e) => {
      const nombre = nombreInput.value.trim();
      const apellido = form.querySelector("[name='apellido']")?.value.trim() || "";
      const email = form.querySelector("[name='email']")?.value.trim() || "";
      const telefono = form.querySelector("[name='telefono']")?.value.trim() || "";

      let errores = [];

      if (nombre.length < 2) errores.push("Nombre mínimo 2 caracteres");
      if (apellido.length < 2) errores.push("Apellido mínimo 2 caracteres");

      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      if (!emailOk) errores.push("Email no válido");

      if (telefono.length > 0 && !/^[0-9]{7,15}$/.test(telefono)) {
        errores.push("Teléfono: solo números (7 a 15 dígitos)");
      }

      if (errores.length > 0) {
        e.preventDefault();
        alert(errores.join("\n"));
      }
    });
  });
});