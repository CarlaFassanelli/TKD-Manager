/**
 * Interacciones de las páginas de autenticación (Login y Registro).
 */

function selectAccountType(type) {
    const cardProfesor = document.getElementById('type-card-profesor');
    const cardAlumno = document.getElementById('type-card-alumno');
    const hiddenInput = document.getElementById('tipo_cuenta');
    const emailInput = document.getElementById('email');
    const nombreInput = document.getElementById('nombre');

    if (!cardProfesor || !cardAlumno || !hiddenInput) return;

    hiddenInput.value = type;

    if (type === 'profesor') {
        cardProfesor.classList.add('active');
        cardProfesor.setAttribute('aria-checked', 'true');
        cardAlumno.classList.remove('active');
        cardAlumno.setAttribute('aria-checked', 'false');

        if (nombreInput) {
            nombreInput.placeholder = 'Ej: Sabonim Carlos Ruiz';
        } else if (emailInput) {
            emailInput.placeholder = 'admin@tkdmanager.com';
        }
    } else {
        cardAlumno.classList.add('active');
        cardAlumno.setAttribute('aria-checked', 'true');
        cardProfesor.classList.remove('active');
        cardProfesor.setAttribute('aria-checked', 'false');

        if (nombreInput) {
            nombreInput.placeholder = 'Ej: Mateo Fernández';
        } else if (emailInput) {
            emailInput.placeholder = 'alumno@email.com';
        }
    }
}

function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Accesibilidad por teclado en las tarjetas selectoras de tipo de cuenta
document.querySelectorAll('.account-type-card[data-account-type]').forEach((card) => {
    card.addEventListener('click', () => {
        selectAccountType(card.dataset.accountType);
    });
    card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            selectAccountType(card.dataset.accountType);
        }
    });
});
