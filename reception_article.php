<?PHP
session_start();

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['Nom'])) {
    
}

$nom = $_SESSION['Nom'];


include('cnx_stock.php');

$sql1="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists `CALCUL_PUMP`(
	IN `Param1` VARCHAR(50),
	IN `Param2` VARCHAR(30)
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
WHERE article.ref = Param2 AND mvt_article.numbsm = Param1;

END";

//creation table sorties

//include ('cnx.php');



  $sql3="CREATE TABLE IF NOT EXISTS Mvt_Article(
numbsm varchar(50) ,
ref varchar(30),
Mouvement varchar(50),
Responsable varchar(50),
Date_mvt date ,
prix_achat float,
qte_mvt float)";
$req3=mysqli_query($con,$sql3);


if($req3)
{

}else
{

}




if(isset($_POST["ref"])  && isset($_POST["qte"])  && isset($_POST["numbr"]) && isset($_POST["date_mvt"])&& isset($_POST["mouvement"])&& isset($_POST["prix"]))

    {
   
    

        $numbr= $_POST['numbr'];
        $datemvts=$_POST['date_mvt'];
		$references= $_POST['ref'];
		$quantites=$_POST['qte'];
        $prixs=$_POST['prix'];
        $mouvements=$_POST['mouvement'];

       
	
		
	    

	   
       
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

    $sql4="call CALCUL_PUMP('$s_numbr','$s_references')";
    $req4=mysqli_query($con,$sql4);

    

    $sql6="select * from mvt_article JOIN article on mvt_article.ref=article.ref where numbsm='$s_numbr'";
    $req6=mysqli_query($con,$sql6);
}


		if($req6)
		echo '<h1>Bon de Reception</h1>';

		while($data=mysqli_fetch_array($req6))
		{
			
$tablo[]=$data;

    }
    $nb=mysqli_num_rows($req6);
	$nbcol=10;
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
						 
    for($i=0;$i<$nb;$i++){

        $valeur1=$tablo[$i]['numbsm'];
        $valeur2=$tablo[$i]['ref'];
        $valeur3=$tablo[$i]['designation'];
        $valeur4=$tablo[$i]['qte_mvt'];
        $valeur5=$tablo[$i]['prix_achat'];
        $valeur6=$tablo[$i]['Mouvement'];
        $valeur7=$tablo[$i]['stock'];
        $valeur8=$tablo[$i]['stock_initiale'];
        $valeur9=$tablo[$i]['Date_mvt'];
        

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
                        echo '<td>'. "\r\n",$valeur9,'</td>';
						echo '</tr>';

    }
}
echo '</table>';
echo '<br>';
mysqli_close($con);
?>

<style>
td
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
</style>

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




