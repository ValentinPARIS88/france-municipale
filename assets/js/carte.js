document.addEventListener('DOMContentLoaded', chargerCarte);

async function chargerCarte() {
    console.log("chargement de la carte");
    const response = await fetch('/france-municipale/assets/communes/France_communes.svg');
    if (!response.ok) {
        console.error('Erreur lors du chargement de la carte :', response.statusText);
    }
    const svg = await response.text();
    const carteContenu = document.getElementById('carte-contenu');
    carteContenu.innerHTML = svg;
}