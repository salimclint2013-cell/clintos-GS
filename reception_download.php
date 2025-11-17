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
$filename="Bon_Reception.xls";
header("content-disposition: attachment;filename=\"$filename\"");

if(isset($_POST["numbr"]))
{
$numbr=$_POST["numbr"];

$sql6="select * from mvt_article JOIN article on mvt_article.ref=article.ref where numbsm='$numbr'";
$req6=mysqli_query($con,$sql6);


//$sql8="INSERT INTO receptiontete(numbr,numcmde,numfact,totalht,date_mvt,expediteur) values('$s_numbr','$numcmde','$numfact','$montant','$datemvts','$expdt')";
//$req8=mysqli_query($con,$sql8);

$sql9="select * from receptiontete where numbr='$numbr'";
$req9=mysqli_query($con,$sql9);
//debut
if($req9)
    echo'<div class="center">';
    echo '<h2 >Bon de Reception</h2>';
    echo'</div>';
    while($data=mysqli_fetch_array($req9))
    {
        
$tablo[]=$data;

}
$nb=mysqli_num_rows($req9);
$nbcol=10;
//table1
for($i=0;$i<$nb;$i++){
    $valeur10=$tablo[$i]['numbr'];
    $valeur12=$tablo[$i]['numcmde'];
    $valeur13=$tablo[$i]['numfact'];
    if($i%$nbcol==0)

echo'<div class="tableaux">';
echo'<table>';
echo'<tr>';
echo'<td>ReceptionN:</td>';
echo '<td>'. "\r\n",$valeur10,'</td>';
echo'</tr>';
echo'<tr>';
echo'<td>CommandeN:</td>';
echo '<td>'. "\r\n",$valeur12,'</td>';
echo'</tr>';
echo'<tr>';
echo'<td>FactureN:</td>';
echo '<td>'. "\r\n",$valeur13,'</td>';
echo'</tr>';
echo'</table>';
echo'</div>';
}


//table2
for($i=0;$i<$nb;$i++){
    $valeur14=$tablo[$i]['expediteur'];
    $valeur15=$tablo[$i]['date_mvt'];
    $valeur16=$tablo[$i]['totalht'];
    if($i%$nbcol==0)

echo'<div class="tableaux";style="width:100%;">';   
echo'<table>';
echo'<tr>';
echo'<td>Expediteur:</td>';
echo '<td>'. "\r\n",$valeur14,'</td>';
echo'</tr>';
echo'<tr>';
echo'<td>Recu le:</td>';
echo '<td>'. "\r\n",$valeur15,'</td>';
echo'</tr>';
echo'<tr>';
echo'<td>MontantHT:</td>';
echo '<td>'. "\r\n",$valeur16,'</td>';
echo'</tr>';
echo'</table>';
echo'</div>';


}
//fin



    if($req6)
    
    while($data1=mysqli_fetch_array($req6))
    {
        
$tablo1[]=$data1;

}
$nb1=mysqli_num_rows($req6);
$nbcol1=10;





echo '<div>';
echo '<br>';
echo '</div>';

    
    
    


echo '<table style="width:50%">';

                     echo '<td>Bon_Reception</td>';
                     echo '<td>Reference</td>';
                     echo '<td>Designation</td>';
                     echo '<td>Quantite</td>';
                     echo '<td>Prix_Achat</td>';
                     echo '<td>Mouvement</td>';
                     echo '<td>Stock_Disp</td>';
                     echo '<td>Stock_Init</td>';
                     echo '<td>Date_mvt</td>';
                     
for($i=0;$i<$nb1;$i++){

    $valeur1=$tablo1[$i]['numbsm'];
    $valeur2=$tablo1[$i]['ref'];
    $valeur3=$tablo1[$i]['designation'];
    $valeur4=$tablo1[$i]['qte_mvt'];
    $valeur5=$tablo1[$i]['prix_achat'];
    $valeur6=$tablo1[$i]['Mouvement'];
    $valeur7=$tablo1[$i]['stock'];
    $valeur8=$tablo1[$i]['stock_initiale'];
    $valeur9=$tablo1[$i]['Date_mvt'];
    

    if($i%$nbcol1==0)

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
                    echo '</tr>';

}
}
