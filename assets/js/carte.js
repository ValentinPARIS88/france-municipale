let viewBoxInitial;
let carteEnZoom = false;
let regionSelectionnee = null;
let departementSelectionne = null;
let communeSelectionnee = null;
let groupeZoomRegion = null;
let groupeZoomDepartement = null;
let departementsRegionSelectionnee = [];

// #region Gestion des couleurs

function changerCouleur(element, couleur) {
    element.style.setProperty('fill', couleur, 'important');
}
function retablirCouleur(element) {
    element.style.removeProperty('fill');
}
// #endregion

// #region Gestion du zoom

function creerGroupeZoom(element) {
    const groupe = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    element.parentNode.insertBefore(groupe, element);
    groupe.appendChild(element);
    return groupe;
}

function appliquerZoom(groupe, element, zone) {
    const dimensions = element.getBBox();
    const echelle = Math.min(
        zone.width / dimensions.width,
        zone.height / dimensions.height
    );
    const centreX = dimensions.x + dimensions.width / 2;
    const centreY = dimensions.y + dimensions.height / 2;
    const translationX = zone.x + zone.width / 2 - centreX * echelle;
    const translationY = zone.y + zone.height / 2 - centreY * echelle;

    groupe.setAttribute(
        'transform',
        `translate(${translationX} ${translationY}) scale(${echelle})`
    );
}

function retirerGroupeZoom(groupe, element) {
    groupe.parentNode.insertBefore(element, groupe);
    groupe.remove();
}

// #endregion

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
    boutonRetour.style.display = 'none';
    viewBoxInitial = carte.getAttribute('viewBox');
    console.log('ViewBox initial :', viewBoxInitial);
    const regions = carte.querySelectorAll(':scope > g');
    const titreCarte = document.getElementById('carte-titre');
    console.log('Interactions de la carte initialisées');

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
                        changerCouleur(path, couleurSelection);
                    });
                }
            });
            departement.addEventListener('mouseleave', () => {
                if (carteEnZoom && departementSelectionne === null) {
                    departement.querySelectorAll('path').forEach(path => {
                        retablirCouleur(path);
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
                const dimensionsRegion = regionSelectionnee.getBBox();
                const zone = {
                    x: dimensionsRegion.x,
                    y: dimensionsRegion.y,
                    width: dimensionsRegion.width,
                    height: dimensionsRegion.height
                };
                groupeZoomDepartement = creerGroupeZoom(departement);
                appliquerZoom(groupeZoomDepartement, departement, zone);
                departements.forEach(autreDepartement => {

                    if (autreDepartement !== departement) {
                        autreDepartement.style.display = 'none';
                    }
                });
                departement.querySelectorAll('path').forEach(path => {
                    retablirCouleur(path);
                });
                departementSelectionne = departement;
                window.departementSelectionneCode = departement.id;
                window.communeSelectionnee = null;
                titreCarte.textContent = `${departement.getAttribute('inkscape:label')} (${departement.id})`;
                console.log('Département sélectionné :', window.departementSelectionneCode);
            });

            const communes = departement.querySelectorAll('path');
            communes.forEach(commune => {
                commune.style.pointerEvents = 'all';
                commune.addEventListener('mouseenter', () => {
                    if (departementSelectionne !== null && commune.id !== communeSelectionnee) {
                        const couleurSelection = getComputedStyle(document.documentElement)
                            .getPropertyValue('--couleur-selection-carte')
                            .trim();
                        changerCouleur(commune, couleurSelection);
                    }
                });
                commune.addEventListener('mouseleave', () => {
                    if (departementSelectionne !== null && commune.id !== communeSelectionnee) {
                        retablirCouleur(commune);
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
                            retablirCouleur(ancienneCommune);
                        }
                    }
                    communeSelectionnee = commune.id;
                    window.communeSelectionnee = commune.id;
                    chargerInformationsCommune(commune.id);
                    const couleurSelection = getComputedStyle(document.documentElement)
                        .getPropertyValue('--couleur-selection-carte')
                        .trim();
                    changerCouleur(commune, couleurSelection);
                    console.log('Commune sélectionnée :', communeSelectionnee);
                });
            });
            // #endregion
        });
    })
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
                    changerCouleur(path, couleurSelection);
                });
            }
        });
        region.addEventListener('mouseleave', () => {
            region.querySelectorAll('path').forEach(path => {
                if (path.id !== communeSelectionnee) {
                    retablirCouleur(path);
                }
            });
        });
        region.addEventListener('click', () => {
            if (carteEnZoom || departementSelectionne !== null) {
                return;
            }
            region.querySelectorAll('path').forEach(path => {
                retablirCouleur(path);
            });
            const dimensionsCarte = carte.viewBox.baseVal;
            const zone = {
                x: dimensionsCarte.x,
                y: dimensionsCarte.y,
                width: dimensionsCarte.width,
                height: dimensionsCarte.height
            };
            departementsRegionSelectionnee = Array.from(region.children).filter(enfant => {
                return enfant.localName === 'g';
            });
            groupeZoomRegion = creerGroupeZoom(region);
            appliquerZoom(groupeZoomRegion, region, zone);
            regions.forEach(autreRegion => {
                if (autreRegion !== region) {
                    autreRegion.style.display = 'none';
                }
            });
            regionSelectionnee = region;
            window.regionSelectionneeCode = region.id;
            window.departementSelectionneCode = null;
            window.communeSelectionnee = null;
            window.cartefrance = false;
            titreCarte.textContent = region.getAttribute('inkscape:label');
            carteEnZoom = true;
            boutonRetour.style.display = 'block';
            console.log('Région sélectionnée :', window.regionSelectionneeCode);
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

    // Retour commune -> département
    if (communeSelectionnee !== null) {
        const ancienneCommune = carte.querySelector(
            `#${CSS.escape(communeSelectionnee)}`
        );

        if (ancienneCommune) {
            retablirCouleur(ancienneCommune);
        }

        communeSelectionnee = null;
        window.communeSelectionnee = null;

        document.getElementById('informations-commune').style.display = 'none';

        console.log('Retour au département :', window.departementSelectionneCode);
        return;
    }

    // Retour département -> région
    if (departementSelectionne !== null) {
        departementsRegionSelectionnee.forEach(departement => {
            departement.style.display = '';
        });

        retirerGroupeZoom(groupeZoomDepartement, departementSelectionne);
        groupeZoomDepartement = null;

        departementSelectionne.querySelectorAll('path').forEach(path => {
            retablirCouleur(path);
        });

        departementSelectionne = null;
        window.departementSelectionneCode = null;
        window.communeSelectionnee = null;

        titreCarte.textContent = regionSelectionnee.getAttribute('inkscape:label');

        console.log('Retour à la région :', window.regionSelectionneeCode);
        return;
    }

    // Retour région -> France
    if (regionSelectionnee !== null) {
        retirerGroupeZoom(groupeZoomRegion, regionSelectionnee);
        groupeZoomRegion = null;

        const regions = carte.querySelectorAll(':scope > g');

        regions.forEach(region => {
            region.style.display = '';
        });

        departementsRegionSelectionnee.forEach(departement => {
            departement.style.display = '';
        });

        departementsRegionSelectionnee = [];

        regionSelectionnee = null;
        carteEnZoom = false;

        window.regionSelectionneeCode = null;
        window.departementSelectionneCode = null;
        window.communeSelectionnee = null;
        window.cartefrance = true;

        boutonRetour.style.display = 'none';
        titreCarte.textContent = 'France';

        console.log('Toutes les sélections ont été réinitialisées');
    }
}

// #endregion

// #region Informations de la commune

async function chargerInformationsCommune(codeINSEE) {

    const informations = document.getElementById('informations-commune');

    try {

        const response = await fetch(
            `/france-municipale/assets/inc/donne_carte.php?code=${encodeURIComponent(codeINSEE)}`
        );

        if (!response.ok) {
            const erreur = await response.json();
            console.error('Erreur PHP :', erreur);
            throw new Error(erreur.erreur);
        }

        const donnees = await response.json();
        console.log('Données reçues du PHP :', donnees);

        document.getElementById('info-nom').textContent = donnees.nom;
        document.getElementById('info-insee').textContent = donnees.insee;
        document.getElementById('info-population').textContent =
            donnees.population != null
                ? Number(donnees.population).toLocaleString('fr-FR') + ' habitants'
                : 'Non renseignée';
        document.getElementById('info-maire').textContent = donnees.maire;
        document.getElementById('info-sieges').textContent =
            donnees.sieges ?? 'Non renseigné';

        informations.style.display = 'grid';

    } catch (erreur) {

        console.error('Erreur :', erreur);

    }

}

// #endregion

window.communeSelectionnee = null;
window.regionSelectionneeCode = null;
window.departementSelectionneCode = null;
window.cartefrance = true;
