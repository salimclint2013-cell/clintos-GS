<?php

use Fpdf\Fpdf;


require('vendor/autoload.php');


$pdf = new Fpdf();

$pdf->AddPage();
$pdf->SetFont('Arial','',14);
$pdf->Cell(0,10,"Bon de Reception Numero:",1,0);

$pdf->ln();
$pdf->Cell(20, 10, date('d-m-y'), 0, 1, 0);

$pdf->Output();

