/**
 * Interacciones de la vista de Asistencias.
 */

function irAHoy() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const fechaInput = document.getElementById('fecha');

    if (fechaInput) {
        fechaInput.value = `${year}-${month}-${day}`;
        fechaInput.form.submit();
    }
}

function marcarTodos(estado) {
    document.querySelectorAll(`input[type="radio"][value="${estado}"]`).forEach((radio) => {
        radio.checked = true;
    });
}
