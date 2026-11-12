(() => {
    const root = document.documentElement;

    const savedTheme = localStorage.getItem('theme');
    const theme = savedTheme === 'dark' ? 'dark' : 'light';

    function appliquerTheme(theme) {
        if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
        } else {
            root.removeAttribute('data-theme');
        }
    }

    appliquerTheme(theme);

    function initialiserImagesTheme() {
        const images = document.querySelectorAll('img[src*="_light."]');

        images.forEach(img => {
            if (img.dataset.themeInitialized) return;

            const src = img.getAttribute('src');

            if (!src) return;

            img.dataset.lightSrc = src;
            img.dataset.darkSrc = src.replace('_light.', '_dark.');

            img.dataset.themeInitialized = 'true';
        });
    }

    function actualiserImagesTheme() {
        const isDark = root.getAttribute('data-theme') === 'dark';

        document.querySelectorAll('img[data-theme-initialized]').forEach(img => {
            const nouvelleSource = isDark
                ? img.dataset.darkSrc
                : img.dataset.lightSrc;

            if (img.getAttribute('src') !== nouvelleSource) {
                img.setAttribute('src', nouvelleSource);
            }
        });
    }

    function actualiserBoutonTheme() {
        const bouton = document.getElementById('theme-toggle');

        if (!bouton) return;

        const isDark = root.getAttribute('data-theme') === 'dark';

        bouton.innerHTML = isDark
            ? '<span aria-hidden="true">☀️</span>'
            : '<span aria-hidden="true">🌙</span>';

        bouton.setAttribute(
            'aria-label',
            isDark ? 'Activer le mode clair' : 'Activer le mode sombre'
        );
    }

    function initialiserTheme() {
        initialiserImagesTheme();

        actualiserImagesTheme();

        actualiserBoutonTheme();

        const bouton = document.getElementById('theme-toggle');

        if (!bouton) return;

        bouton.addEventListener('click', () => {
            const isDark = root.getAttribute('data-theme') === 'dark';

            const nouveauTheme = isDark ? 'light' : 'dark';

            appliquerTheme(nouveauTheme);

            localStorage.setItem('theme', nouveauTheme);

            actualiserBoutonTheme();

            actualiserImagesTheme();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialiserTheme);
    } else {
        initialiserTheme();
    }
})();