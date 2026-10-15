<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/fpdf.php';
class PdfPsi extends FPDF
{ 
    public $mes;
    public $anio;
    public $lug;
    public $med;
    function __construct()
     { parent::__construct();
    }
    function valores($mes,$anio,$lug,$med){
        $this->mes=$mes;
        $this->anio=$anio;
        $this->lug=$lug;
        $this->med=$med;
    }
    function Header()
    {
        $this->SetFont('Arial','B',6);
        $this->Cell(50,5,utf8_decode('POLICIA BOLIVIANA'),0,0,'C');
        $this->ln();
        $this->Cell(50,5,utf8_decode('DIRECCION NACIONAL DE SALUD Y BIENESTAR SOCIAL'),0,0,'C');
        $this->ln();
        $this->Cell(50,5,utf8_decode('ORURO - BOLIVIA'),0,0,'C');
        $this->ln();
        
        $this->SetFont('Arial','B',10);
        $this->Cell(0,5,utf8_decode('PARTE MENSUAL DE PACIENTES ATENDIDOS POR PSICOLOGIA'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,utf8_decode("CORRESPONDIENTE AL MES DE ".$this->mes." ".$this->anio),0,0,'C');
        $this->ln();
        $this->Cell(0,5,utf8_decode('DIRECCION DEPARTAMENTAL DE ORURO'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,utf8_decode('UBICACION CONSULTORIO '.$this->lug),0,0,'C');
        $this->ln();
        $this->ln();
        $this->Cell(40,5,utf8_decode('PSICOLOGO/A : '),0,0,'L');
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,utf8_decode($this->med),0,0,'L');

        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetFont('Arial','',10);
        $this->SetY(-25);
        $this->Cell(50,6,utf8_decode('FIRMA DEL PSICOLOGO: _______________'),0,0,'L');
        $this->Cell(0,6,utf8_decode('FIRMA DIRECTOR: _______________'),0,0,'R');
        $this->Ln();
        $this->Cell(0,6,utf8_decode('FECHA: '.date('Y-m-d')),0,0,'C');
        $this->Ln();
        $this->SetFont('Arial','I',8);
        $this->Cell(-15,10,utf8_decode('Página ') . $this->PageNo(),0,0,'C');
    }
}

