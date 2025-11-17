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

$sql="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists `ARTICLE_SANS_MOUVEMENT`()
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
SELECT * FROM article left JOIN  mvt_article ON article.ref=mvt_article.ref
WHERE qte_mvt IS null";
$req10=mysqli_query($con,$sql);

$sql1="call ARTICLE_SANS_MOUVEMENT()";
$req1=mysqli_query($con,$sql1);

if($req1)
echo '<h1>Etat des articles sans mouvement (ni entree ni sortie)</h1>';

		while($data=mysqli_fetch_array($req1))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req1);
	$nbcol=10;
    echo '<table style="width:80%">';

                        
                         echo '<th>Reference</th>';
                         echo '<th>Designation</th>';
                         echo '<th>Stock_Disp</th>';
                         echo '<th>Stock_Init</th>';
                         echo '<th>Prix_unit</th>';
                         echo '<th>Rayon</th>';
                         echo '<th>Casier</th>';
                         echo '<th>Date</th>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref2'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['stock'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['pump'];
        $valeur6=$tablo[$i]['rayon'];
        $valeur7=$tablo[$i]['casier'];
        $valeur8=$tablo[$i]['dateart'];
        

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
        <a href="sans_mvt_download.php" class="btn btn-primary" target="_blank">Data Export Excel</a>

    </div>
</html>