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


<?PHP
INCLUDE('cnx_stock.php');




$sql2="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists`CALCUL_TAUX`(
	IN `Param1` VARCHAR(50)
    
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
UPDATE consommation


SET taux = ROUND((Cmoy_max/((stock_initiale + stock)/2))*100,2), taux_c=ROUND(stock/Cmoy_max,0)

WHERE Mouvement=Param1";
$req21=mysqli_query($con,$sql2);
$annee=date('Y');

$sql3="call CALCUL_TAUX('sortie')";
$req1=mysqli_query($con,$sql3);

#debut

$sql4="select *from consommation  join article on consommation.ref2=article.ref where taux_c>=12";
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
                         echo '<th>CMoy_Max</th>';
                         echo '<th>Stock_Initiale</th>';
                         echo '<th>Stock_Actuel</th>';
                         echo '<th>Casier</th>';
                         echo '<th>Taux_c en mois</th>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy_max'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['casier'];
        $valeur8=$tablo[$i]['taux_c'];
        

        if($i%$nbcol==0)

        echo '<tr>';
                        echo '<td>'. "\r\n",$valeur1,'</td>';
                        echo '<td>'. "\r\n",$valeur2,'</td>';
                        echo '<td>'. "\r\n",$valeur3,'</td>';
                        echo '<td>'. "\r\n",$valeur4,'</td>';
                        echo '<td>'. "\r\n",$valeur5,'</td>';
                        echo '<td>'. "\r\n",$valeur6,'</td>';
                        echo '<td>'. "\r\n",$valeur8,'</td>';
						echo '</tr>';

    }

echo '</table>';
echo '<br>';
#fin
mysqli_close($con);
?>
<html>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class=text-center>
        <a href="rotation_dowland_couverture.php" class="btn btn-primary" target="_blank">Data Export Excel</a>

    </div>
</html>
