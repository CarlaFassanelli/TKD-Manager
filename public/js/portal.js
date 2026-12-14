/**
 * Interacciones del Portal del Alumno: modal de recibo y navegación lateral.
 */

function verRecibo(periodo, monto, fecha, metodo) {
    document.getElementById('r-periodo').textContent = `Cuota Taekwondo (${periodo})`;
    document.getElementById('r-monto').textContent = monto;
    document.getElementById('r-fecha').textContent = fecha;
    document.getElementById('r-metodo').textContent = (metodo || 'Efectivo').toUpperCase();

    const modal = document.getElementById('modal-recibo');
    if (modal) {
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
    }
}

function cerrarRecibo() {
    const modal = document.getElementById('modal-recibo');
    if (modal) {
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
    }
}

document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-recibo-btn]');
    if (btn) {
        verRecibo(
            btn.dataset.periodo || '',
            btn.dataset.monto || '$0',
            btn.dataset.fecha || '-',
            btn.dataset.metodo || 'Efectivo'
        );
        return;
    }

    const modal = document.getElementById('modal-recibo');
    if (modal && e.target === modal) {
        cerrarRecibo();
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        cerrarRecibo();
    }
});

// Enlaces del sidebar en el portal del alumno
document.querySelectorAll('[data-portal-link]').forEach((link) => {
    link.addEventListener('click', function () {
        document.querySelectorAll('[data-portal-link]').forEach((l) => l.classList.remove('active'));
        this.classList.add('active');

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar && overlay && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        }
    });
});
