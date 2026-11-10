document.addEventListener('DOMContentLoaded', async () => {
    const conteneurCarte = document.querySelector('.carte-interactive');
    const chargement = document.getElementById('carte-chargement');

    if (!conteneurCarte) return;

    try {
        const reponse = await fetch('/france-municipale/assets/communes/France_communes.svg');

        if (!reponse.ok) {
            throw new Error(`Erreur HTTP : ${reponse.status}`);
        }

        const svgTexte = await reponse.text();
        const parseur = new DOMParser();
        const documentSVG = parseur.parseFromString(svgTexte, 'image/svg+xml');

        if (documentSVG.querySelector('parsererror')) {
            throw new Error('Le fichier SVG contient une erreur XML.');
        }

        const svg = documentSVG.documentElement;

        if (svg.localName !== 'svg') {
            throw new Error('Le document chargé ne contient pas de SVG.');
        }

        conteneurCarte.appendChild(document.importNode(svg, true));

        if (chargement) chargement.remove();
    } catch (erreur) {
        console.error('Erreur de chargement de la carte :', erreur);

        if (chargement) {
            chargement.innerHTML = `
                <p>Impossible de charger la carte.</p>
                <button type="button" onclick="location.reload()">Réessayer</button>
            `;
        }

        return;
    }
});