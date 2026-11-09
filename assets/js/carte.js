document.addEventListener('DOMContentLoaded', async () => {

    const conteneurCarte = document.querySelector('.carte-interactive');
    const chargement = document.getElementById('carte-chargement');

    if (!conteneurCarte) return;

    try {

        const reponse = await fetch(
            '/france-municipale/assets/communes/France_communes.svg'
        );

        if (!reponse.ok) {
            throw new Error(`Erreur HTTP : ${reponse.status}`);
        }

        const svgTexte = await reponse.text();

        const parseur = new DOMParser();

        const documentSVG = parseur.parseFromString(
            svgTexte,
            'image/svg+xml'
        );

        const erreurXML = documentSVG.querySelector('parsererror');

        if (erreurXML) {
            throw new Error('Le fichier SVG contient une erreur XML.');
        }

        const svg = documentSVG.documentElement;

        if (svg.localName !== 'svg') {
            throw new Error('Le document chargé ne contient pas de SVG.');
        }

        const svgImporte = document.importNode(svg, true);

        conteneurCarte.appendChild(svgImporte);

        if (chargement) {
            chargement.remove();
        }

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

    const carte = document.querySelector('.carte-interactive svg');
    const cartePage = document.querySelector('.carte-page');
    const titreCarte = document.getElementById('carte-titre');
    const boutonRetour = document.getElementById('carte-retour');

    const namespaceInkscape = 'http://www.inkscape.org/namespaces/inkscape';

    if (!carte || !cartePage || !titreCarte || !boutonRetour) {
        console.error('Un élément nécessaire à la carte interactive est introuvable.');
        return;
    }

    const viewBoxInitialTexte = carte.getAttribute('viewBox');

    const viewBoxInitial = viewBoxInitialTexte.trim().split(/[\s,]+/).map(Number);

    const rapportInitial = viewBoxInitial[2] / viewBoxInitial[3];

    let niveauCarte = 'france';

    let regionSelectionnee = null;
    let departementSelectionne = null;
    let metropoleSelectionnee = null;

    let elementSurvole = null;
    let communeSelectionnee = null;

    const historique = [];

    const fiche = document.createElement('aside');

    fiche.id = 'carte-fiche-commune';
    fiche.className = 'carte-fiche-commune';
    fiche.hidden = true;

    const blocNom = document.createElement('div');
    blocNom.className = 'carte-fiche-nom';

    const nomCommune = document.createElement('h2');
    nomCommune.id = 'carte-fiche-nom';

    blocNom.appendChild(nomCommune);

    const blocCode = document.createElement('div');
    blocCode.className = 'carte-fiche-code';

    const titreCode = document.createElement('span');
    titreCode.textContent = 'Code INSEE';

    const codeCommune = document.createElement('p');
    codeCommune.id = 'carte-fiche-code';

    blocCode.append(titreCode, codeCommune);

    const blocPopulation = document.createElement('div');
    blocPopulation.className = 'carte-fiche-population';

    const titrePopulation = document.createElement('span');
    titrePopulation.textContent = 'Population';

    const populationCommune = document.createElement('p');
    populationCommune.id = 'carte-fiche-population';

    blocPopulation.append(titrePopulation, populationCommune);

    fiche.append(blocNom, blocCode, blocPopulation);

    cartePage.appendChild(fiche);

    function lireLabel(element) {

        return element.getAttributeNS(namespaceInkscape, 'label') ||
            element.getAttribute('inkscape:label') || '';
    }

    function estUnGroupe(element) {

        return element && element.localName === 'g';
    }

    function obtenirNomElement(element) {

        return lireLabel(element).trim() || element.id || 'Territoire';
    }

    function obtenirElementDirect(element, parent) {

        if (!element || !parent || element === parent) return null;

        let courant = element;

        while (courant && courant.parentElement !== parent) {

            courant = courant.parentElement;

            if (!courant) return null;
        }

        return courant;
    }

    function obtenirPath(element) {

        let courant = element;

        while (courant && courant !== carte) {

            if (courant.localName === 'path') {
                return courant;
            }

            courant = courant.parentElement;
        }

        return null;
    }

    function trouverGroupeMetropole(departement) {

        if (!departement) return null;

        return Array.from(departement.children).find(element =>
            estUnGroupe(element) &&
            (
                element.id.startsWith('M_') ||
                lireLabel(element).toLowerCase().includes('métropole')
            )
        ) || null;
    }

    function obtenirInfosCommune(path) {

        const label = lireLabel(path).trim();

        const correspondance = label.match(/^([A-Za-z0-9]{5})\s+(.+)$/);

        if (!correspondance) return null;

        const code = correspondance[1];

        let reste = correspondance[2].trim();

        let population = '';

        const correspondancePopulation = reste.match(/^(.*?)\s+([\d\s]+)$/);

        if (correspondancePopulation) {

            reste = correspondancePopulation[1].trim();

            population = correspondancePopulation[2].replace(/\s/g, '');
        }

        if (!reste) return null;

        if (population && !Number.isNaN(Number(population))) {

            population = new Intl.NumberFormat('fr-FR').format(Number(population));

        } else {

            population = 'Non renseignée';
        }

        return {
            nom: reste,
            code: code,
            population: population
        };
    }

    function afficherFicheCommune(path) {

        const informations = obtenirInfosCommune(path);

        if (!informations) return;

        nomCommune.textContent = informations.nom;

        codeCommune.textContent = informations.code;

        populationCommune.textContent = informations.population;

        fiche.hidden = false;

        cartePage.classList.add('carte-avec-fiche');
    }

    function fermerFicheCommune() {

        fiche.hidden = true;

        cartePage.classList.remove('carte-avec-fiche');
    }

    function selectionnerCommune(path) {

        if (!path) return;

        if (communeSelectionnee === path) return;

        effacerSelectionCommune();

        communeSelectionnee = path;

        communeSelectionnee.classList.add(
            'carte-commune-selectionnee'
        );
    }

    function effacerSelectionCommune() {

        if (communeSelectionnee) {

            communeSelectionnee.classList.remove(
                'carte-commune-selectionnee'
            );
        }

        communeSelectionnee = null;
    }

    function effacerSurvol() {

        if (elementSurvole) {

            elementSurvole.classList.remove('carte-survolee');
        }

        elementSurvole = null;
    }

    function obtenirContenantActif() {

        if (niveauCarte === 'france') return carte;

        if (niveauCarte === 'region') return regionSelectionnee;

        if (niveauCarte === 'departement') return departementSelectionne;

        if (niveauCarte === 'metropole') return metropoleSelectionnee;

        return null;
    }

    function masquerFreres(element, uniquementGroupes = true) {

        if (!element || !element.parentElement) return;

        Array.from(element.parentElement.children).forEach(frere => {

            if (frere === element) return;

            if (uniquementGroupes && !estUnGroupe(frere)) return;

            frere.classList.add('carte-masquee');
        });
    }

    function retirerMasquage() {

        carte.querySelectorAll('.carte-masquee').forEach(element => {

            element.classList.remove('carte-masquee');
        });
    }

    function appliquerFiltrageCarte() {

        retirerMasquage();

        if (niveauCarte === 'france') return;

        if (niveauCarte === 'region') {

            masquerFreres(regionSelectionnee);

            return;
        }

        const region = obtenirElementDirect(
            departementSelectionne,
            carte
        );

        if (region) {
            masquerFreres(region);
        }

        if (niveauCarte === 'departement') {

            masquerFreres(departementSelectionne);

            return;
        }

        if (niveauCarte === 'metropole') {

            masquerFreres(departementSelectionne);

            masquerFreres(metropoleSelectionnee, false);
        }
    }

    function sauvegarderEtat() {

        historique.push({

            niveau: niveauCarte,

            region: regionSelectionnee,

            departement: departementSelectionne,

            metropole: metropoleSelectionnee,

            viewBox: carte.getAttribute('viewBox')
        });
    }

    function restaurerEtat(etat) {

        effacerSurvol();

        effacerSelectionCommune();

        fermerFicheCommune();

        niveauCarte = etat.niveau;

        regionSelectionnee = etat.region;

        departementSelectionne = etat.departement;

        metropoleSelectionnee = etat.metropole;

        carte.setAttribute('viewBox', etat.viewBox);

        mettreAJourInterface();
    }

    function mettreAJourInterface() {

        boutonRetour.hidden = niveauCarte === 'france';

        if (niveauCarte === 'france') {

            titreCarte.textContent = 'Carte Interactive de France';

        } else if (niveauCarte === 'region') {

            titreCarte.textContent =
                'Carte Interactive ' + obtenirNomElement(regionSelectionnee);

        } else if (niveauCarte === 'departement') {

            titreCarte.textContent =
                'Carte Interactive ' + obtenirNomElement(departementSelectionne);

        } else if (niveauCarte === 'metropole') {

            titreCarte.textContent =
                'Carte Interactive ' + obtenirNomElement(metropoleSelectionnee);
        }

        appliquerFiltrageCarte();
    }

    function zoomerSurElement(element) {

        if (!element) return;

        try {

            const boite = element.getBBox();

            if (!boite.width || !boite.height) return;

            const matriceElement = element.getCTM();

            const matriceCarte = carte.getCTM();

            if (!matriceElement || !matriceCarte) return;

            const matrice = matriceCarte.inverse().multiply(matriceElement);

            const coins = [

                [boite.x, boite.y],

                [boite.x + boite.width, boite.y],

                [boite.x, boite.y + boite.height],

                [boite.x + boite.width, boite.y + boite.height]

            ].map(([x, y]) => {

                const point = carte.createSVGPoint();

                point.x = x;

                point.y = y;

                return point.matrixTransform(matrice);
            });

            const minX = Math.min(...coins.map(point => point.x));

            const maxX = Math.max(...coins.map(point => point.x));

            const minY = Math.min(...coins.map(point => point.y));

            const maxY = Math.max(...coins.map(point => point.y));

            const largeurBoite = maxX - minX;

            const hauteurBoite = maxY - minY;

            if (!largeurBoite || !hauteurBoite) return;

            const marge = 1.12;

            let largeur = largeurBoite * marge;

            let hauteur = hauteurBoite * marge;

            if (largeur / hauteur < rapportInitial) {

                largeur = hauteur * rapportInitial;

            } else {

                hauteur = largeur / rapportInitial;
            }

            const centreX = (minX + maxX) / 2;

            const centreY = (minY + maxY) / 2;

            carte.setAttribute('viewBox', [

                centreX - largeur / 2,

                centreY - hauteur / 2,

                largeur,

                hauteur

            ].join(' '));

        } catch (erreur) {

            console.error('Impossible de zoomer sur cet élément :', erreur);
        }
    }

    function afficherFrance() {

        effacerSurvol();

        effacerSelectionCommune();

        fermerFicheCommune();

        niveauCarte = 'france';

        regionSelectionnee = null;

        departementSelectionne = null;

        metropoleSelectionnee = null;

        carte.setAttribute('viewBox', viewBoxInitialTexte);

        historique.length = 0;

        mettreAJourInterface();
    }

    function afficherRegion(region) {

        effacerSurvol();

        effacerSelectionCommune();

        fermerFicheCommune();

        niveauCarte = 'region';

        regionSelectionnee = region;

        departementSelectionne = null;

        metropoleSelectionnee = null;

        zoomerSurElement(region);

        mettreAJourInterface();
    }

    function afficherDepartement(departement) {

        effacerSurvol();

        effacerSelectionCommune();

        fermerFicheCommune();

        niveauCarte = 'departement';

        departementSelectionne = departement;

        metropoleSelectionnee = trouverGroupeMetropole(departement);

        zoomerSurElement(departement);

        mettreAJourInterface();
    }

    function afficherMetropole(metropole) {

        effacerSurvol();

        effacerSelectionCommune();

        fermerFicheCommune();

        niveauCarte = 'metropole';

        metropoleSelectionnee = metropole;

        zoomerSurElement(metropole);

        mettreAJourInterface();
    }

    function revenirEnArriere() {

        if (!historique.length) return;

        restaurerEtat(historique.pop());
    }

    boutonRetour.addEventListener('click', revenirEnArriere);

    carte.addEventListener('click', event => {

        const cible = event.target;

        if (niveauCarte === 'france') {

            const region = obtenirElementDirect(cible, carte);

            if (estUnGroupe(region)) {

                sauvegarderEtat();

                afficherRegion(region);
            }

            return;
        }

        if (niveauCarte === 'region') {

            const departement = obtenirElementDirect(
                cible,
                regionSelectionnee
            );

            if (estUnGroupe(departement)) {

                sauvegarderEtat();

                afficherDepartement(departement);
            }

            return;
        }

        if (niveauCarte === 'departement') {

            if (
                metropoleSelectionnee &&
                metropoleSelectionnee.contains(cible)
            ) {

                sauvegarderEtat();

                afficherMetropole(metropoleSelectionnee);

                return;
            }

            const path = obtenirPath(cible);

            if (
                path &&
                departementSelectionne.contains(path)
            ) {

                selectionnerCommune(path);

                afficherFicheCommune(path);
            }

            return;
        }

        if (niveauCarte === 'metropole') {

            const path = obtenirPath(cible);

            if (
                path &&
                metropoleSelectionnee.contains(path)
            ) {

                selectionnerCommune(path);

                afficherFicheCommune(path);
            }
        }
    });

    carte.addEventListener('pointermove', event => {

        const contenant = obtenirContenantActif();

        if (!contenant) return;

        const elementDirect = obtenirElementDirect(
            event.target,
            contenant
        );

        let nouvelElementSurvole = estUnGroupe(elementDirect)
            ? elementDirect
            : null;

        if (
            niveauCarte === 'departement' &&
            nouvelElementSurvole !== metropoleSelectionnee
        ) {

            nouvelElementSurvole = null;
        }

        if (nouvelElementSurvole === elementSurvole) return;

        effacerSurvol();

        elementSurvole = nouvelElementSurvole;

        if (elementSurvole) {

            elementSurvole.classList.add('carte-survolee');
        }
    });

    carte.addEventListener('pointerleave', effacerSurvol);

    afficherFrance();

});