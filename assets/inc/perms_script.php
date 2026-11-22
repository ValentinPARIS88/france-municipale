<?php
    function get_perms() {
        $db = db_connect("DBLoginPermission");
        if ($db === false) {
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            exit;
        }

        //asociation table/role
        $tables = [
            'compte_electeur'    => 'ELECTEUR',
            'compte_maintenance' => 'MAINTENANCE',
            'compte_mairie'      => 'MAIRIE',
            'compte_ministere'   => 'MINISTERE',
            'compte_tribunal'    => 'TRIBUNAL',
            'candidats'          => 'CANDIDAT',
        ];

        $id = $db->quote($_SESSION['compte']['id_Compte']);
        $roles = [];

        try {
            foreach ($tables as $table => $role) {
                $res = $db->query("SELECT 1 FROM `{$table}` WHERE id_Compte = {$id} LIMIT 1");
                if ($res !== false && $res->fetchColumn() !== false) {
                    $roles[] = $role;
                }
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo "<h1>Erreur 500</h1>";
            exit;
        }

        $_SESSION['roles'] = $roles;
    }
?>