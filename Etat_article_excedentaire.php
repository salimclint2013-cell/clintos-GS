<style>
td
{

border:1px solid black;
padding-top:5px;


}
th
{

border:1px solid black;
padding-top:5px;
background-color: #1522dd;
color: white;
}
</style>


<?php
include('cnx_stock.php');
$sql0="DROP TABLE if EXISTS excedentaire";
$req0=mysqli_query($con,$sql0);
$sql="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists`TABLE_EXCEDENTAIRE`(
	IN `Param1` VARCHAR(50)
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
CREATE TABLE if not exists excedentaire
 SELECT ref2,SUM(qte_mvt) AS consom,DATE_FORMAT(date_mvt,'%M') as mois,DATE_FORMAT(date_mvt,'%Y') as annee,stock_initiale,stock,pump,Mouvement,taux_c FROM mvt_article JOIN article ON mvt_article.ref=article.ref
WHERE Mouvement LIKE Param1
GROUP BY mois,ref2";
$req10=mysqli_query($con,$sql);

$sql100="DROP TABLE if EXISTS excedentaire2";
$req100=mysqli_query($con,$sql100);
$sql1="call TABLE_EXCEDENTAIRE('sortie')";
$req1=mysqli_query($con,$sql1);
$sql15="CREATE DEFINER=`root`@`localhost` PROCEDURE IF NOT EXISTS`AJOUT_EXCEDENT`(
	IN `Param1` VARCHAR(50)
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
CREATE TABLE if NOT exists excedentaire2
SELECT  ref2,round(AVG(consom),0) AS Cmoy,stock_initiale,stock,pump,Mouvement,annee,taux_c FROM excedentaire
GROUP BY ref2";
$req100=mysqli_query($con,$sql15);

$sql101="call AJOUT_EXCEDENT('SORTIE')";
$re101=mysqli_query($con,$sql101);

$sql2="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists `CALCUL_TAUX_COUVERTURE`(
	IN `Param1` VARCHAR(50)
    
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
UPDATE excedentaire2

SET taux_c=round(stock/Cmoy,0)

WHERE (Mouvement LIKE Param1)";
$req20=mysqli_query($con,$sql2);
$annee=date('Y');
$sql3="call CALCUL_TAUX_COUVERTURE('sortie')";
$req3=mysqli_query($con,$sql3);

$sql4="select *from excedentaire2  join article on excedentaire2.ref2=article.ref where taux_c>12";
    $req=mysqli_query($con,$sql4);
    if($req)

   echo '<h1>Etat des articles excedentaires</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:80%">';

                        
                         echo '<th>Reference</th>';
                         echo '<th>Designation</th>';
                         echo '<th>Cmoy</th>';
                         echo '<th>Casier</th>';
                         echo '<th>Stock_Disp</th>';
                         echo '<th>Stock_Init</th>';
                         echo '<th>Prix_unit</th>';
                         echo '<th>Tc(en mois)</th>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy'];
        $valeur4=$tablo[$i]['casier'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['stock_initiale'];
        $valeur7=$tablo[$i]['pump'];
        $valeur8=$tablo[$i]['taux_c'];
        

        if($i%$nbcol==0)

        echo '<tr>';
                        echo '<td>'. "\r\n",$valeur1,'</td>';
                        echo '<td>'. "\r\n",$valeur2,'</td>';
                        echo '<td>'. "\r\n",$valeur3,'</td>';
                        echo '<td>'. "\r\n",$valeur4,'</td>';
						echo '<td>'. "\r\n",$valeur5,'</td>';
                        echo '<td>'. "\r\n",$valeur6,'</td>';
                        echo '<td>'. "\r\n",$valeur7,'</td>';
                        echo '<td>'. "\r\n",$valeur8,'</td>';
						echo '</tr>';

    }

echo '</table>';
echo '<br>';
mysqli_close($con);
?>
<html>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class=text-center>
        <a href="excedentaire_download.php" class="btn btn-primary" target="_blank">Data Export Excel</a>

    </div>
</html>