console.log("La fonction chargerCarte est exécutée !");

function chargerCarte() {
    const carteContenu = document.getElementById('carte-contenu');
    fetch('/france-municipale/assets/communes/France_communes.svg')
        .then(responseSVG => responseSVG.text())
        .then(svg => {
            carteContenu.innerHTML = svg;
        });
}