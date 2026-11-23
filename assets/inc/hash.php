<?php
    function get_sel() {
        $fichier = dirname(__DIR__, 2) . '/.env.salt';
        if (!file_exists($fichier)) {
            throw new RuntimeException("Fichier .env.salt introuvable.");
        }
        $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $ligne = trim($lignes[0]);
        $valeur = trim(substr($ligne, strpos($ligne, '=') + 1), '"');
        return $valeur;
    }

    function cipher(string $pwd) {
        $sel = get_sel();
        $pwd = $pwd . $sel;
        $hash = hash('sha256', $pwd);
        return $hash;
    }
?>