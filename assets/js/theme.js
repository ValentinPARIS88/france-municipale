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


(function () {

    "use strict";
    const UP_KEYS = [
        "ArrowUp",
        "PageUp",
        "Home",
        "Numpad8",
        "Numpad9",
        "Numpad7"
    ];
    const DOWN_KEYS = [
        "ArrowDown",
        "PageDown",
        "End",
        "Numpad2",
        "Numpad3",
        "Numpad1"
    ];
    const SCROLL_KEYS = [
        "Space",
        "Numpad0"
    ];
    function isTyping(element) {
        if (!element) return false;
        const tag = element.tagName;
        return (
            tag === "INPUT" ||
            tag === "TEXTAREA" ||
            tag === "SELECT" ||
            element.isContentEditable
        );
    }
    function protectScroll(event) {
        if (isTyping(event.target)) return;
        if (event.ctrlKey || event.altKey || event.metaKey) return;
        const scrollTop = window.scrollY;
        const maxScroll = Math.max(
            0,
            document.documentElement.scrollHeight - window.innerHeight
        );
        if (
            scrollTop <= 0 &&
            UP_KEYS.includes(event.code)
        ) {
            event.preventDefault();
            return;
        }
        if (
            scrollTop >= maxScroll &&
            DOWN_KEYS.includes(event.code)
        ) {
            event.preventDefault();
            return;
        }
        if (
            scrollTop >= maxScroll &&
            SCROLL_KEYS.includes(event.code)
        ) {
            event.preventDefault();
            return;
        }
        if (
            scrollTop <= 0 &&
            event.code === "Space" &&
            event.shiftKey
        ) {
            event.preventDefault();
        }
    }
    window.addEventListener("keydown", protectScroll, {
        passive: false
    });
})();