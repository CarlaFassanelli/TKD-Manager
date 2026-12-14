/**
 * Interacciones de modales para Grupos y Clases.
 */

function abrirEditarGrupo(g) {
    document.getElementById('edit-id-grupo').value = g.id;
    document.getElementById('edit-nombre-grupo').value = g.nombre;
    document.getElementById('edit-dias-horarios').value = g.dias_horarios;
    document.getElementById('edit-estado-grupo').value = g.estado;
    document.getElementById('edit-desc-grupo').value = g.descripcion || '';
    openModal('modal-editar-grupo');
}

document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-grupo-edit]');
    if (!btn) return;

    try {
        const grupo = JSON.parse(btn.dataset.grupoEdit);
        abrirEditarGrupo(grupo);
    } catch (err) {
        console.error('Error al leer datos del grupo:', err);
    }
});
