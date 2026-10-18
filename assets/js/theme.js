document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.getElementById('theme-toggle');
    const root = document.documentElement;

    if (!themeToggle) return;
    function updateThemeImages() {
        const images = document.querySelectorAll('img');

        images.forEach((img) => {
            if (!img.dataset.lightSrc) {
                const src = img.getAttribute('src');

                if (!src || !src.includes('_light.')) {
                    return;
                }

                img.dataset.lightSrc = src;
                img.dataset.darkSrc = src.replace('_light.', '_dark.');
            }

            const isDark = root.getAttribute('data-theme') === 'dark';

            img.src = isDark
                ? img.dataset.darkSrc
                : img.dataset.lightSrc;
        });
    }

    const savedTheme = localStorage.getItem('theme');

    if (savedTheme === 'dark') {
        root.setAttribute('data-theme', 'dark');
    }

    updateThemeImages();

    themeToggle.addEventListener('click', () => {
        const isDark = root.getAttribute('data-theme') === 'dark';

        if (isDark) {
            root.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');

            themeToggle.textContent = '🌙';
            themeToggle.setAttribute(
                'aria-label',
                'Passer mode sombre'
            );
        } else {
            root.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');

            themeToggle.textContent = '☀️';
            themeToggle.setAttribute(
                'aria-label',
                'Passer mode clair'
            );
        }

        updateThemeImages();
    });
});
