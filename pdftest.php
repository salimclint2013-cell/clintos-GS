

<?php
use Fpdf\Fpdf;
if(isset($_POST["numbr"]))
{
    $numbr= $_POST['numbr'];

include('cnx_stock.php');


require('vendor/autoload.php');
$sql="select * from receptiontete where numbr='$numbr'";
$req=mysqli_query($con,$sql);
$sql1="select * from mvt_article JOIN article on mvt_article.ref=article.ref where numbsm='$numbr'";
$req1=mysqli_query($con,$sql1);
//require('fpdf/fpdf.php');

// Création de la classe PDF héritée de FPDF

class PDF extends FPDF
{
    
    // En-tête
    function Header()
    {
        $this->Ln(10);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Bon de Reception', 0, 1, 'C');
        $this->Ln(10);
    }
    // Pied de page
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

if ($req->num_rows > 0) {
    // Affichage des données de chaque ligne
    while ($row = $req->fetch_assoc()) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, 'Entete Reception', 0, 1, 'L');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'ReceptionNum', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['numbr'], 1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'CommandeNUM', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['numcmde'], 1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'FactureNum', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['numfact'], 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'Expediteur', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['expediteur'], 1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'Recu le:', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['date_mvt'], 1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, 'TotalHT', 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 8, $row['totalht'], 1);
        $pdf->Ln();
        $pdf->Ln();

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, 'Detail Reception', 0, 1, 'L');
        
    }
} else {
    $pdf->Cell(0, 10, 'Aucun resultat trouve', 1, 1, 'C');
}
IF($req1->num_rows>0){
    $pdf->SetFont('Arial', 'B', 10);    
    $pdf->Cell(30, 8, 'ReceptionNum', 1);
    $pdf->Cell(30, 8, 'Reference', 1);  
    $pdf->Cell(30, 8, 'Designation', 1); 
    $pdf->Cell(30, 8, 'Quantite', 1);
    $pdf->Cell(30, 8, 'Prix_Achat', 1);
    $pdf->Cell(30, 8, 'Stock_Actuel', 1);
    $pdf->Ln();
     
    while($row=$req1->fetch_assoc()){
       
    
   
    
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(30, 8, $row['numbsm'], 1);
    $pdf->Cell(30, 8, $row['ref'], 1);
    $pdf->Cell(30, 8, $row['designation'], 1);
    $pdf->Cell(30, 8, $row['qte_mvt'], 1);
    $pdf->Cell(30, 8, $row['prix_achat'], 1);
    $pdf->Cell(30, 8, $row['stock'], 1);
    $pdf->ln();
    }
}else{

}


$pdf->Output('D', 'Bon_Reception.pdf');
}

    
mysqli_close($con);
?>