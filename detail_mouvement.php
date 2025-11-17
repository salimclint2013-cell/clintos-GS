<style>
td
{

border:1px solid black;
padding-top:5px;
}
</style>

<?PHP

include('cnx_stock.php');
//Disposition de la requete
if(isset($_POST["ref"]) && isset($_POST["designe"])&& isset($_POST["select"]))

{
    $ref=$_POST["ref"];
    $designe=$_POST["designe"];

    $sql="select *from article inner join mvt_article on article.ref=mvt_article.ref where article.ref='$ref'";
    $req=mysqli_query($con,$sql);
    if($req)

   echo '<h1>Fiche de Mouvement Article</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:50%">';

                         echo '<td>Bons_mouvement</td>';
                         echo '<td>Reference</td>';
                         echo '<td>Designation</td>';
                         echo '<td>Quantite</td>';
                         echo '<td>Mouvement</td>';
                         echo '<td>Stock_Disp</td>';
                         echo '<td>Stock_Init</td>';
                         echo '<td>Date_mvt</td>';
						 
    for($i=0;$i<$nb;$i++){

        $valeur1=$tablo[$i]['numbsm'];
        $valeur2=$tablo[$i]['ref'];
        $valeur3=$tablo[$i]['designation'];
        $valeur4=$tablo[$i]['qte_mvt'];
        $valeur5=$tablo[$i]['Mouvement'];
        $valeur6=$tablo[$i]['stock'];
        $valeur7=$tablo[$i]['stock_initiale'];
        $valeur8=$tablo[$i]['Date_mvt'];
        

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
}
echo '</table>';
echo '<br>';
mysqli_close($con);
?>

