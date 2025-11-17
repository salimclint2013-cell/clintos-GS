<?PHP
include('cnx_stock.php');
header('content-type: application/vnd-ms-excel');
$filename="etat_des_besoin.xls";
header("content-disposition: attachment;filename=\"$filename\"");
$sql4="select *from consommation  join article on consommation.ref2=article.ref WHERE consommation.stock <= consommation.stk_alerte";
    $req=mysqli_query($con,$sql4);
    if($req)

   echo '<h1>Etat des besoins</h1>';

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
                         echo '<th>Taux_c en mois</th>';
                         echo '<th>Stk_securite</th>';
                         echo '<th>stk_mini</th>';
                         echo '<th>stk_alerte</th>';
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy_max'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['casier'];
        $valeur8=$tablo[$i]['taux'];
        $valeur9=$tablo[$i]['taux_c'];
        $valeur10=$tablo[$i]['stk_securite'];
        $valeur11=$tablo[$i]['stk_mini'];
        $valeur12=$tablo[$i]['stk_alerte'];
        

        if($i%$nbcol==0)

        echo '<tr>';
                        echo '<td>'. "\r\n",$valeur1,'</td>';
                        echo '<td>'. "\r\n",$valeur2,'</td>';
                        echo '<td>'. "\r\n",$valeur3,'</td>';
                        echo '<td>'. "\r\n",$valeur4,'</td>';
                        echo '<td>'. "\r\n",$valeur5,'</td>';
                        echo '<td>'. "\r\n",$valeur6,'</td>';
                        echo '<td>'. "\r\n",$valeur8,'</td>';
                        echo '<td>'. "\r\n",$valeur9,'</td>';
                        echo '<td>'. "\r\n",$valeur10,'</td>';
                        echo '<td>'. "\r\n",$valeur11,'</td>';
                        echo '<td>'. "\r\n",$valeur12,'</td>';
						echo '</tr>';

    }

echo '</table>';
echo '<br>';
#fin
mysqli_close($con);
?>