<?php
require('fpdf.php');

$name = $_GET['name'];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',24);

$pdf->Cell(0,20,'PVM Cricket Academy Certificate',0,1,'C');
$pdf->SetFont('Arial','',18);
$pdf->Cell(0,20,"This is to certify that $name",0,1,'C');

$pdf->Output();
?>
