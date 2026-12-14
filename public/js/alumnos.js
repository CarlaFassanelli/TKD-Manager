/**
 * Interacciones de modales para la gestión de Alumnos y Cinturones.
 */

function abrirEditar(al) {
    document.getElementById('edit-id').value = al.id;
    document.getElementById('edit-nombre').value = al.nombre;
    document.getElementById('edit-apellido').value = al.apellido;
    document.getElementById('edit-dni').value = al.dni;
    document.getElementById('edit-estado').value = al.estado;
    document.getElementById('edit-nacimiento').value = al.fecha_nacimiento ? al.fecha_nacimiento.slice(0, 10) : '';
    document.getElementById('edit-ingreso').value = al.fecha_ingreso ? al.fecha_ingreso.slice(0, 10) : '';
    document.getElementById('edit-telefono').value = al.telefono || '';
    document.getElementById('edit-email').value = al.email || '';
    document.getElementById('edit-obs').value = al.observaciones || '';
    openModal('modal-editar-alumno');
}

function abrirGraduar(al) {
    document.getElementById('graduar-id-alumno').value = al.id;
    document.getElementById('graduar-nombre-alumno').textContent = `${al.nombre} ${al.apellido}`;
    document.getElementById('graduar-cinturon-actual').textContent = al.cinturon_nombre;

    // Preseleccionar el siguiente cinturón por orden si existe
    const select = document.getElementById('graduar-nuevo-cinturon');
    const ordenActual = parseInt(al.cinturon_orden, 10) || 0;
    const nextOption = Array.from(select.options).find(
        (opt) => parseInt(opt.dataset.orden, 10) === ordenActual + 1
    );
    if (nextOption) {
        select.value = nextOption.value;
    } else {
        select.value = al.id_cinturon_actual;
    }

    openModal('modal-graduar-alumno');
}

function abrirModalEliminarGenerico() {
    const select = document.getElementById('eliminar-select-alumno');
    select.value = '';
    document.getElementById('eliminar-info-card').style.display = 'none';
    openModal('modal-eliminar-alumno');
}

function confirmarEliminarAlumno(al) {
    const select = document.getElementById('eliminar-select-alumno');
    select.value = al.id;
    actualizarInfoEliminar(al.id);
    openModal('modal-eliminar-alumno');
}

function actualizarInfoEliminar(id) {
    const select = document.getElementById('eliminar-select-alumno');
    const infoCard = document.getElementById('eliminar-info-card');
    if (!id) {
        infoCard.style.display = 'none';
        return;
    }
    const option = select.querySelector(`option[value="${id}"]`);
    if (option) {
        document.getElementById('eliminar-nombre-txt').textContent = option.dataset.nombre;
        document.getElementById('eliminar-detalles-txt').textContent =
            `DNI: ${option.dataset.dni} • Cinturón: ${option.dataset.cinturon}`;
        infoCard.style.display = 'block';
    }
}

// Delegación segura desde atributos data-alumno (inmune a comillas y XSS)
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-alumno-action]');
    if (!btn) return;

    try {
        const alumno = JSON.parse(btn.dataset.alumno);
        const action = btn.dataset.alumnoAction;
        if (action === 'graduar') abrirGraduar(alumno);
        if (action === 'editar') abrirEditar(alumno);
        if (action === 'eliminar') confirmarEliminarAlumno(alumno);
    } catch (err) {
        console.error('Error al leer datos del alumno:', err);
    }
});
