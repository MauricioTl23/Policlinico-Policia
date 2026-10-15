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
        $this->Cell(50,5,poli_pdf_latin1('POLICIA BOLIVIANA'),0,0,'C');
        $this->ln();
        $this->Cell(50,5,poli_pdf_latin1('DIRECCION NACIONAL DE SALUD Y BIENESTAR SOCIAL'),0,0,'C');
        $this->ln();
        $this->Cell(50,5,poli_pdf_latin1('ORURO - BOLIVIA'),0,0,'C');
        $this->ln();
        
        $this->SetFont('Arial','B',10);
        $this->Cell(0,5,poli_pdf_latin1('PARTE MENSUAL DE PACIENTES ATENDIDOS POR PSICOLOGIA'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1("CORRESPONDIENTE AL MES DE ".$this->mes." ".$this->anio),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1('DIRECCION DEPARTAMENTAL DE ORURO'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1('UBICACION CONSULTORIO '.$this->lug),0,0,'C');
        $this->ln();
        $this->ln();
        $this->Cell(40,5,poli_pdf_latin1('PSICOLOGO/A : '),0,0,'L');
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,poli_pdf_latin1($this->med),0,0,'L');

        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetFont('Arial','',10);
        $this->SetY(-25);
        $this->Cell(50,6,poli_pdf_latin1('FIRMA DEL PSICOLOGO: _______________'),0,0,'L');
        $this->Cell(0,6,poli_pdf_latin1('FIRMA DIRECTOR: _______________'),0,0,'R');
        $this->Ln();
        $this->Cell(0,6,poli_pdf_latin1('FECHA: '.date('Y-m-d')),0,0,'C');
        $this->Ln();
        $this->SetFont('Arial','I',8);
        $this->Cell(-15,10,poli_pdf_latin1('Página ') . $this->PageNo(),0,0,'C');
    }
}

