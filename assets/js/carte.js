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

    const carte = conteneurCarte.querySelector('svg');
    const cartePage = document.querySelector('.carte-page');
    const titreCarte = document.getElementById('carte-titre');
    const boutonRetour = document.getElementById('carte-retour');
    const boutonSubdivisions = document.getElementById('carte-subdivisions');
    const champRecherche = document.getElementById('carte-recherche-input');
    const listeResultats = document.getElementById('carte-recherche-resultats');

    const namespaceInkscape = 'http://www.inkscape.org/namespaces/inkscape';

    if (!carte || !cartePage || !titreCarte || !boutonRetour || !boutonSubdivisions) {
        console.error('Un élément nécessaire à la carte interactive est introuvable.');
        return;
    }

    const viewBoxInitialTexte = carte.getAttribute('viewBox');

    if (!viewBoxInitialTexte) {
        console.error('Le SVG ne possède pas de viewBox.');
        return;
    }

    const viewBoxInitial = viewBoxInitialTexte.trim().split(/[\s,]+/).map(Number);
    const rapportInitial = viewBoxInitial[2] / viewBoxInitial[3];

    let niveauCarte = 'france';
    let regionSelectionnee = null;
    let departementSelectionne = null;
    let metropoleSelectionnee = null;
    let elementSurvole = null;
    let communeSelectionnee = null;
    let contexteSubdivision = null;

    const historique = [];
    let communesIndex = [];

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

    // #region Fonctions générales

    function lireLabel(element) {
        return element.getAttributeNS(namespaceInkscape, 'label') ||
            element.getAttribute('inkscape:label') || '';
    }

    function estUnGroupe(element) {
        return Boolean(element && element.localName === 'g');
    }

    function obtenirNomElement(element) {
        return lireLabel(element).trim() || element.id || 'Territoire';
    }

    function obtenirElementDirect(element, parent) {
        if (!element || !parent || element === parent) return null;

        let courant = element;

        while (courant && courant.parentElement !== parent) {
            courant = courant.parentElement;
        }

        return courant || null;
    }

    function obtenirPath(element) {
        let courant = element;

        while (courant && courant !== carte) {
            if (courant.localName === 'path') return courant;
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
        const correspondance = label.match(/^([A-Za-z0-9-]{5,12})\s+(.+)$/);

        if (!correspondance) {
            return {
                nom: label || path.id || 'Subdivision',
                code: path.id || 'Non renseigné',
                population: 'Non renseignée'
            };
        }

        const code = correspondance[1];
        let reste = correspondance[2].trim();
        let population = '';

        const correspondancePopulation = reste.match(/^(.*?)\s+([\d\s]+)$/);

        if (correspondancePopulation) {
            reste = correspondancePopulation[1].trim();
            population = correspondancePopulation[2].replace(/\s/g, '');
        }

        if (population && !Number.isNaN(Number(population))) {
            population = new Intl.NumberFormat('fr-FR').format(Number(population));
        } else {
            population = 'Non renseignée';
        }

        return {
            nom: reste || label,
            code,
            population
        };
    }

    // #endregion

    // #region Fiche commune

    function afficherFicheCommune(path) {
        const informations = obtenirInfosCommune(path);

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

    function effacerSelectionCommune() {
        if (communeSelectionnee) {
            communeSelectionnee.classList.remove('carte-commune-selectionnee');
        }

        communeSelectionnee = null;
    }

    function selectionnerCommune(path) {
        if (!path || communeSelectionnee === path) return;

        effacerSelectionCommune();

        communeSelectionnee = path;
        communeSelectionnee.classList.add('carte-commune-selectionnee');
    }

    // #endregion

    // #region Survol

    function effacerSurvol() {
        if (elementSurvole) {
            elementSurvole.classList.remove('carte-survolee');
        }

        elementSurvole = null;
    }

    // #endregion

    // #region Subdivisions

    function trouverContexteSubdivision(path) {
        let expression = null;
        let libelle = '';
        let type = '';

        if (path.id === '75056') {
            expression = /^751(?:0[1-9]|1[0-9]|20|CT)$/;
            libelle = 'les arrondissements de Paris';
            type = 'arrondissements';
        } else if (path.id === '69123') {
            expression = /^6938[1-9]$/;
            libelle = 'les arrondissements de Lyon';
            type = 'arrondissements';
        } else if (path.id === '13055') {
            expression = /^13055-(?:I|II|III|IV|V|VI|VII|VIII)$/;
            libelle = 'les secteurs de Marseille';
            type = 'secteurs';
        } else {
            return null;
        }

        const parent = path.parentElement;

        const subdivisions = Array.from(parent.querySelectorAll(':scope > path')).filter(element =>
            expression.test(element.id)
        );

        if (!subdivisions.length) return null;

        return {
            mainPath: path,
            subdivisions,
            libelle,
            type,
            actif: false
        };
    }

    function actualiserBoutonSubdivisions() {
        if (!contexteSubdivision) {
            boutonSubdivisions.hidden = true;
            boutonSubdivisions.textContent = 'Afficher les subdivisions';
            boutonSubdivisions.setAttribute('aria-pressed', 'false');
            return;
        }

        boutonSubdivisions.hidden = false;

        boutonSubdivisions.textContent = contexteSubdivision.actif
            ? 'Masquer ' + contexteSubdivision.libelle
            : 'Afficher ' + contexteSubdivision.libelle;

        boutonSubdivisions.setAttribute('aria-pressed', String(contexteSubdivision.actif));
    }

    function definirVisibiliteCheminVille(contexte, subdivisionsVisibles) {
        if (!contexte || !contexte.mainPath) return;

        contexte.mainPath.style.visibility = subdivisionsVisibles ? 'hidden' : '';
        contexte.mainPath.style.pointerEvents = subdivisionsVisibles ? 'none' : '';
    }

    function effacerContexteSubdivision() {
        if (contexteSubdivision) {
            definirVisibiliteCheminVille(contexteSubdivision, false);

            contexteSubdivision.mainPath.classList.remove('carte-subdivisions-masque');
        }

        contexteSubdivision = null;
        actualiserBoutonSubdivisions();
    }

    function gererSelectionPath(path) {
        if (!path) return;

        if (
            contexteSubdivision &&
            contexteSubdivision.actif &&
            contexteSubdivision.subdivisions.includes(path)
        ) {
            selectionnerCommune(path);
            afficherFicheCommune(path);
            actualiserBoutonSubdivisions();
            return;
        }

        effacerContexteSubdivision();
        effacerSelectionCommune();

        const nouveauContexte = trouverContexteSubdivision(path);

        if (nouveauContexte) {
            contexteSubdivision = nouveauContexte;
            contexteSubdivision.actif = true;

            // Le chemin de la ville est masqué pour laisser les subdivisions visibles.
            definirVisibiliteCheminVille(contexteSubdivision, true);

            afficherFicheCommune(path);
        } else {
            selectionnerCommune(path);
            afficherFicheCommune(path);
        }

        actualiserBoutonSubdivisions();
    }

    function basculerSubdivisions() {
        if (!contexteSubdivision) return;

        contexteSubdivision.actif = !contexteSubdivision.actif;

        effacerSelectionCommune();
        fermerFicheCommune();

        definirVisibiliteCheminVille(contexteSubdivision, contexteSubdivision.actif);

        actualiserBoutonSubdivisions();
    }

    // #endregion

    // #region Navigation et filtrage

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

        const region = obtenirElementDirect(departementSelectionne, carte);

        if (region) masquerFreres(region);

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
        effacerContexteSubdivision();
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
            titreCarte.textContent = 'Carte Interactive ' + obtenirNomElement(regionSelectionnee);
        } else if (niveauCarte === 'departement') {
            titreCarte.textContent = 'Carte Interactive ' + obtenirNomElement(departementSelectionne);
        } else if (niveauCarte === 'metropole') {
            titreCarte.textContent = 'Carte Interactive ' + obtenirNomElement(metropoleSelectionnee);
        }

        appliquerFiltrageCarte();
    }

    // #endregion

    // #region Zoom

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

    // #endregion

    // #region Affichage des niveaux de carte

    function afficherFrance() {
        effacerSurvol();
        effacerSelectionCommune();
        effacerContexteSubdivision();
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
        effacerContexteSubdivision();
        fermerFicheCommune();

        niveauCarte = 'region';
        regionSelectionnee = region;
        departementSelectionne = null;
        metropoleSelectionnee = null;

        mettreAJourInterface();
        zoomerSurElement(region);
    }

    function afficherDepartement(departement) {
        effacerSurvol();
        effacerSelectionCommune();
        effacerContexteSubdivision();
        fermerFicheCommune();

        niveauCarte = 'departement';
        departementSelectionne = departement;
        metropoleSelectionnee = trouverGroupeMetropole(departement);

        mettreAJourInterface();
        zoomerSurElement(departement);
    }

    function afficherMetropole(metropole) {
        effacerSurvol();
        effacerSelectionCommune();
        effacerContexteSubdivision();
        fermerFicheCommune();

        niveauCarte = 'metropole';
        metropoleSelectionnee = metropole;

        mettreAJourInterface();
        zoomerSurElement(metropole);
    }

    function revenirEnArriere() {
        if (!historique.length) return;

        restaurerEtat(historique.pop());
    }

    // #endregion

    // #region Recherche des communes

    function normaliserTexte(texte) {
        return String(texte || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function obtenirCodeCommune(path) {
        const informations = obtenirInfosCommune(path);

        if (/^[0-9A-Za-z-]{5,12}$/.test(informations.code)) {
            return informations.code;
        }

        if (/^[0-9A-Za-z-]{5,12}$/.test(path.id)) {
            return path.id;
        }

        const label = lireLabel(path);
        const correspondance = label.match(/^([0-9A-Za-z-]{5,12})\s+/);

        return correspondance ? correspondance[1] : '';
    }

    function construireIndexCommunes() {
        communesIndex = [];

        carte.querySelectorAll('path').forEach(path => {
            const informations = obtenirInfosCommune(path);
            const code = obtenirCodeCommune(path);

            if (!code) return;

            communesIndex.push({
                path,
                code,
                nom: informations.nom,
                population: informations.population,
                nomNormalise: normaliserTexte(informations.nom),
                codeNormalise: normaliserTexte(code)
            });
        });

        console.info(`${communesIndex.length} communes indexées pour la recherche.`);
    }

    function afficherResultatsRecherche(resultats) {
        if (!listeResultats) return;

        listeResultats.replaceChildren();

        if (!resultats.length) {
            const message = document.createElement('div');

            message.className = 'carte-recherche-vide';
            message.textContent = 'Aucune commune trouvée.';

            listeResultats.appendChild(message);
            listeResultats.hidden = false;

            return;
        }

        resultats.forEach(commune => {
            const bouton = document.createElement('button');

            bouton.type = 'button';
            bouton.className = 'carte-recherche-resultat';

            const nom = document.createElement('span');
            nom.className = 'carte-recherche-resultat-nom';
            nom.textContent = commune.nom;

            const code = document.createElement('span');
            code.className = 'carte-recherche-resultat-code';
            code.textContent = commune.code;

            bouton.append(nom, code);

            bouton.addEventListener('click', () => {
                selectionnerCommuneDepuisRecherche(commune);
            });

            listeResultats.appendChild(bouton);
        });

        listeResultats.hidden = false;
    }

    function rechercherCommunes(texte) {
        const recherche = normaliserTexte(texte);

        if (recherche.length < 2) {
            if (listeResultats) {
                listeResultats.replaceChildren();
                listeResultats.hidden = true;
            }

            return;
        }

        const resultats = communesIndex
            .filter(commune =>
                commune.nomNormalise.includes(recherche) ||
                commune.codeNormalise.includes(recherche)
            )
            .sort((a, b) => {
                const aCommence = a.nomNormalise.startsWith(recherche) ||
                    a.codeNormalise.startsWith(recherche);

                const bCommence = b.nomNormalise.startsWith(recherche) ||
                    b.codeNormalise.startsWith(recherche);

                return Number(bCommence) - Number(aCommence) ||
                    a.nom.localeCompare(b.nom, 'fr');
            })
            .slice(0, 12);

        afficherResultatsRecherche(resultats);
    }

    function trouverParentsCommune(path) {
        let region = null;
        let departement = null;
        let metropole = null;

        let courant = path;

        while (courant && courant.parentElement !== carte) {
            courant = courant.parentElement;
        }

        if (!courant || courant.parentElement !== carte) {
            console.error('Impossible de retrouver la région de cette commune.', path);
            return null;
        }

        region = courant;

        departement = obtenirElementDirect(path, region);

        if (!estUnGroupe(departement)) {
            console.error('Impossible de retrouver le département de cette commune.', path);
            return null;
        }

        const elementDansDepartement = obtenirElementDirect(path, departement);

        if (
            estUnGroupe(elementDansDepartement) &&
            (
                elementDansDepartement.id.startsWith('M_') ||
                lireLabel(elementDansDepartement).toLowerCase().includes('métropole')
            )
        ) {
            metropole = elementDansDepartement;
        }

        return {
            region,
            departement,
            metropole
        };
    }

    function selectionnerCommuneDepuisRecherche(commune) {
        if (!commune || !commune.path) return;

        const path = commune.path;
        const parents = trouverParentsCommune(path);

        if (!parents) {
            console.error(
                'Impossible de retrouver le département de cette commune.',
                path
            );
            return;
        }

        sauvegarderEtat();

        retirerMasquage();

        effacerSurvol();
        effacerSelectionCommune();
        effacerContexteSubdivision();
        fermerFicheCommune();

        regionSelectionnee = parents.region;
        departementSelectionne = parents.departement;

        metropoleSelectionnee = parents.metropole || trouverGroupeMetropole(parents.departement);

        niveauCarte = metropoleSelectionnee && metropoleSelectionnee.contains(path)
            ? 'metropole'
            : 'departement';

        mettreAJourInterface();

        if (niveauCarte === 'metropole') {
            zoomerSurElement(metropoleSelectionnee);
        } else {
            zoomerSurElement(departementSelectionne);
        }

        selectionnerCommune(path);
        afficherFicheCommune(path);

        if (listeResultats) {
            listeResultats.replaceChildren();
            listeResultats.hidden = true;
        }

        if (champRecherche) {
            champRecherche.value = commune.nom;
            champRecherche.blur();
        }

        actualiserBoutonSubdivisions();
    }

    function initialiserRechercheCommunes() {
        if (!champRecherche || !listeResultats) {
            console.warn('Les éléments HTML de la recherche de communes sont introuvables.');
            return;
        }

        construireIndexCommunes();

        champRecherche.addEventListener('input', () => {
            rechercherCommunes(champRecherche.value);
        });

        champRecherche.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                listeResultats.replaceChildren();
                listeResultats.hidden = true;
            }

            if (event.key === 'Enter') {
                const premierResultat = listeResultats.querySelector('button');

                if (premierResultat) {
                    event.preventDefault();
                    premierResultat.click();
                }
            }
        });

        document.addEventListener('click', event => {
            if (
                !event.target.closest('.carte-recherche') &&
                !event.target.closest('#carte-recherche-resultats')
            ) {
                listeResultats.hidden = true;
            }
        });
    }

    // #endregion

    // #region Événements de la carte

    boutonRetour.addEventListener('click', revenirEnArriere);
    boutonSubdivisions.addEventListener('click', basculerSubdivisions);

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
            const departement = obtenirElementDirect(cible, regionSelectionnee);

            if (estUnGroupe(departement)) {
                sauvegarderEtat();
                afficherDepartement(departement);
            }

            return;
        }

        if (niveauCarte === 'departement') {
            if (metropoleSelectionnee && metropoleSelectionnee.contains(cible)) {
                sauvegarderEtat();
                afficherMetropole(metropoleSelectionnee);
                return;
            }

            const path = obtenirPath(cible);

            if (path && departementSelectionne.contains(path)) {
                gererSelectionPath(path);
            }

            return;
        }

        if (niveauCarte === 'metropole') {
            const path = obtenirPath(cible);

            if (path && metropoleSelectionnee.contains(path)) {
                gererSelectionPath(path);
            }
        }
    });

    carte.addEventListener('pointermove', event => {
        if (niveauCarte !== 'france' && niveauCarte !== 'region') {
            effacerSurvol();
            return;
        }

        const contenant = obtenirContenantActif();

        if (!contenant) return;

        const elementDirect = obtenirElementDirect(event.target, contenant);
        const nouvelElementSurvole = estUnGroupe(elementDirect) ? elementDirect : null;

        if (nouvelElementSurvole === elementSurvole) return;

        effacerSurvol();

        elementSurvole = nouvelElementSurvole;

        if (elementSurvole) {
            elementSurvole.classList.add('carte-survolee');
        }
    });

    carte.addEventListener('pointerleave', effacerSurvol);

    // #endregion

    // #region Initialisation

    afficherFrance();
    initialiserRechercheCommunes();

    // #endregion
});

sdfh