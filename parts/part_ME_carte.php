<?php require __DIR__."/../assets/inc/ME_carte.php"; ?>

part_ME_carte <br />

<h1>Importer un fichier</h1>
<label class='form-label' for="input_import_file"></label>
<p></p>
<input class='form-control' type="file" id="input_import_file" name="import_file" accept=".svg">
<p></p>
<input id="buttonGo" class='btn btn-primary' type="button" value="Importer" onclick="importFile()">
<p></p>

