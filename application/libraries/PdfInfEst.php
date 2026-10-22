<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/PdfPoli.php';

/** Informe mensual de atenciones médicas a estudiantes (hoja oficio horizontal). */
class PdfInfEst extends PdfPoli
{
    function __construct() { parent::__construct('L', 'mm', 'Legal'); }
    function valores($mes, $anio, $lug, $med)
    {
        $this->docTitulo = 'INFORME MENSUAL DE ATENCIONES MÉDICAS';
        $this->docSubtitulo = $lug.' · Mes de '.$mes.' '.$anio;
        $this->docInfo = array(array('MÉDICO O AUXILIAR DE ENFERMERÍA', $med));
    }
}
