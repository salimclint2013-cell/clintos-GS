<?php


require 'libs/PHPExcel/Classes/PHPExcel.php';
require 'libs/PHPExcel/Classes/PHPExcel/IOFactory.php';


// Votre code PHP pour utiliser PHPExcel

require 'vendor/autoload.php'; // Chemin vers l'autoloader de Composer
include('cnx_stock.php');





$filename = 'C:\xampp\htdocs\stock\article.xlsx';

// Lecture du fichier Excel
$spreadsheet = IOFactory::load($filename);

// Sélectionner la première feuille de calcul
$worksheet = $spreadsheet->getActiveSheet();

// Récupérer les données sous forme de tableau
$data = $worksheet->toArray();

// Connexion à la base de données


try {
    

    // Préparer et exécuter les requêtes d'insertion
    $stmt = $con->prepare("INSERT INTO article (ref2, ref, designation,stock_initiale,stock,pump,rayon,casier,dateart) VALUES (:col1, :col2, :col3, :col4, :col5, :col6, :col7, :col8, :col9)");

    foreach ($data as $row) {
        $stmt->bindParam(':col1', $row[0]);
        $stmt->bindParam(':col2', $row[1]);
        $stmt->bindParam(':col3', $row[2]);
        $stmt->bindParam(':col4', $row[3]);
        $stmt->bindParam(':col5', $row[4]);
        $stmt->bindParam(':col6', $row[5]);
        $stmt->bindParam(':col7', $row[6]);
        $stmt->bindParam(':col8', $row[7]);
        $stmt->bindParam(':col9', $row[8]);
        $stmt->execute();
    }

    echo "Les données ont été importées avec succès dans la base de données.";

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

// Fermer la connexion à la base de données
$conn = null;
?>
