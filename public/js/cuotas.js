/**
 * Interacciones de modales para Cuotas y Comprobantes.
 */

function abrirCobro(c, nombreMes) {
    document.getElementById('cobro-id-cuota').value = c.id;
    document.getElementById('cobro-alumno-nombre').textContent = `${c.nombre} ${c.apellido}`;
    document.getElementById('cobro-periodo').textContent = `${nombreMes} ${c.anio}`;
    document.getElementById('cobro-monto').textContent = Number(c.monto).toLocaleString('es-AR');
    openModal('modal-cobro');
}

function abrirComprobante(c, nombreMes) {
    document.getElementById('recibo-alumno').textContent = `${c.nombre} ${c.apellido}`;
    document.getElementById('recibo-dni').textContent = c.dni;
    document.getElementById('recibo-periodo').textContent = `${nombreMes} ${c.anio}`;
    document.getElementById('recibo-medio').textContent = c.metodo_pago ? c.metodo_pago.toUpperCase() : 'N/A';

    let fechaTexto = '-';
    if (c.fecha_pago) {
        const parts = c.fecha_pago.slice(0, 10).split('-');
        if (parts.length === 3) fechaTexto = `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
    document.getElementById('recibo-fecha').textContent = fechaTexto;
    document.getElementById('recibo-monto').textContent = Number(c.monto).toLocaleString('es-AR');

    const obsWrap = document.getElementById('recibo-obs-wrap');
    if (c.observaciones) {
        document.getElementById('recibo-obs').textContent = c.observaciones;
        obsWrap.style.display = 'block';
    } else {
        obsWrap.style.display = 'none';
    }

    openModal('modal-comprobante');
}

document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-cuota-action]');
    if (!btn) return;

    try {
        const cuota = JSON.parse(btn.dataset.cuota);
        const mesNombre = btn.dataset.mesNombre || '';
        const action = btn.dataset.cuotaAction;
        if (action === 'cobrar') abrirCobro(cuota, mesNombre);
        if (action === 'comprobante') abrirComprobante(cuota, mesNombre);
    } catch (err) {
        console.error('Error al leer datos de la cuota:', err);
    }
});
