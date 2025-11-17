<?PHP
include'cnx_stock.php';
header('content-type: application/vnd-ms-excel');
$filename="mouvement_article.xls";
header("content-disposition: attachment;filename=\"$filename\"");



    

    $sql="select *from article inner join mvt_article on article.ref=mvt_article.ref ";
    $req=mysqli_query($con,$sql);
   
    

   
    if($req)

   echo '<h1> Mouvement des Articles</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:50%">';

                         echo '<td style="border:1px solid black;">Bon Sortie</td>';
                         echo '<td style="border:1px solid black;">Reference</td>';
                         echo '<td style="border:1px solid black;">Designation</td>';
                         echo '<td style="border:1px solid black;">Quantite</td>';
                         echo '<td style="border:1px solid black;">Mouvement</td>';
                         echo '<td style="border:1px solid black;">Stock_Disp</td>';
                         echo '<td style="border:1px solid black;">Stock_Init</td>';
						 
    for($i=0;$i<$nb;$i++){

        $valeur1=$tablo[$i]['numbsm'];
        $valeur2=$tablo[$i]['ref'];
        $valeur3=$tablo[$i]['designation'];
        $valeur4=$tablo[$i]['qte_mvt'];
        $valeur5=$tablo[$i]['Mouvement'];
        $valeur6=$tablo[$i]['stock'];
        $valeur7=$tablo[$i]['stock_initiale'];

        

        if($i%$nbcol==0)

        echo '<tr>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur1,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur2,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur3,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur4,'</td>';
						echo '<td style="border:1px solid black;">'. "\r\n",$valeur5,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur6,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur7,'</td>';
						echo '</tr>';

    }

echo '</table>';
mysqli_close($con);