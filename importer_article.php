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
        
        
        <h1> avant d'entamez l'importation  du fichier  excel vous devez modifier la dateart en format nombre</h1> 
        <h1>et vous indiquer l'année actuelleex:2025 suivant le tableau ci-dessous :</h1><br>
        <a>reference</a><br>
        <a>reference</a><br>
        <a>designation</a><br>
        <a>stock_initiale</a><br>
        <a>stock</a><br>
        <a>prix</a><br>
        <a>rayon</a><br>
        <a>casier</a><br>
        <a>Dateart (exemple annee:2024)</a><br>
        <a>DmL (delais moyen de livraison exprimer en mois entre la date de livraison et la date demande achat)</a><br>
        <a>Auteur (votre nom)</a>
    </form>
</body>
</html>
