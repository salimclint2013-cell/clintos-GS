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

<?php
include('cnx_stock.php');
$sql="select * from consommation join article on consommation.ref2=article.ref where taux>=40";
$req=mysqli_query($con,$sql);

if($req)
echo'<h1>Risque Repture  Stock<h1>';
while($data=mysqli_fetch_array($req))
{
    $tablo[]=$data;
}
$nb=mysqli_num_rows($req);
$nbcol=10;
echo '<table style="width:80%">';
        echo '<th>Reference</th>';
        echo '<th>Designation</th>';
        echo '<th>C_Moy_Max</th>';
        echo '<th>Stock_initiale</th>';
        echo '<th>Stock_Actuel</th>';
        echo '<th>Casier</th>';
        echo '<th>Prix_Unitaire</th>';
        echo '<th>Taux_en %</th>';
       
    for($i=0;$i<$nb;$i++){

        $valeur1=$tablo[$i]['ref2'];
        $valeur2=$tablo[$i]['designation'];
        $valeur3=$tablo[$i]['Cmoy_max'];
        $valeur4=$tablo[$i]['stock_initiale'];
        $valeur5=$tablo[$i]['stock'];
        $valeur6=$tablo[$i]['casier'];
        $valeur7=$tablo[$i]['pump'];
        $valeur8=$tablo[$i]['taux'];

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
