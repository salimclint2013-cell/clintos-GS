<style>
td
{

border:1px solid black;
padding-top:5px;
}
</style>

<?PHP
include("cnx_stock.php");
//Disposition de la requete
if(isset($_POST["ref"]) && isset($_POST["designe"])&& isset($_POST["select"]))

{
    $ref=$_POST["ref"];
    $designe=$_POST["designe"];

    $sql="select *from article where designation  like '%$designe%'";
    $req=mysqli_query($con,$sql);
    if($req)

   echo '<h1> Consultation Article</h1>';

		while($data=mysqli_fetch_array($req))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req);
	$nbcol=10;
    echo '<table style="width:50%">';

                        
                         echo '<td>Reference</td>';
                         echo '<td>Designation</td>';
                         echo '<td>Stock_Initiale</td>';
                         echo '<td>Stock_Disponnible</td>';
                         echo '<td>Prix_Unitire</td>';
                         
						 
    for($i=0;$i<$nb;$i++){

       
        $valeur2=$tablo[$i]['ref'];
        $valeur3=$tablo[$i]['designation'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['pump'];
        

        if($i%$nbcol==0)

        echo '<tr>';
                        
                        echo '<td>'. "\r\n",$valeur2,'</td>';
                        echo '<td>'. "\r\n",$valeur3,'</td>';
                        echo '<td>'. "\r\n",$valeur4,'</td>';
						echo '<td>'. "\r\n",$valeur5,'</td>';
                        echo '<td>'. "\r\n",$valeur6,'</td>';
						echo '</tr>';

    }
}
