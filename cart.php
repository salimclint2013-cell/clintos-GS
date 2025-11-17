<?php
session_start();

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['Nom'])) {
    
}

$nom = $_SESSION['Nom'];

include('cnx_stock.php');

$sql1="CREATE TABLE IF NOT EXISTS`article` (
	`ref2` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`ref` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`designation` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`stock_initiale` DOUBLE NULL DEFAULT NULL,
	`stock` DOUBLE NULL DEFAULT NULL,
	`pump` DOUBLE NULL DEFAULT NULL,
	`rayon` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`casier` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`dateart` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`qte_invent` DOUBLE NULL DEFAULT NULL,
	`date_invent` DATE NULL DEFAULT NULL,
	`auteur` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci'
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;";
$req=mysqli_query($con,$sql1);

    if(isset($_POST["ref"])&& isset($_POST["designation"])&& isset($_POST["stock"])&& isset($_POST["pump"])&& isset($_POST["rayon"])&& isset($_POST["casier"])&& isset($_POST["dateart"])&& isset($_POST["dml"]))
    {

$ref=$_POST["ref"];
$designation=$_POST["designation"];
$stock=$_POST["stock"];
$pump=$_POST["pump"];
$rayon=$_POST["rayon"];
$casier=$_POST["casier"];
$dateart=$_POST["dateart"];
$dml=$_POST["dml"]
$annee=DATE('Y');
$sql="INSERT into article (ref,ref2,designation,stock_initiale,stock,pump,rayon,casier,dateart,DmL,auteur)values('$ref','$ref','$designation','$stock','$stock','$pump','$rayon','$casier','$annee','$dml','$nom')";

$result=mysqli_query($con,$sql);
if($result)

{
    echo "insertion de l'Article effectuer avec succé";
}

else
{
    echo "insertion de l'Article non effectuer";
}

    }
    
    mysqli_close($con);

