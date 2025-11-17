<style>
td
{

border:1px solid black;
padding-top:5px;
}
</style>


<?PHP
use Fpdf\Fpdf;
require('vendor/autoload.php');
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
   // $tablo[]=$data;
    //$nb=count(table1);
    //for($i=1;$i<3;$i++)
    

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


		$sql2="INSERT INTO Mvt_Article(numbsm,ref,qte_mvt,prix_achat,Date_mvt,Mouvement) values ('$s_numbr','$s_references','$s_quantites','$s_prixs','$datemvts','$s_mouvements')";

    $requete=mysqli_query($con,$sql2);

    $sql4="call CALCUL_PUMP('$s_numbr','$s_references')";
    $req4=mysqli_query($con,$sql4);
    




    $pdf = new Fpdf();

$pdf->AddPage();
$pdf->SetFont('Arial', '', 14);
$pdf->Cell(0, 10, "Bon de Reception:'$s_numbr'", 0, 1, 'C'); // Titre du PDF

$pdf->ln(); // Saut de ligne

    $sql6="select * from mvt_article JOIN article on mvt_article.ref=article.ref where numbsm='$s_numbr'";
    $result = $con->query($sql6);

// Vérification s'il y a des résultats
if ($result->num_rows > 0) {
    // Affichage des données dans le PDF
    while ($row = $result->fetch_assoc()) {
        // Vous pouvez organiser les données comme vous le souhaitez
        $pdf->Cell(40, 10, "Bon_Reception: " . $row["numbsm"], 0, 1);
        $pdf->Cell(40, 10, "Reference: " . $row["ref"], 0, 1);
        $pdf->Cell(40, 10, "Designation: " . $row["designation"], 0, 1);
        $pdf->Cell(40, 10, "Quantite: " . $row["qte_mvt"], 0, 1);
        $pdf->Cell(40, 10, "Prix_Achat: " . $row["prix_achat"], 0, 1);
        $pdf->Cell(40, 10, "Mouvement: " . $row["Mouvement"], 0, 1);
        $pdf->Cell(40, 10, "Stock_Disp: " . $row["stock"], 0, 1);
        $pdf->Cell(40, 10, "Date_mvt: " . $row["Date_mvt"], 0, 1);
        
        $pdf->ln(); // Saut de ligne entre chaque enregistrement
        $pdf->Output();
    }
} else {
    $pdf->Cell(0, 10, "Aucune donnée trouvée", 0, 1, 'C');
}
}
    }
// Fermeture de la connexion à la base de données

$con->close();

// Sortie du PDF

?>

		
<script>  function printPage() {
  window.print();

}
</script>

<?PHP




?>



