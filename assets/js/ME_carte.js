function importFile() {
    const fichier = document.getElementById("input_import_file").files[0];

    if (!fichier) {
        alert("Veuillez sélectionner un fichier.");
        return;
    }

    const extensionAutorisee = ["svg"];
    const extension = fichier.name.split(".").pop().toLowerCase();

    if (!extensionAutorisee.includes(extension)) {
        alert("Format accepté : SVG.");
        return;
    }

    // Ici, le fichier peut être envoyé au serveur
}