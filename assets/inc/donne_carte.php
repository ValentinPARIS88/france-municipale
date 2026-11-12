<?php

require_once __DIR__ . '/db_connect.php';

$codeINSEE = $_GET['code'] ?? null;

if (!$codeINSEE) {
    http_response_code(400);
    echo json_encode(['erreur' => 'Code INSEE manquant']);
    exit;
}
$pdo = db_connect('DBCommune');