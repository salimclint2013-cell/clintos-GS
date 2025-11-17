<style>
td
{

border:1px solid black;
padding-top:5px;
}
</style>

<?PHP
include'cnx_stock.php';
header('content-type: application/vnd-ms-excel');
$filename="articles_sans_mouvement.xls";
header("content-disposition: attachment;filename=\"$filename\"");
$sql1="call ARTICLE_SANS_MOUVEMENT()";
$req1=mysqli_query($con,$sql1);

if($req1)
echo '<h1>Etat des articles sans mouvement</h1>';

		while($data=mysqli_fetch_array($req1))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req1);
	$nbcol=10;
    echo '<table style="width:50%">';

                        
                         echo '<td>Reference</td>';
                         echo '<td>Designation</td>';
                         echo '<td>Stock_Disp</td>';
                         echo '<td>Stock_Init</td>';
                         echo '<td>Prix_unit</td>';
                         echo '<td>Rayon</td>';
                         echo '<td>Casier</td>';
                         echo '<td>Date</td>';
						 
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