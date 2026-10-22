<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/PdfPoli.php';

/** Historia clínica y seguimiento por especialidad (hoja carta vertical). */
class Pdf extends PdfPoli
{
    function __construct() { parent::__construct('P', 'mm', 'Letter'); }

    /** Tarjeta de una consulta: cabecera con fecha y profesional, signos vitales y textos. */
    function tarjetaConsulta($d)
    {
        $this->espacio(52);
        $w = $this->areaUtil(); $x = $this->lMargin; $y = $this->GetY();
        $this->color($this->fondo, 'fill'); $this->color($this->linea, 'draw');
        $this->Rect($x, $y, $w, 8, 'DF');
        $this->SetXY($x + 2, $y + 1.2);
        $this->color($this->verdeOscuro); $this->SetFont('Arial', 'B', 9.5);
        $this->Cell($w * 0.4, 5.6, $this->t('Consulta del '.$d['fecha']), 0, 0, 'L');
        $this->color($this->gris); $this->SetFont('Arial', '', 8);
        $this->Cell($w * 0.6 - 4, 5.6, $this->recortar(trim($d['lugar'].($d['medico'] !== '' ? ' · '.$d['medico'] : '')), $w * 0.6 - 5), 0, 0, 'R');
        $this->SetXY($x, $y + 9.5);
        $items = array();
        foreach ($d['vitales'] as $etiqueta => $valor) { $items[] = array($etiqueta, $valor); }
        if ($items) { $this->fila($items); }
        foreach ($d['bloques'] as $etiqueta => $texto) { $this->bloque($etiqueta, $texto); }
        $this->color($this->linea, 'draw');
        $this->Line($x, $this->GetY(), $x + $w, $this->GetY());
        $this->Ln(5);
    }
}
