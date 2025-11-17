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

include('cnx_stock.php');

$sql="CREATE DEFINER=`root`@`localhost` PROCEDURE IF NOT EXISTS `INVENTAIRE_ARTICLE`(
	IN `Param1` VARCHAR(30),
	IN `Param2` DOUBLE
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
UPDATE article 
SET qte_invent=Param2,
    date_invent=NOW()
WHERE article.ref=Param1";
$req1=mysqli_query($con,$sql);

if(isset($_POST["ref"])  && isset($_POST["quantite"])  && isset($_POST["designation"]) && isset($_POST["casier"]))
{
$ref=$_POST["ref"];
$quantite=$_POST["quantite"];
$designe=$_POST["designation"];
$casier=$_POST["casier"];

$sql2="call INVENTAIRE_ARTICLE('$ref',$quantite)";
$req2=mysqli_query($con,$sql2);

if($req2)
{
	$sql="select *from article where qte_invent is not null and ref='$ref'";
    $req=mysqli_query($con,$sql);
    if($req)

   echo '<h1> Inventaire Article</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=12;
    echo '<table style="width:60%">';

                        
                         echo '<th>Reference</th>';
                         echo '<th style="width:20%">Designation</th>';
                         echo '<th>Stock_Initiale</th>';
                         echo '<th>Stock_Disponnible</th>';
                         echo '<th>Prix_Unitire</th>';
                         echo '<th>Rayon</th>';
                         echo '<th>Casier</th>';
                         echo '<th>Quantite_Inventaire</th>';
                         echo '<th>Date_Invent</th>';
                         
						 
    for($i=0;$i<$nb;$i++){

       
        $valeur2=$tablo[$i]['ref'];
        $valeur3=$tablo[$i]['designation'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['pump'];
        $valeur7=$tablo[$i]['rayon'];
        $valeur8=$tablo[$i]['casier'];
        $valeur9=$tablo[$i]['qte_invent'];
        $valeur10=$tablo[$i]['date_invent'];
        

        if($i%$nbcol==0)

        echo '<tr>';
                        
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
}

}
?>