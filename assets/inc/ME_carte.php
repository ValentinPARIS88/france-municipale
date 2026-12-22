<?php
$extension = strtolower(pathinfo($_FILES["import_file"]["name"], PATHINFO_EXTENSION));

if (!in_array($extension, ["csv", "json", "txt"])) {
    die("Format de fichier non autorisé.");
}
?>
