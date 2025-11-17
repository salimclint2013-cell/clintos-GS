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

$annee=date('Y');


#debut

$sql4="select *from consommation  join article on consommation.ref2=article.ref where taux>0 and annee='$annee'";
    $req=mysqli_query($con,$sql4);
    if($req)

   echo '<h1>Etat des articles en rotation stock</h1>';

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
                         echo '<th>Taux en%</th>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy_max'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['casier'];
        $valeur8=$tablo[$i]['taux'];
        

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
        <a href="rotation_download.php" class="btn btn-primary" target="_blank">Data Export Excel</a>

    </div>
</html>
