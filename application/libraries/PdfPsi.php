<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/PdfPoli.php';

/** Parte mensual de pacientes atendidos por Psicología (hoja oficio horizontal). */
class PdfPsi extends PdfPoli
{
    function __construct() { parent::__construct('L', 'mm', 'Legal'); }
    function valores($mes, $anio, $lug, $med)
    {
        $this->docTitulo = 'PARTE MENSUAL DE PACIENTES ATENDIDOS POR PSICOLOGÍA';
        $this->docSubtitulo = 'Correspondiente al mes de '.$mes.' '.$anio.' · Dirección Departamental de Oruro · Consultorio '.$lug;
        $this->docInfo = array(array('PSICÓLOGO/A', $med));
    }
}
