<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/fpdf.php';
class Pdf extends FPDF
{ function __construct() { parent::__construct(); }
    function Header()
    {
        $this->Image('assets/img/bienestar.jpg',10,6,20,20);
        $this->Image('assets/img/policial.jpg',185,6,20,20);
        $this->SetFont('Arial','B',12);
        $this->Cell(0,8,utf8_decode('DIRECCIÓN DEPARTAMENTAL DE SALUD Y BIENESTAR SOCIAL ORURO'),0,0,'C');
        $this->ln();
        $this->Cell(0,8,utf8_decode('POLICONSULTORIO POLICIAL "VIRGEN DE COPACABANA"'),0,0,'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(-15,10,utf8_decode('Página ') . $this->PageNo(),0,0,'C');
    }
}

