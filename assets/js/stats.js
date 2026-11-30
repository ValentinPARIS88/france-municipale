const progress = document.querySelector('.stat-progress');
const progressText = document.querySelector('.progress-text');
const statVotant = document.querySelector('#stat-votant');
const carteTitre = document.querySelector('#carte-titre');
const carteContenu = document.querySelector('#carte-contenu');

function actualiserRepartition(conteneurId, lignes, mode) {
    const conteneur = document.querySelector(`#${conteneurId}`);
    if (!conteneur) {
        return;
    }

    conteneur.replaceChildren();
    if (!Array.isArray(lignes) || lignes.length === 0) {
        const message = document.createElement('p');
        message.textContent = mode === 'partis'
            ? 'Aucun résultat disponible.'
            : 'Aucune donnée disponible.';
        conteneur.append(message);
        return;
    }

    for (const ligne of lignes) {
        const total = Number(ligne.total) || 0;
        const valeur = mode === 'partis'
            ? Number(ligne.votes) || 0
            : Number(ligne.votants) || 0;
        const pourcentage = Number(ligne.pourcentage)
            || (total > 0 ? (valeur / total) * 100 : 0);
        const element = document.createElement('div');
        const libelle = document.createElement('span');
        const valeurElement = document.createElement('strong');
        const barre = document.createElement('progress');

        element.className = 'stat-repartition';
        libelle.textContent = ligne.libelle;
        valeurElement.textContent = mode === 'partis'
            ? `${valeur.toLocaleString('fr-FR')} voix (${pourcentage.toLocaleString('fr-FR', { maximumFractionDigits: 2 })} %)`
            : `${valeur.toLocaleString('fr-FR')} / ${total.toLocaleString('fr-FR')} (${pourcentage.toLocaleString('fr-FR', { maximumFractionDigits: 2 })} %)`;
        barre.max = 100;
        barre.value = Number.isFinite(pourcentage)
            ? Math.min(100, Math.max(0, pourcentage))
            : 0;
        barre.setAttribute('aria-label', `${ligne.libelle} : ${valeurElement.textContent}`);
        element.append(libelle, valeurElement, barre);
        conteneur.append(element);
    }
}

let requeteStatsEnCours = 0;

function territoireSelectionne() {
    if (window.communeSelectionnee !== null) {
        return {
            niveau: 'commune',
            id: window.communeSelectionnee
        };
    }

    if (window.departementSelectionneCode !== null) {
        return {
            niveau: 'departement',
            id: window.departementSelectionneCode
        };
    }

    if (window.regionSelectionneeCode !== null) {
        return {
            niveau: 'region',
            id: window.regionSelectionneeCode
        };
    }

    if (window.cartefrance) {
        return {
            niveau: 'france'
        };
    }

    return null;
}


async function actualiserStatistiques(territoire, codesCommunes = null) {
    const numeroRequete = ++requeteStatsEnCours;
    const params = new URLSearchParams({
        action: 'stats',
        niveau: codesCommunes ? 'communes' : territoire.niveau
    });

    if (territoire.id) {
        params.set('id', territoire.id);
    }

    const options = codesCommunes
        ? {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ communes: codesCommunes })
        }
        : {};

    try {
        const response = await fetch(
            `/france-municipale/pages/carte.php?${params}`,
            options
        );
        if (!response.ok) {
            throw new Error(`Erreur HTTP ${response.status}`);
        }

        const donnees = await response.json();
        const pourcentage = Number(donnees.pourcentage);
        if (!Number.isFinite(pourcentage) || pourcentage < 0 || pourcentage > 100) {
            throw new Error('Le pourcentage reçu est invalide.');
        }

        if (numeroRequete !== requeteStatsEnCours) {
            return;
        }

        progress.value = pourcentage;
        progressText.textContent = `${pourcentage.toLocaleString('fr-FR', {
            maximumFractionDigits: 2
        })}%`;
        statVotant.textContent =
            `${Number(donnees.votants).toLocaleString('fr-FR')} / ` +
            Number(donnees.total).toLocaleString('fr-FR');
        progressText.style.left = `${pourcentage / 2}%`;
        actualiserRepartition('stat-genre-valeurs', donnees.genres, 'electeurs');
        actualiserRepartition('stat-age-valeurs', donnees.ages, 'electeurs');
        actualiserRepartition('stat-partis-valeurs', donnees.partis, 'partis');
    } catch (error) {
        if (numeroRequete === requeteStatsEnCours) {
            progressText.textContent = 'Statistiques indisponibles';
            console.error('Erreur lors du chargement des statistiques :', error);
        }
    }
}

function actualiserDepuisSurlignage(carte) {
    const codesCommunes = Array.from(carte.querySelectorAll('path[id]'))
        .filter(commune => commune.style.getPropertyPriority('fill') === 'important')
        .map(commune => commune.id);

    actualiserStatistiques(
        territoireSelectionne(),
        codesCommunes.length > 0 ? codesCommunes : null
    );
}

if (progress && progressText && carteTitre && carteContenu) {
    actualiserStatistiques(territoireSelectionne());

    let carteObservee = null;
    let minuterieActualisation = null;

    const programmerActualisation = () => {
        if (minuterieActualisation !== null) {
            return;
        }

        minuterieActualisation = window.setTimeout(() => {
            minuterieActualisation = null;
            if (carteObservee) {
                actualiserDepuisSurlignage(carteObservee);
            }
        }, 0);
    };

    const observerCarte = new MutationObserver(() => {
        const carte = carteContenu.querySelector('svg');
        if (!carte || carte === carteObservee) {
            return;
        }

        carteObservee = carte;
    });

    observerCarte.observe(carteContenu, { childList: true, subtree: true });

    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)
            || !event.target.closest('#carte-contenu, #retour-carte')) {
            return;
        }

        window.setTimeout(() => {
            if (carteObservee) {
                programmerActualisation();
            } else {
                actualiserStatistiques(territoireSelectionne());
            }
        }, 0);
    }, true);
}
