<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/fpdf.php';
class PdfInforme extends FPDF
{ 
    public $fec;
    public $lug;
    public $med;
    public $esp;
    function __construct()
     { parent::__construct();
    }
    function valores($fec,$lug,$med,$esp){
        $this->fec=$fec;
        $this->lug=$lug;
        $this->med=$med;
        $this->esp=$esp;
    }
    function Header()
    {
        $this->SetFont('Arial','B',10);
        $this->Cell(0,5,poli_pdf_latin1('PARTE DIARIO DE PACIENTES ATENDIDOS EN CONSULTA'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1("CORRESPONDIENTE AL DIA ".$this->fec),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1('DIRECCION DEPARTAMENTAL DE ORURO'),0,0,'C');
        $this->ln();
        $this->Cell(0,5,poli_pdf_latin1('UBICACION CONSULTORIO '.$this->lug),0,0,'C');
        $this->ln();
        $this->ln();
        $this->Cell(20,5,poli_pdf_latin1('MEDICO : '),0,0,'L');
        $this->SetFont('Arial','',10);
        $this->Cell(150,5,poli_pdf_latin1($this->med),0,0,'L');
        $this->SetFont('Arial','B',10);
        $this->Cell(50,5,poli_pdf_latin1('ESPECIALIDAD : '),0,0,'R');
        $this->SetFont('Arial','',10);
        $this->Cell(50,5,poli_pdf_latin1($this->esp),0,0,'L');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetFont('Arial','',10);
        $this->SetY(-25);
        $this->Cell(50,6,poli_pdf_latin1('FIRMA MEDICO: _______________'),0,0,'L');
        $this->Cell(0,6,poli_pdf_latin1('FIRMA DIRECTOR: _______________'),0,0,'R');
        $this->Ln();
        $this->Cell(0,6,poli_pdf_latin1('FECHA: '.date('Y-m-d')),0,0,'C');
        $this->Ln();
        $this->SetFont('Arial','I',8);
        $this->Cell(-15,10,poli_pdf_latin1('Página ') . $this->PageNo(),0,0,'C');
    }
}

