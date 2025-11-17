<style>
td
{

border:1px solid black;
padding-top:5px;
}
</style>




<?PHP
include('cnx_stock.php');
header('content-type: application/vnd-ms-excel');
$filename="excedentaire_article.xls";
header("content-disposition: attachment;filename=\"$filename\"");

$sql4="select *from excedentaire2  join article on excedentaire2.ref2=article.ref where taux_c>12";
    $req=mysqli_query($con,$sql4);
    if($req)

   echo '<h1>Etat des articles en rotation stock</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:50%">';

                        
                         echo '<td>Reference</td>';
                         echo '<td>Designation</td>';
                         echo '<td>Consomoy</td>';
                         echo '<td>Mouvement</td>';
                         echo '<td>Stock_Disp</td>';
                         echo '<td>Stock_Init</td>';
                         echo '<td>Prix_unit</td>';
                         echo '<td>Rayon</td>';
                         echo '<td>Casier</td>';
                         echo '<td>Taux_couverture</td>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy'];
        $valeur4=$tablo[$i]['Mouvement'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['stock_initiale'];
        $valeur7=$tablo[$i]['pump'];
        $valeur8=$tablo[$i]['rayon'];
        $valeur9=$tablo[$i]['casier'];
        $valeur10=$tablo[$i]['taux_c'];
        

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
                        echo '<td>'. "\r\n",$valeur9,'</td>';
                        echo '<td>'. "\r\n",$valeur10,'</td>';
						echo '</tr>';

    }

echo '</table>';
echo '<br>';
mysqli_close($con);