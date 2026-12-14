/**
 * Manejo global de modo oscuro (persistente en localStorage) y efecto scroll en header.
 */
(function () {
    const themeToggleBtn = document.getElementById('nav-theme-toggle');
    const themeIcon = document.getElementById('nav-theme-icon');

    function applyTheme(theme) {
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
            if (themeIcon) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        } else {
            document.body.classList.remove('dark-mode');
            if (themeIcon) {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            }
        }
    }

    const savedTheme = localStorage.getItem('tkd_theme') || 'light';
    applyTheme(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const isDark = document.body.classList.contains('dark-mode');
            const newTheme = isDark ? 'light' : 'dark';
            localStorage.setItem('tkd_theme', newTheme);
            applyTheme(newTheme);
        });
    }

    // Sombra sutil al hacer scroll en la navbar / header de la landing
    const scrollTarget = document.getElementById('main-header') || document.getElementById('main-navbar');
    if (scrollTarget) {
        window.addEventListener('scroll', () => {
            scrollTarget.classList.toggle('scrolled', window.scrollY > 20);
        }, { passive: true });
    }
})();
