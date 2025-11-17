<?php
// Inclure la bibliothèque PHPExcel
require 'PHPExcel/Classes/PHPExcel.php';

// Connexion à la base de données MySQL
include('cnx_stock.php');

// Charger le fichier Excel
$objPHPExcel = PHPExcel_IOFactory::load("article.xls");

// Récupérer la première feuille de calcul
$worksheet = $objPHPExcel->getActiveSheet();

// Parcourir les lignes du fichier Excel
foreach ($worksheet->getRowIterator() as $row) {
    // Récupérer les valeurs de chaque colonne dans la ligne
    $rowData = [];
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false); 
    foreach ($cellIterator as $cell) {
        $rowData[] = $cell->getValue();
    }
    
    // Insérer les données dans la base de données
    $sql = "INSERT INTO article (ref2, ref, designation,stock_iniale,stock,pump,rayon,casier,dateart) VALUES ('" . $rowData[0] . "', '" . $rowData[1] . "', '" . $rowData[2] . "','" . $rowData[3] . "','" . $rowData[4] . "','" . $rowData[5] . "','" . $rowData[6] . "','" . $rowData[7] . "','" . $rowData[8] . "')";
    $req=mysqli_query($con,$sql);
    if($req){
        echo 'importation effectuee avec succes';
    }else
    {
        echo 'importaion non effectuer';
    }
}

// Fermer la connexion à la base de données
mysqli_close($con);
