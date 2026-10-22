<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/PdfPoli.php';

/** Parte diario de pacientes atendidos (hoja oficio horizontal). */
class PdfInforme extends PdfPoli
{
    function __construct() { parent::__construct('L', 'mm', 'Legal'); }
    function valores($fec, $lug, $med, $esp)
    {
        $this->docTitulo = 'PARTE DIARIO DE PACIENTES ATENDIDOS EN CONSULTA';
        $this->docSubtitulo = 'Correspondiente al día '.$fec.' · Dirección Departamental de Oruro · Consultorio '.$lug;
        $this->docInfo = array(array('MÉDICO', $med), array('ESPECIALIDAD', $esp));
    }
}
