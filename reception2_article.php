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
}
input[type="text1"]
{
border-collapse:collapse;
border-radius :2px;
padding:1px;
width:95%;
background-color:#ffff;
margin:3px;
}
.tableaux{
  display:inline-block;
  vertical-align:top;
  width: 30%;
  margin-right: 5%;
}
.tableaux:last-child {
    margin-right: 0; /* Pas de marge pour le dernier élément */
}

.tableaux table {
    width: 50%;
    border-collapse: collapse;
}
.center {
  text-align: center;
  border: 3px solid green;
  width: 50%;
}

</style>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
</head>


<?PHP

session_start();

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['Nom'])) {
    
}

$nom = $_SESSION['Nom'];

include('cnx_stock.php');


//creation table sorties

//include ('cnx.php');



  $sql3="CREATE TABLE IF NOT EXISTS Mvt_Article(
numbsm varchar(50) ,
ref varchar(30),
Mouvement varchar(50),
Responsable varchar(50),
Date_mvt date ,
prix_achat float,
cosom float,
taux float,
taux_c float,
qte_mvt float)";
$req3=mysqli_query($con,$sql3);


if($req3)
{

}else
{

}
$sql7="CREATE TABLE IF NOT EXISTS `receptiontete` (
	`numbr` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`numcmde` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`numfact` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`totalht` FLOAT NULL DEFAULT NULL,
	`date_mvt` DATE NULL DEFAULT NULL,
	`expediteur` VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci'
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;";
    $req4=mysqli_query($con,$sql7);

    if($req4)
    {

    }else{

    }



if(isset($_POST["ref"])  && isset($_POST["qte"])  && isset($_POST["numbr"]) && isset($_POST["date_mvt"])&& isset($_POST["mouvement"])&& isset($_POST["prix"])&& isset($_POST["numcmde"])&& isset($_POST["numfact"])&& isset($_POST["expdt"])&& isset($_POST["montant"]))

    {
   // $tablo[]=$data;
    //$nb=count(table1);
    //for($i=1;$i<3;$i++)
    

        $numbr= $_POST['numbr'];
        $datemvts=$_POST['date_mvt'];
		$references= $_POST['ref'];
		$quantites=$_POST['qte'];
        $prixs=$_POST['prix'];
        $mouvements=$_POST['mouvement'];
        $numcmde=$_POST['numcmde'];
        $numfact=$_POST['numfact'];
        $expdt=$_POST['expdt'];
        $montant=$_POST['montant'];
	
		
	    

	   
       
foreach($numbr as $index => $numbrs)
{
		//mysqli_query($con,"select* from clients");
         $s_numbr=$numbrs;

        $s_references = $references[$index];
        $s_quantites= $quantites[$index];
        $s_prixs= $prixs[$index];
        $s_datemvts= $datemvts[$index];
      //  $s_responsables= $responsables[$index];
        $s_mouvements= $mouvements[$index];


		$sql2="INSERT INTO Mvt_Article(numbsm,ref,qte_mvt,prix_achat,Date_mvt,Mouvement,Responsable) values ('$s_numbr','$s_references','$s_quantites','$s_prixs','$datemvts','$s_mouvements','$nom')";

    $requete=mysqli_query($con,$sql2);
    
    $sql1="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists `CALCUL_PUMP`(
        IN `Param1` VARCHAR(50),
        IN `Param2` VARCHAR(30),
        IN `Param3` FLOAT
    )
    LANGUAGE SQL
    NOT DETERMINISTIC
    CONTAINS SQL
    SQL SECURITY DEFINER
    COMMENT ''
    BEGIN
    
    UPDATE article
    JOIN mvt_article ON article.ref=mvt_article.ref
    SET article.pump=(article.stock * article.pump + mvt_article.qte_mvt * mvt_article.prix_achat) / (article.stock + mvt_article.qte_mvt),
     article.stock=article.stock + mvt_article.qte_mvt
    WHERE article.ref = Param2 AND mvt_article.numbsm = Param1 AND mvt_article.qte_mvt=Param3;
    
    END";
    $req1=mysqli_query($con,$sql1);


    $sql4="call CALCUL_PUMP('$s_numbr','$s_references','$s_quantites')";
    $req4=mysqli_query($con,$sql4);

    $sql6="select * from mvt_article JOIN article on mvt_article.ref=article.ref where numbsm='$s_numbr'";
    $req6=mysqli_query($con,$sql6);
}
    
    $sql8="INSERT INTO receptiontete(numbr,numcmde,numfact,totalht,date_mvt,expediteur) values('$s_numbr','$numcmde','$numfact','$montant','$datemvts','$expdt')";
    $req8=mysqli_query($con,$sql8);

    $sql9="select * from receptiontete where numbr='$s_numbr'";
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
echo '</table>';
echo '<br>';
mysqli_close($con);
?>
<html>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class=text-center>
        <a href="exemple2.php" class="btn btn-primary" target="_blank">Print_Bon_Reception</a>

    </div>
    
</html>
		
<script>  
function printPage() {
  window.print();

}
</script>




