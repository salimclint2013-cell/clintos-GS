<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $output = shell_exec('python C:\xampp\htdocs\stock\import_invent.py 2>&1');
    echo "<pre>$output</pre>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Importer inventaire</title>
</head>
<body>
    <form method="post">
        <button type="submit">Importer le Fichier inventaire</button><br>
        
        
        <h1>avant d'importer le fichier etat_d'inventaire_article excel pour la mise a jour</h1>
         <h1>vous devez modifier la date_inventaire en fomat nombre ex: la date en année: ex:2025 ainsi</h1> 
        <h1> vous devez effacer l'entete vous gardez que les colonnes</h1><br>
       
    </form>
</body>
</html>
