let viewBoxInitial;
let carteEnZoom = false;
let regionSelectionnee = null;
let departementSelectionne = null;
let communeSelectionnee = null;
let groupeZoomRegion = null;
let groupeZoomDepartement = null;
let departementsRegionSelectionnee = [];
let regionsCarte = [];
let departementsCarte = [];

// #region Gestion des couleurs

function changerCouleur(element, couleur) {
    element.style.setProperty('fill', 'var(--couleur-selection-carte)', 'important');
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
    console.log('Chargement de la carte');

    const response = await fetch('/france-municipale/assets/communes/France_communes.svg');

    if (!response.ok) {
        console.error('Erreur lors du chargement de la carte :', response.statusText);
        return;
    }

    const svg = await response.text();
    const carteContenu = document.getElementById('carte-contenu');

    carteContenu.innerHTML = svg;

    InteractionsCarte();
    initialiserRechercheCommune();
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

    regionsCarte = Array.from(carte.children).filter(element => {
        return element.localName === 'g';
    });

    const regions = regionsCarte;

    departementsCarte = regionsCarte.flatMap(region => {
        return Array.from(region.children).filter(element => {
            return element.localName === 'g';
        });
    });

    const titreCarte = document.getElementById('carte-titre');

    regions.forEach(region => {
        const departements = Array.from(region.children).filter(enfant => {
            return enfant.localName === 'g';
        });

        departements.forEach(departement => {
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

            departement.addEventListener('click', event => {
                if (!carteEnZoom || departementSelectionne !== null) {
                    return;
                }

                event.stopPropagation();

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

                titreCarte.textContent =
                    `${departement.getAttribute('inkscape:label')} (${departement.id})`;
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

                commune.addEventListener('click', event => {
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
        });
    });

    regions.forEach(region => {
        region.addEventListener('mouseenter', () => {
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
            titreCarte.textContent = region.getAttribute('inkscape:label');
            carteEnZoom = true;
            boutonRetour.style.display = 'block';
        });
    });
}

// #endregion

// #region Réinitialisation de la carte

function reinitialiserCarte() {
    const carteContenu = document.getElementById('carte-contenu');
    const carte = carteContenu.querySelector('svg');
    const boutonRetour = document.getElementById('retour-carte');
    const titreCarte = document.getElementById('carte-titre');

    if (departementSelectionne !== null) {
        document.getElementById('informations-commune').style.display = 'none';

        departementsRegionSelectionnee.forEach(departement => {
            departement.style.display = '';
        });

        if (communeSelectionnee !== null) {
            const ancienneCommune = carte.querySelector(
                `#${CSS.escape(communeSelectionnee)}`
            );

            if (ancienneCommune) {
                retablirCouleur(ancienneCommune);
            }
        }

        communeSelectionnee = null;
        window.communeSelectionnee = null;

        retirerGroupeZoom(groupeZoomDepartement, departementSelectionne);
        groupeZoomDepartement = null;

        departementSelectionne.querySelectorAll('path').forEach(path => {
            retablirCouleur(path);
        });

        departementSelectionne = null;

        titreCarte.textContent = regionSelectionnee.getAttribute('inkscape:label');

        return;
    }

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

        boutonRetour.style.display = 'none';
        titreCarte.textContent = 'France';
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
            donnees.population.toLocaleString('fr-FR') + ' habitants';

        document.getElementById('info-maire').textContent = donnees.maire;

        document.getElementById('info-sieges').textContent =
            donnees.sieges ?? 'Non renseigné';

        informations.style.display = 'grid';

    } catch (erreur) {
        console.error('Erreur :', erreur);
    }
}

// #endregion

// #region Recherche de communes

function initialiserRechercheCommune() {
    const svg = document.querySelector('#carte-contenu svg');
    const recherche = document.getElementById('recherche-commune');
    const resultats = document.querySelector('.resultats-recherche');

    if (!svg || !recherche || !resultats) {
        console.error('Éléments de recherche introuvables.');
        return;
    }

    const cheminsCommunes = svg.querySelectorAll('path[id]');
    const communes = [];

    cheminsCommunes.forEach(element => {
        const label = element.getAttribute('inkscape:label');

        if (!label) {
            return;
        }

        const correspondance = label.match(/^(\S+)\s+(.+?)\s+(\d+)$/);

        if (!correspondance) {
            return;
        }

        communes.push({
            code: element.id,
            nom: correspondance[2],
            population: correspondance[3],
            element: element
        });
    });

    function normaliserTexte(texte) {
        return texte
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    recherche.addEventListener('input', () => {
        const texteRecherche = normaliserTexte(recherche.value);

        resultats.innerHTML = '';

        if (texteRecherche.length === 0) {
            resultats.style.display = 'none';
            return;
        }

        const communesTrouvees = communes.filter(commune => {
            const nom = normaliserTexte(commune.nom);
            const code = normaliserTexte(commune.code);

            return nom.includes(texteRecherche) || code.includes(texteRecherche);
        }).slice(0, 10);

        if (communesTrouvees.length === 0) {
            resultats.style.display = 'none';
            return;
        }

        communesTrouvees.forEach(commune => {
            const resultat = document.createElement('div');

            resultat.classList.add('resultat-recherche');
            resultat.textContent = `${commune.nom} (${commune.code})`;

            resultat.addEventListener('click', () => {
                recherche.value = commune.nom;
                resultats.style.display = 'none';
                selectionnerCommune(commune);
            });

            resultats.appendChild(resultat);
        });

        resultats.style.display = 'block';
    });

    document.addEventListener('click', event => {
        if (
            !recherche.contains(event.target) &&
            !resultats.contains(event.target)
        ) {
            resultats.style.display = 'none';
        }
    });
}

function selectionnerCommune(commune) {
    console.log('Commune recherchée :', commune.code);

    const svg = document.querySelector('#carte-contenu svg');

    if (!svg) {
        console.error('Carte SVG introuvable.');
        return;
    }

    const regions = regionsCarte;

    const region = regions.find(element => {
        return element.contains(commune.element);
    });

    if (!region) {
        console.error('Région introuvable pour cette commune.');
        return;
    }

    const departement = departementsCarte.find(element => {
        return element.contains(commune.element);
    });

    if (!departement) {
        console.error('Département introuvable pour cette commune.');
        return;
    }

    if (regionSelectionnee !== null && regionSelectionnee !== region) {
        if (departementSelectionne !== null) {
            reinitialiserCarte();
        }

        reinitialiserCarte();
    } else if (
        departementSelectionne !== null &&
        departementSelectionne !== departement
    ) {
        reinitialiserCarte();
    }

    if (regionSelectionnee === null) {
        region.dispatchEvent(new MouseEvent('click', {
            bubbles: true
        }));

        if (regionSelectionnee !== region) {
            console.error('Échec du zoom régional.');
            return;
        }
    }

    if (departementSelectionne === null) {
        departement.dispatchEvent(new MouseEvent('click', {
            bubbles: true
        }));

        if (departementSelectionne !== departement) {
            console.error('Échec du zoom départemental.');
            return;
        }
    }

    commune.element.dispatchEvent(new MouseEvent('click', {
        bubbles: true
    }));

    if (communeSelectionnee !== commune.code) {
        console.error('Échec de la sélection de la commune.');
        return;
    }

    console.log('Commune sélectionnée avec succès :', commune.code);
}

// #endregion

window.communeSelectionnee = null;
