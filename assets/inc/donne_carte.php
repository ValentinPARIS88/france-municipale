<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_connect.php';

try {

    // Récupération du code INSEE
    $codeINSEE = $_GET['code'] ?? null;

    if (!$codeINSEE || !preg_match('/^[0-9A-Za-z]{5}$/', $codeINSEE)) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Code INSEE invalide']);
        exit;
    }

    // Connexion aux bases de données
    $pdoCommune = db_connect('DBL');
    $pdoPermission = db_connect('DBLoginPermission');
    $pdoLogin = db_connect('DBLogin');

    // Récupération des informations de la commune
    $requeteCommune = $pdoCommune->prepare("
        SELECT
            Code_INSEE_Commune,
            Nom,
            Population,
            Nb_Sieges,
            id_Conseil_Municipal
        FROM commune
        WHERE Code_INSEE_Commune = :code
    ");

    $requeteCommune->execute([
        'code' => $codeINSEE
    ]);

    $commune = $requeteCommune->fetch();

    if (!$commune) {
        http_response_code(404);
        echo json_encode(['erreur' => 'Commune introuvable']);
        exit;
    }

    // Récupération de l'identifiant du maire
    $requeteIdMaire = $pdoPermission->prepare("
        SELECT id_Compte
        FROM compte_mairie
        WHERE id_Conseil_Municipal = :idConseil
        AND Maire = 1
        LIMIT 1
    ");

    $requeteIdMaire->execute([
        'idConseil' => $commune['id_Conseil_Municipal']
    ]);

    $idMaire = $requeteIdMaire->fetchColumn();

    // Récupération du nom et du prénom du maire
    $maire = null;

    if ($idMaire !== false) {

        $requeteMaire = $pdoLogin->prepare("
            SELECT Nom, Prenom
            FROM compte
            WHERE id_Compte = :idCompte
        ");

        $requeteMaire->execute([
            'idCompte' => $idMaire
        ]);

        $maire = $requeteMaire->fetch();
    }

    // Préparation des données à envoyer
    echo json_encode([
        'nom' => $commune['Nom'],
        'insee' => $commune['Code_INSEE_Commune'],
        'population' => (int) $commune['Population'],
        'maire' => $maire
            ? $maire['Prenom'] . ' ' . strtoupper($maire['Nom'])
            : 'Non renseigné',
        'sieges' => $commune['Nb_Sieges']
    ]);

} catch (Throwable $e) {

    error_log('Erreur donne_carte.php : ' . $e->getMessage());

    http_response_code(504);

    echo json_encode([
        'erreur' => 'Erreur lors de la récupération des données'
    ]);

}