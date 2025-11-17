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
include("cnx_stock.php");
//Disposition de la requete


    $sql="select *from article where qte_invent is not null";
    $req=mysqli_query($con,$sql);
    if($req)

   echo '<h1> Inventaire Article</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=12;
    echo '<table style="width:90%">';

                        
                         echo '<th>Reference</th>';
                         echo '<th style="width:40%">Designation</th>';
                         echo '<th>Stock_Initiale</th>';
                         echo '<th>Stock_Actuel</th>';
                         echo '<th>Prix_Unitire</th>';
                         echo '<th>Rayon</th>';
                         echo '<th>Casier</th>';
                         echo '<th>Quantite_Invt</th>';
                         echo '<th style="width:20%">Date_Invt</th>';
                         
						 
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
?>
<html>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class=text-center>
        <a href="etat_inventaire_download.php" class="btn btn-primary" target="_blank">Data Export Excel</a>

    </div>
</html>