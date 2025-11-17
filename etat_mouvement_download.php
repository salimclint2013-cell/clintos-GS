<?PHP
include("cnx_stock.php");
header('content-type: application/vnd-ms-excel');
$filename="mouvement_article.xls";
header("content-disposition: attachment;filename=\"$filename\"");



    

    $sql="select *from article LEFT join mvt_article on article.ref=mvt_article.ref ";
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

                         
                         echo '<td style="border:1px solid black;">Reference</td>';
                         echo '<td style="border:1px solid black;">Designation</td>';
                         echo '<td style="border:1px solid black;">Stock_Init</td>';
                         echo '<td style="border:1px solid black;">Stock_Disp</td>';
                         echo '<td style="border:1px solid black;">Prix_Unitaire</td>';
                         echo '<td style="border:1px solid black;">Rayon</td>';
                         echo '<td style="border:1px solid black;">Casier</td>';
                         echo '<td style="border:1px solid black;">Bon Sortie</td>';
                         echo '<td style="border:1px solid black;">Reference</td>';
                         echo '<td style="border:1px solid black;">Quantite_mvt</td>';
                         echo '<td style="border:1px solid black;">Mouvement</td>';
                         echo '<td style="border:1px solid black;">Date_mvt</td>';
                         
						 
    for($i=0;$i<$nb;$i++){

        
        $valeur1=$tablo[$i]['ref2'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['stock_initiale'];
        $valeur4=$tablo[$i]['stock'];
        $valeur5=$tablo[$i]['pump'];
        $valeur6=$tablo[$i]['rayon'];
        $valeur7=$tablo[$i]['casier'];
        $valeur8=$tablo[$i]['numbsm'];
        $valeur9=$tablo[$i]['ref'];
        $valeur10=$tablo[$i]['qte_mvt'];
        $valeur11=$tablo[$i]['Mouvement'];
        $valeur12=$tablo[$i]['Date_mvt'];
       

        

        if($i%$nbcol==0)

        echo '<tr>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur1,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur2,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur3,'</td>';
                        echo '<td type="double" style="border:1px solid black;">'. "\r\n",$valeur4,'</td>';
                        echo '<td type="double" style="border:1px solid black;">'. "\r\n",$valeur5,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur6,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur7,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur8,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur9,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur10,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur11,'</td>';
                        echo '<td style="border:1px solid black;">'. "\r\n",$valeur12,'</td>';
                        
                        
						echo '</tr>';

    }

echo '</table>';
mysqli_close($con);