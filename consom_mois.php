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
$filename="consommation_mensuelle.xls";
header("content-disposition: attachment;filename=\"$filename\"");

$sql4="select *from consommation  join article on consommation.ref2=article.ref";
    $req=mysqli_query($con,$sql4);
    if($req)

   echo '<h1>Etat des consommations mensuelles</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:80%">';

                        
                         echo '<td>Reference</td>';
                         echo '<td>Designation</td>';
                         echo '<td>Janvier</td>';
                         echo '<td>Fevrier</td>';
                         echo '<td>Mars</td>';
                         echo '<td>Avril</td>';
                         echo '<td>Mai</td>';
                         echo '<td>Juin</td>';
                         echo '<td>Juillet</td>';
                         echo '<td>Aout</td>';
                         echo '<td>Septembre</td>';
                         echo '<td>Octobre</td>';
                         echo '<td>Novembre</td>';
                         echo '<td>Decembre</td>';
                         echo '<td>Consomoy</td>';
                         echo '<td>Mouvement</td>';
                         echo '<td>Stock_Disp</td>';
                         echo '<td>Stock_Init</td>';
                         echo '<td>Prix_unit</td>';
                         echo '<td>Taux en %</td>';
                         echo '<td>Taux_c en mois</td>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Janvier'];
        $valeur4=$tablo[$i]['Fevrier'];
        $valeur5=$tablo[$i]['Mars'];
        $valeur6=$tablo[$i]['Avril'];
        $valeur7=$tablo[$i]['Mai'];
        $valeur8=$tablo[$i]['Juin'];
        $valeur9=$tablo[$i]['Juillet'];
        $valeur10=$tablo[$i]['Aout'];
        $valeur11=$tablo[$i]['Septembre'];
        $valeur12=$tablo[$i]['Octobre'];
        $valeur13=$tablo[$i]['Novembre'];
        $valeur14=$tablo[$i]['Decembre'];
        $valeur15=$tablo[$i]['Cmoy_max'];
        $valeur16=$tablo[$i]['Mouvement'];
        $valeur17=$tablo[$i]['stock'];
        $valeur18=$tablo[$i]['stock_initiale'];
        $valeur19=$tablo[$i]['pump'];
        $valeur20=$tablo[$i]['taux'];
        $valeur21=$tablo[$i]['taux_c'];
        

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
                        echo '<td>'. "\r\n",$valeur11,'</td>';
                        echo '<td>'. "\r\n",$valeur12,'</td>';
                        echo '<td>'. "\r\n",$valeur13,'</td>';
                        echo '<td>'. "\r\n",$valeur14,'</td>';
                        echo '<td>'. "\r\n",$valeur15,'</td>';
                        echo '<td>'. "\r\n",$valeur16,'</td>';
                        echo '<td>'. "\r\n",$valeur17,'</td>';
                        echo '<td>'. "\r\n",$valeur18,'</td>';
                        echo '<td>'. "\r\n",$valeur19,'</td>';
                        echo '<td>'. "\r\n",$valeur20,'</td>';
                        echo '<td>'. "\r\n",$valeur21,'</td>';
						echo '</tr>';

    }

echo '</table>';
echo '<br>';
mysqli_close($con);