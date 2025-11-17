<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $output = shell_exec('python C:\xampp\htdocs\stock\import_table1.py 2>&1');
    echo "<pre>$output</pre>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Importer des Données Excel</title>
</head>
<body>
    <form method="post">
        <button type="submit">Importer le Fichier Excel</button><br>
        
        
        <h1> l'exportation du fichier inventaire en excel vous devez modifier  :</h1><br>
        <a>reference</a><br>
        <a>reference</a><br>
        <a>designation</a><br>
        <a>stock_initiale</a><br>
        <a>stock</a><br>
        <a>prix</a><br>
        <a>rayon</a><br>
        <a>casier</a><br>
        <a>Exercice (exemple annee:2024)</a><br>
        <a>Auteur</a>
    </form>
</body>
</html>
