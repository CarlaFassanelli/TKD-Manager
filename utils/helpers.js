/**
 * Utilidades compartidas de formato, fechas y seguridad para TKD Manager.
 */

const NOMBRES_MESES = {
    1: 'Enero',
    2: 'Febrero',
    3: 'Marzo',
    4: 'Abril',
    5: 'Mayo',
    6: 'Junio',
    7: 'Julio',
    8: 'Agosto',
    9: 'Septiembre',
    10: 'Octubre',
    11: 'Noviembre',
    12: 'Diciembre'
};

/**
 * Devuelve la fecha actual en formato YYYY-MM-DD según la zona horaria local.
 * Evita el desfase de día que ocurre con toISOString() en UTC.
 */
function getTodayLocal() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function formatDate(val) {
    if (!val) return '-';
    if (typeof val === 'string' && val.includes('-')) {
        const parts = val.slice(0, 10).split('-');
        if (parts.length === 3) return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
    const d = new Date(val);
    if (isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function formatDateTime(val) {
    if (!val) return '-';
    const d = new Date(val);
    if (isNaN(d.getTime())) return '-';
    const date = d.toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric' });
    const time = d.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
    return `${date} ${time}`;
}

function formatMoney(val) {
    const num = parseFloat(val) || 0;
    return '$' + Math.round(num).toLocaleString('es-AR');
}

function calculateAge(birthDate) {
    if (!birthDate) return 0;
    const birth = new Date(birthDate);
    if (isNaN(birth.getTime())) return 0;
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    return age;
}

function splitHorario(txt) {
    if (!txt) return ['', ''];
    const m = txt.trim().match(/^(.*?)\s*(\d{1,2}[:.]\d{2}.*)$/);
    if (m) {
        return [m[1].trim(), m[2].trim()];
    }
    return [txt, ''];
}

function getInitials(nombre = '', apellido = '') {
    const p1 = (nombre || '').trim().charAt(0);
    const p2 = (apellido || '').trim().charAt(0);
    return (p1 + p2).toUpperCase();
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

module.exports = {
    NOMBRES_MESES,
    getTodayLocal,
    formatDate,
    formatDateTime,
    formatMoney,
    calculateAge,
    splitHorario,
    getInitials,
    escapeHtml
};
