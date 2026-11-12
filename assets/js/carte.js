let viewBoxInitial;
let carteEnZoom = false;
let regionSelectionnee = null;
let departementSelectionne = null;
let communeSelectionnee = null;

// #region Chargement de la carte
document.addEventListener('DOMContentLoaded', chargerCarte);

async function chargerCarte() {
    console.log("Chargement de la carte");
    const response = await fetch('/france-municipale/assets/communes/France_communes.svg');
    if (!response.ok) {
        console.error('Erreur lors du chargement de la carte :', response.statusText);
        return;
    }
    const svg = await response.text();
    const carteContenu = document.getElementById('carte-contenu');
    carteContenu.innerHTML = svg;
    InteractionsCarte();
}
// #endregion

// #region Interactions de la carte
function InteractionsCarte() {
    const carteContenu = document.getElementById('carte-contenu');
    const carte = carteContenu.querySelector('svg');
    const boutonRetour = document.getElementById('retour-carte');
    boutonRetour.addEventListener('click', reinitialiserCarte);
    viewBoxInitial = carte.getAttribute('viewBox');
    console.log('ViewBox initial :', viewBoxInitial);
    const regions = carte.querySelectorAll(':scope > g');
    console.log('Interactions de la carte initialisées');
    const titreCarte = document.getElementById('carte-titre');

    // #region Détection des départements
    regions.forEach(region => {

        const departements = Array.from(region.children).filter(enfant => {
            return enfant.localName === 'g';
        });
        console.log('Région :', region.id);
        console.log('Nombre de départements :', departements.length);

        departements.forEach(departement => {
            console.log('Département :', departement.id);
            departement.addEventListener('mouseenter', () => {
                if (carteEnZoom && departementSelectionne === null) {
                    const couleurSelection = getComputedStyle(document.documentElement)
                        .getPropertyValue('--couleur-selection-carte')
                        .trim();

                    departement.querySelectorAll('path').forEach(path => {
                        path.style.fill = couleurSelection;
                    });
                }
            });

            departement.addEventListener('mouseleave', () => {
                if (carteEnZoom && departementSelectionne === null) {
                    departement.querySelectorAll('path').forEach(path => {
                        path.style.fill = '';
                    });
                }
            });

            departement.addEventListener('click', (event) => {
                console.log('Clic détecté sur le département :', departement.id);
                console.log('carteEnZoom :', carteEnZoom);
                if (!carteEnZoom || departementSelectionne !== null) {
                    return;
                }
                event.stopPropagation();
                console.log('Département sélectionné :', departement.id);
                const dimensions = departement.getBBox();
                const marge = 0.2;
                const x = dimensions.x - marge;
                const y = dimensions.y - marge;
                const width = dimensions.width + marge * 2;
                const height = dimensions.height + marge * 2;
                carte.setAttribute('viewBox', `${x} ${y} ${width} ${height}`);
                departements.forEach(autreDepartement => {
                    if (autreDepartement !== departement) {
                        autreDepartement.style.display = 'none';
                    }
                });
                departement.querySelectorAll('path').forEach(path => {
                    path.style.fill = '';
                });
                departementSelectionne = departement;
                titreCarte.textContent = `${departement.getAttribute('inkscape:label')} (${departement.id})`;
            });

            // #region Détection des communes
            const communes = departement.querySelectorAll('path');
            communes.forEach(commune => {
                commune.style.pointerEvents = 'all';
                commune.addEventListener('mouseenter', () => {
                    if (departementSelectionne !== null && commune.id !== communeSelectionnee) {
                        commune.style.fill = getComputedStyle(document.documentElement)
                            .getPropertyValue('--couleur-selection-carte')
                            .trim();
                    }
                });
                commune.addEventListener('mouseleave', () => {
                    if (departementSelectionne !== null && commune.id !== communeSelectionnee) {
                        commune.style.fill = '';
                    }
                });
                commune.addEventListener('click', (event) => {
                    if (!carteEnZoom || departementSelectionne === null) {
                        return;
                    }
                    event.stopPropagation();
                    if (communeSelectionnee !== null) {
                        const ancienneCommune = carte.querySelector(
                            `#${CSS.escape(communeSelectionnee)}`
                        );
                        if (ancienneCommune) {
                            ancienneCommune.style.fill = '';
                        }
                    }
                    communeSelectionnee = commune.id;
                    window.communeSelectionnee = commune.id;
                    commune.style.fill = getComputedStyle(document.documentElement)
                        .getPropertyValue('--couleur-selection-carte')
                        .trim();
                    console.log('Commune sélectionnée :', communeSelectionnee);

                });
            });
            // #endregion
        });
    });

    // #endregion

    // #region Interactions des régions

    regions.forEach(region => {
        region.addEventListener('mouseenter', () => {
            console.log('Survol de la région :', region.id);
            if (!carteEnZoom) {
                const couleurSelection = getComputedStyle(document.documentElement)
                    .getPropertyValue('--couleur-selection-carte')
                    .trim();

                region.querySelectorAll('path').forEach(path => {
                    path.style.fill = couleurSelection;
                });
            }
        });

        region.addEventListener('mouseleave', () => {
            region.querySelectorAll('path').forEach(path => {
                if (path.id !== communeSelectionnee) {
                    path.style.fill = '';
                }
            });
        });

        region.addEventListener('click', () => {
            if (carteEnZoom || departementSelectionne !== null) {
                return;
            }
            const dimensions = region.getBBox();
            const marge = 0.5;
            const x = dimensions.x - marge;
            const y = dimensions.y - marge;
            const width = dimensions.width + marge * 2;
            const height = dimensions.height + marge * 2;

            console.log('Nouvelle zone :', x, y, width, height);
            carte.setAttribute('viewBox', `${x} ${y} ${width} ${height}`);
            regions.forEach(autreRegion => {
                if (autreRegion !== region) {
                    autreRegion.style.display = 'none';
                }
            });
            regionSelectionnee = region;
            titreCarte.textContent = region.getAttribute('inkscape:label');
            carteEnZoom = true;
            boutonRetour.style.display = 'block';
        });
    });
    // #endregion
}

// #endregion

// #region Réinitialisation carte
function reinitialiserCarte() {
    const carteContenu = document.getElementById('carte-contenu');
    const carte = carteContenu.querySelector('svg');
    const boutonRetour = document.getElementById('retour-carte');
    const titreCarte = document.getElementById('carte-titre');

    if (departementSelectionne !== null) {
        const departements = Array.from(regionSelectionnee.children).filter(enfant => {
            return enfant.localName === 'g';
        });
        departements.forEach(departement => {
            departement.style.display = '';
        });
        if (communeSelectionnee !== null) {
            const ancienneCommune = carte.querySelector(
                `#${CSS.escape(communeSelectionnee)}`
            );

            if (ancienneCommune) {
                ancienneCommune.style.fill = '';
            }
        }
        
        communeSelectionnee = null;
        window.communeSelectionnee = null;
        const dimensions = regionSelectionnee.getBBox();
        const marge = 0.5;
        carte.setAttribute(
            'viewBox',
            `${dimensions.x - marge} ${dimensions.y - marge} ${dimensions.width + marge * 2} ${dimensions.height + marge * 2}`
        );
        departementSelectionne.querySelectorAll('path').forEach(path => {
            path.style.fill = '';
        });
        departementSelectionne = null;
        titreCarte.textContent = regionSelectionnee.getAttribute('inkscape:label');
        return;
    }

    if (regionSelectionnee !== null) {
        carte.setAttribute('viewBox', viewBoxInitial);
        const regions = carte.querySelectorAll(':scope > g');
        regions.forEach(region => {
            region.style.display = '';
        });
        regionSelectionnee = null;
        carteEnZoom = false;
        boutonRetour.style.display = 'none';
        titreCarte.textContent = 'France';
    }
}
// #endregion

window.communeSelectionnee = null;