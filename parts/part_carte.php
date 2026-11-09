<main class="carte-page">
    <div class="carte-entete">
        <div>
            <h1 id="carte-titre">Carte Interactive de France</h1>
            <div class="carte-recherche">
                <label class="carte-recherche-label" for="carte-recherche-input">Rechercher une commune</label>
                <input type="search" id="carte-recherche-input" class="carte-recherche-input"
                    placeholder="Nom de commune ou code INSEE..." autocomplete="off"
                    aria-autocomplete="list" aria-controls="carte-recherche-resultats" aria-expanded="false">
                <ul id="carte-recherche-resultats" class="carte-recherche-resultats" role="listbox" hidden></ul>
            </div>
        </div>
        <div class="carte-actions">
            <button type="button" id="carte-subdivisions" class="carte-bouton-subdivisions" hidden aria-pressed="false">Afficher les subdivisions</button>
            <button type="button" id="carte-retour" class="carte-retour" hidden>← Retour</button>
        </div>
    </div>
    <div class="carte-interactive">
        <div class="carte-chargement" id="carte-chargement">
            <span class="carte-spinner"></span>
            <p>Chargement de la carte...</p>
        </div>
    </div>
</main>