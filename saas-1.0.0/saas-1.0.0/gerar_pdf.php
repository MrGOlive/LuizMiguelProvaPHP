<?php

require('fpdf/fpdf.php');
include('conexao.php');

$pdf = new FPDF();
$pdf->AddPage();

$pdf -> Image("destiny.png", 10,10,40);

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,utf8_decode('Relatório de Produtos'),0,1,'C');

$pdf->Cell(
    190,
    10,
    'Gerado em: '.date('d/m/Y H:i:s'),
    0,
    1,
    'R'
);



$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(10,10,'ID',1);
$pdf->Cell(45,10,'Nome',1);
$pdf->Cell(30,10,'Tipo',1);
$pdf->Cell(25,10,'Qtde',1);
$pdf->Cell(40,10,'Categoria',1);
$pdf->Cell(40,10,'Data',1);

$pdf->Ln();

$sql = "SELECT * FROM produtos";
$res = $pdo->query($sql);

$pdf->SetFont('Arial','',10);

while($row = $res->fetch(PDO::FETCH_OBJ)){

    $pdf->Cell(10,10,$row->id,1);
    $pdf->Cell(45,10,utf8_decode($row->nome),1);
    $pdf->Cell(30,10,utf8_decode($row->tipo),1);
    $pdf->Cell(25,10,$row->qtde,1);
    $pdf->Cell(40,10,utf8_decode($row->cat),1);
    $pdf->Cell(40,10,$row->data,1);

    $pdf->Ln();
}

$pdf->Output('I','relatorio_produtos.pdf');

?>