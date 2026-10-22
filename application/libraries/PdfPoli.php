<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once dirname(__FILE__) . '/fpdf.php';

/**
 * Base visual de todos los PDF de POLI Salud: membrete con el escudo, franja tricolor,
 * secciones, campos, bloques de texto y tablas con filas que se ajustan al contenido.
 */
class PdfPoli extends FPDF
{
    public $docTitulo = '';
    public $docSubtitulo = '';
    public $docInfo = array();   // pares array('ETIQUETA','valor') bajo el título
    public $documentoClinico = true;
    public $usuario = '';        // quién imprime

    protected $verde = array(31,107,58);
    protected $verdeOscuro = array(18,58,36);
    protected $dorado = array(246,201,69);
    protected $rojo = array(200,16,46);
    protected $texto = array(42,58,49);
    protected $gris = array(103,120,110);
    protected $linea = array(214,226,216);
    protected $fondo = array(242,247,243);

    function __construct($orientation='P', $unit='mm', $size='Letter')
    {
        parent::__construct($orientation, $unit, $size);
        $this->SetMargins(15, 10, 15);
        $this->SetAutoPageBreak(true, 20);
        $this->AliasNbPages();
        $this->SetCreator('POLI Salud');
        $this->SetAuthor('Policonsultorio Policial Virgen de Copacabana');
    }

    /** Texto UTF-8 seguro para las fuentes estándar del PDF. */
    function t($value)
    {
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string)$value);
        return poli_pdf_latin1(trim((string)$value));
    }
    function areaUtil() { return $this->GetPageWidth() - $this->lMargin - $this->rMargin; }
    protected function color($c, $tipo = 'text')
    {
        if ($tipo === 'fill') { $this->SetFillColor($c[0], $c[1], $c[2]); }
        elseif ($tipo === 'draw') { $this->SetDrawColor($c[0], $c[1], $c[2]); }
        else { $this->SetTextColor($c[0], $c[1], $c[2]); }
    }

    function Header()
    {
        $lm = $this->lMargin; $w = $this->areaUtil();
        $escudo = FCPATH.'assets/img/polisalud-escudo-sm.png';
        $sello = FCPATH.'assets/img/policial.jpg';
        if (is_file($escudo)) { $this->Image($escudo, $lm, 6, 13.5); }
        if (is_file($sello)) { $this->Image($sello, $lm + $w - 15, 6.5, 15, 15); }
        $this->SetXY($lm + 17, 7);
        $this->color($this->gris);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($w - 34, 3.5, $this->t('POLICÍA BOLIVIANA · DIRECCIÓN NACIONAL DE SALUD Y BIENESTAR SOCIAL'), 0, 2, 'C');
        $this->color($this->verdeOscuro);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell($w - 34, 5, $this->t('DIRECCIÓN DEPARTAMENTAL DE SALUD Y BIENESTAR SOCIAL ORURO'), 0, 2, 'C');
        $this->SetFont('Arial', 'B', 9);
        $this->Cell($w - 34, 4.6, $this->t('POLICONSULTORIO POLICIAL "VIRGEN DE COPACABANA"'), 0, 2, 'C');
        // Franja tricolor
        $y = 23.5; $part = $w / 3;
        $this->color($this->rojo, 'fill'); $this->Rect($lm, $y, $part, 1.3, 'F');
        $this->color($this->dorado, 'fill'); $this->Rect($lm + $part, $y, $part, 1.3, 'F');
        $this->color($this->verde, 'fill'); $this->Rect($lm + 2 * $part, $y, $part, 1.3, 'F');
        $y = 27.5;
        if ($this->docTitulo !== '') {
            $this->SetXY($lm, $y);
            $this->color($this->verdeOscuro);
            $this->SetFont('Arial', 'B', 13);
            $this->Cell($w, 6.5, $this->t($this->docTitulo), 0, 1, 'C');
            if ($this->docSubtitulo !== '') {
                $this->color($this->gris);
                $this->SetFont('Arial', '', 8.5);
                $this->Cell($w, 4.5, $this->t($this->docSubtitulo), 0, 1, 'C');
            }
            $y = $this->GetY() + 1;
        }
        if ($this->docInfo) {
            $this->SetXY($lm, $y);
            $this->color($this->fondo, 'fill'); $this->color($this->linea, 'draw');
            $pesos = 0; foreach ($this->docInfo as $par) { $pesos += isset($par[2]) ? $par[2] : 1; }
            foreach ($this->docInfo as $par) {
                $cw = $w * (isset($par[2]) ? $par[2] : 1) / $pesos;
                $x = $this->GetX();
                $this->Cell($cw, 7, '', 1, 0, 'L', true);
                $this->SetX($x + 2);
                $this->color($this->gris); $this->SetFont('Arial', 'B', 7);
                $label = $this->t($par[0].': ');
                $this->Cell($this->GetStringWidth($label) + 1, 7, $label, 0, 0, 'L');
                $this->color($this->texto); $this->SetFont('Arial', '', 8.5);
                $this->Cell($cw - $this->GetStringWidth($label) - 4, 7, $this->recortar($par[1], $cw - $this->GetStringWidth($label) - 5), 0, 0, 'L');
                $this->SetX($x + $cw);
            }
            $y += 8.5;
        }
        $this->SetY($y + 3);
        $this->color($this->texto);
    }

    function Footer()
    {
        $lm = $this->lMargin; $w = $this->areaUtil();
        $this->SetY(-14);
        $this->color($this->linea, 'draw');
        $this->Line($lm, $this->GetY(), $lm + $w, $this->GetY());
        $this->Ln(1.5);
        $this->color($this->gris);
        $this->SetFont('Arial', '', 7);
        $this->Cell($w * 0.5, 4, $this->t($this->documentoClinico ? 'Documento confidencial · contiene información clínica protegida' : 'Guía de uso - POLI Salud'), 0, 0, 'L');
        $this->Cell($w * 0.5, 4, $this->t('Página '.$this->PageNo().' de {nb}'), 0, 1, 'R');
        $this->SetFont('Arial', '', 6.5);
        $quien = $this->usuario !== '' ? ' por '.$this->usuario : '';
        $this->Cell($w, 3.5, $this->t('Impreso el '.date('d/m/Y H:i').$quien), 0, 0, 'L');
    }

    /** Recorta con puntos suspensivos para que el texto quepa en un ancho. */
    function recortar($texto, $ancho)
    {
        $s = $this->t($texto);
        if ($this->GetStringWidth($s) <= $ancho) { return $s; }
        while ($s !== '' && $this->GetStringWidth($s.'...') > $ancho) { $s = substr($s, 0, -1); }
        return $s.'...';
    }
    /** Pasa a una página nueva si no quedan $mm milímetros disponibles. */
    function espacio($mm)
    {
        if ($this->GetY() + $mm > $this->PageBreakTrigger) { $this->AddPage($this->CurOrientation); }
    }

    function seccion($texto)
    {
        $this->espacio(24);
        $this->Ln(2);
        $this->color($this->verde, 'fill');
        $this->color(array(255,255,255));
        $this->SetFont('Arial', 'B', 9.5);
        $this->Cell(0, 6.5, '  '.$this->t(mb_strtoupper($texto, 'UTF-8')), 0, 1, 'L', true);
        $this->color($this->dorado, 'fill');
        $this->Rect($this->lMargin, $this->GetY(), 22, 0.8, 'F');
        $this->Ln(3);
        $this->color($this->texto);
    }

    /** Fila de campos: array(array('ETIQUETA','valor',peso), ...) repartidos a lo ancho. */
    function fila($items)
    {
        $this->espacio(14);
        $total = 0; foreach ($items as $i) { $total += isset($i[2]) ? $i[2] : 1; }
        $w = $this->areaUtil(); $x0 = $this->lMargin; $y = $this->GetY(); $h = 11;
        $x = $x0;
        foreach ($items as $i) {
            $cw = $w * (isset($i[2]) ? $i[2] : 1) / $total;
            $this->SetXY($x + 0.5, $y);
            $this->color($this->gris); $this->SetFont('Arial', 'B', 6.8);
            $this->Cell($cw - 1, 4, $this->t(mb_strtoupper($i[0], 'UTF-8')), 0, 2, 'L');
            $this->color($this->texto); $this->SetFont('Arial', '', 9.5);
            $valor = trim((string)$i[1]);
            $this->Cell($cw - 1, 5.5, $valor === '' ? '-' : $this->recortar($valor, $cw - 2), 0, 0, 'L');
            $this->color($this->linea, 'draw');
            $this->Line($x + 0.5, $y + $h - 1, $x + $cw - 0.5, $y + $h - 1);
            $x += $cw;
        }
        $this->SetXY($x0, $y + $h + 1);
    }

    /** Etiqueta con un texto largo que continúa en varias líneas. */
    function bloque($etiqueta, $texto)
    {
        $this->espacio(18);
        $this->color($this->gris); $this->SetFont('Arial', 'B', 6.8);
        $this->Cell(0, 4, $this->t(mb_strtoupper($etiqueta, 'UTF-8')), 0, 1, 'L');
        $vacio = trim((string)$texto) === '';
        $this->color($vacio ? $this->gris : $this->texto); $this->SetFont('Arial', '', 9.5);
        $this->MultiCell(0, 4.8, $vacio ? '-' : $this->t($texto), 0, 'L');
        $this->Ln(2.5);
    }

    /**
     * Campos de un examen: los cortos se reparten en filas de $columnas y los largos ocupan su propio bloque.
     * $pares: array('Etiqueta'=>'valor', ...)
     */
    function campos($pares, $columnas = 3)
    {
        $pendiente = array();
        $volcar = function () use (&$pendiente) {
            if ($pendiente) { $this->fila($pendiente); $pendiente = array(); }
        };
        foreach ($pares as $etiqueta => $valor) {
            $v = trim((string)$valor);
            if (strlen($v) > 38 || strpos($v, "\n") !== false) {
                $volcar();
                $this->bloque($etiqueta, $v);
            } else {
                $pendiente[] = array($etiqueta, $v);
                if (count($pendiente) === $columnas) { $volcar(); }
            }
        }
        $volcar();
    }

    /** Polígono relleno con borde fino (FPDF no lo trae). $pts: array(array(x,y), ...) en milímetros. */
    function poligono($pts, $relleno = true)
    {
        $ops = '';
        foreach ($pts as $i => $pt) {
            $ops .= sprintf('%.2F %.2F %s ', $pt[0] * $this->k, ($this->h - $pt[1]) * $this->k, $i === 0 ? 'm' : 'l');
        }
        $this->_out($ops.($relleno ? 'b' : 's'));
    }

    /** Pieza dental de cinco zonas: centro y cuatro caras, coloreadas según su estado. */
    protected function pieza($x, $y, $s, $d)
    {
        $i = $s / 3;
        $colores = array('white' => array(255,255,255), 'red' => $this->rojo, 'blue' => array(31,100,200));
        $cara = function ($clave) use ($d, $colores) { return $colores[isset($d[$clave]) && isset($colores[$d[$clave]]) ? $d[$clave] : 'white']; };
        $this->color($this->gris, 'draw'); $this->SetLineWidth(0.15);
        $zonas = array(
            'ar' => array(array($x,$y), array($x+$s,$y), array($x+$s-$i,$y+$i), array($x+$i,$y+$i)),
            'de' => array(array($x+$s,$y), array($x+$s,$y+$s), array($x+$s-$i,$y+$s-$i), array($x+$s-$i,$y+$i)),
            'ab' => array(array($x+$s,$y+$s), array($x,$y+$s), array($x+$i,$y+$s-$i), array($x+$s-$i,$y+$s-$i)),
            'iz' => array(array($x,$y+$s), array($x,$y), array($x+$i,$y+$i), array($x+$i,$y+$s-$i)),
            'sup' => array(array($x+$i,$y+$i), array($x+$s-$i,$y+$i), array($x+$s-$i,$y+$s-$i), array($x+$i,$y+$s-$i)),
        );
        foreach ($zonas as $clave => $pts) { $this->color($cara($clave), 'fill'); $this->poligono($pts); }
    }

    /** Odontograma completo (dientes permanentes y de leche) con leyenda y tabla de hallazgos. */
    function odontograma($piezas)
    {
        $por = array(); foreach ($piezas as $p) { $por[(string)$p['diente']] = $p; }
        $codigos = array('CORONA NECESARIA'=>'CN','CORONA REALIZADA'=>'CR','EXTRACCION NECESARIA'=>'XN','EXTRACCION REALIZADA'=>'XR','ENDODONCIA NECESARIA'=>'EN','ENDODONCIA REALIZADA'=>'ER',
            'SELLANTE REALIZADO'=>'SR','SELLANTE NECESARIO'=>'SN','PROTESIS TOTAL NECESARIA'=>'PTN','PROTESIS TOTAL REALIZADA'=>'PTR','PROTESIS FIJA REALIZADA I'=>'PFR-I',
            'PROTESIS FIJA REALIZADA F'=>'PFR-F','PROTESIS REALIZADA'=>'PR','PROTESIS REMOVIBLE REALIZADA I'=>'PRR-I','PROTESIS REMOVIBLE REALIZADA F'=>'PRR-F',
            'PROTESIS FIJA NECESARIA I'=>'PFN-I','PROTESIS FIJA NECESARIA F'=>'PFN-F','PROTESIS REMOVIBLE NECESARIA I'=>'PRN-I','PROTESIS REMOVIBLE NECESARIA F'=>'PRN-F','PROTESIS NECESARIA'=>'PN');
        $grupos = array(
            array(array(18,17,16,15,14,13,12,11), array(21,22,23,24,25,26,27,28)),
            array(array(55,54,53,52,51), array(61,62,63,64,65)),
            array(array(85,84,83,82,81), array(71,72,73,74,75)),
            array(array(48,47,46,45,44,43,42,41), array(31,32,33,34,35,36,37,38)),
        );
        $cw = 11; $s = 8; $hueco = 8; $presentes = array();
        $this->espacio(110);
        $this->Ln(1);
        foreach ($grupos as $g) {
            $ancho = (count($g[0]) + count($g[1])) * $cw + $hueco;
            $x0 = $this->lMargin + ($this->areaUtil() - $ancho) / 2; $y = $this->GetY();
            $x = $x0;
            foreach (array($g[0], $g[1]) as $mitad => $dientes) {
                foreach ($dientes as $n) {
                    $d = isset($por[(string)$n]) ? $por[(string)$n] : array();
                    $this->SetXY($x, $y); $this->color($this->gris); $this->SetFont('Arial', 'B', 6.5);
                    $this->Cell($cw, 3.5, (string)$n, 0, 0, 'C');
                    $this->pieza($x + ($cw - $s) / 2, $y + 4, $s, $d);
                    $estado = isset($d['estado']) ? mb_strtoupper(trim($d['estado']), 'UTF-8') : 'NORMAL';
                    if ($estado !== 'NORMAL' && $estado !== '') {
                        $cod = isset($codigos[$estado]) ? $codigos[$estado] : '*'; $presentes[$cod] = $estado;
                        $this->color($this->rojo); $this->SetFont('Arial', 'B', 5.5);
                        $this->SetXY($x, $y + 12.4); $this->Cell($cw, 3, $cod, 0, 0, 'C');
                    }
                    $x += $cw;
                }
                $x += $hueco;
            }
            $this->SetY($y + 18);
        }
        $this->Ln(1);
        // Leyenda de colores
        $x = $this->lMargin; $y = $this->GetY();
        $leyenda = array(array(array(255,255,255), 'Sano'), array($this->rojo, 'Requiere tratamiento'), array(array(31,100,200), 'Tratamiento realizado'));
        $this->SetFont('Arial', '', 7.5);
        foreach ($leyenda as $l) {
            $this->color($l[0], 'fill'); $this->color($this->gris, 'draw'); $this->Rect($x, $y + 0.6, 4, 4, 'DF');
            $this->SetXY($x + 5.5, $y); $this->color($this->texto);
            $w = $this->GetStringWidth($this->t($l[1])) + 3; $this->Cell($w, 5.2, $this->t($l[1]), 0, 0, 'L');
            $x += 5.5 + $w + 6;
        }
        $this->SetXY($this->lMargin, $y + 8);
        // Hallazgos
        $nombres = array('sup' => 'Centro', 'ar' => 'Arriba', 'ab' => 'Abajo', 'iz' => 'Izquierda', 'de' => 'Derecha');
        $filas = array();
        foreach ($piezas as $p) {
            $caras = array();
            foreach ($nombres as $k => $nombre) {
                if (isset($p[$k]) && $p[$k] === 'red') { $caras[] = $nombre.': requiere'; }
                elseif (isset($p[$k]) && $p[$k] === 'blue') { $caras[] = $nombre.': realizado'; }
            }
            $estado = mb_strtoupper(trim((string)$p['estado']), 'UTF-8');
            if ($caras || ($estado !== 'NORMAL' && $estado !== '')) {
                $filas[] = array('diente' => $p['diente'], 'estado' => ($estado === 'NORMAL' ? '' : str_replace(array('Extraccion','Protesis'), array('Extracción','Prótesis'), mb_convert_case(mb_strtolower($estado, 'UTF-8'), MB_CASE_TITLE, 'UTF-8'))),
                    'codigo' => isset($codigos[$estado]) ? $codigos[$estado] : '', 'caras' => implode(' · ', $caras));
            }
        }
        usort($filas, function ($a, $b) { return (int)$a['diente'] <=> (int)$b['diente']; });
        $this->seccion('Hallazgos por pieza');
        $this->tabla(array(
            array('t' => 'Pieza', 'w' => 12, 'k' => 'diente'),
            array('t' => 'Estado', 'w' => 52, 'k' => 'estado'),
            array('t' => 'Código', 'w' => 16, 'k' => 'codigo'),
            array('t' => 'Caras marcadas', 'w' => 70, 'k' => 'caras'),
        ), $filas, array('vacio' => 'Sin hallazgos: todas las piezas están registradas como sanas.'));
    }

    /** Subtítulo dentro de una sección. */
    function subtitulo($texto)
    {
        $this->espacio(22);
        $this->Ln(1);
        $this->color($this->verdeOscuro); $this->SetFont('Arial', 'B', 10.5);
        $this->Cell(0, 6, $this->t($texto), 0, 1, 'L');
        $this->color($this->texto);
    }

    /** Lista numerada de pasos. */
    function pasos($pasos)
    {
        $this->SetFont('Arial', '', 9.5);
        foreach (array_values($pasos) as $i => $paso) {
            $this->SetFont('Arial', '', 9.5);
            $this->espacio(max(7, $this->nbLineas($this->areaUtil() - 9, $this->t($paso)) * 4.8 + 1.2));
            $y = $this->GetY();
            $this->color($this->verde, 'fill'); $this->color(array(255,255,255));
            $this->SetFont('Arial', 'B', 8);
            $this->SetXY($this->lMargin + 1, $y + 0.4); $this->Cell(5, 5, (string)($i + 1), 0, 0, 'C', true);
            $this->color($this->texto); $this->SetFont('Arial', '', 9.5);
            $this->SetXY($this->lMargin + 9, $y);
            $this->MultiCell($this->areaUtil() - 9, 4.8, $this->t($paso), 0, 'L');
            $this->Ln(1.2);
        }
        $this->Ln(1);
    }

    /** Aviso de lista vacía. */
    function aviso($texto)
    {
        $this->color($this->gris); $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 7, $this->t($texto), 0, 1, 'L');
        $this->color($this->texto);
    }

    /** Número de líneas que ocupa un texto en un ancho dado (con la fuente actual). */
    function nbLineas($w, $txt)
    {
        $cw = $this->CurrentFont['cw'];
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', (string)$txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") { $nb--; }
        $sep = -1; $i = 0; $j = 0; $l = 0; $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") { $i++; $sep = -1; $j = $i; $l = 0; $nl++; continue; }
            if ($c == ' ') { $sep = $i; }
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) { if ($i == $j) { $i++; } } else { $i = $sep + 1; }
                $sep = -1; $j = $i; $l = 0; $nl++;
            } else { $i++; }
        }
        return $nl;
    }

    /**
     * Tabla con encabezado verde, filas alternadas y celdas que se ajustan al texto.
     * $cols: array(array('t'=>'Título','w'=>peso,'a'=>'L|C|R','k'=>'clave' o función($fila)), ...)
     */
    function tabla($cols, $filas, $opt = array())
    {
        $fs = isset($opt['fuente']) ? $opt['fuente'] : 8; $lh = isset($opt['alto']) ? $opt['alto'] : 4.4;
        $total = 0; foreach ($cols as $c) { $total += $c['w']; }
        $disp = $this->areaUtil(); $anchos = array();
        foreach ($cols as $c) { $anchos[] = $disp * $c['w'] / $total; }
        $encabezado = function () use ($cols, $anchos, $fs) {
            $this->color($this->verdeOscuro, 'fill'); $this->color(array(255,255,255)); $this->color($this->verdeOscuro, 'draw');
            $this->SetFont('Arial', 'B', $fs - 0.5);
            foreach ($cols as $i => $c) { $this->Cell($anchos[$i], 6.5, $this->t($c['t']), 0, 0, isset($c['a']) ? $c['a'] : 'L', true); }
            $this->Ln();
            $this->color($this->texto);
        };
        $this->espacio(26);
        $encabezado();
        $this->SetFont('Arial', '', $fs);
        if (!$filas) { $this->Ln(1); $this->aviso(isset($opt['vacio']) ? $opt['vacio'] : 'No hay registros para mostrar.'); return; }
        $n = 0;
        foreach ($filas as $fila) {
            $valores = array(); $maxLineas = 1;
            $this->SetFont('Arial', '', $fs);
            foreach ($cols as $i => $c) {
                $k = $c['k'];
                $v = is_callable($k) ? $k($fila) : (isset($fila[$k]) ? $fila[$k] : '');
                $v = $this->t($v);
                $valores[$i] = $v;
                $maxLineas = max($maxLineas, $this->nbLineas($anchos[$i], $v));
            }
            $h = $maxLineas * $lh + 1.6;
            if ($this->GetY() + $h > $this->PageBreakTrigger) { $this->AddPage($this->CurOrientation); $encabezado(); $this->SetFont('Arial', '', $fs); }
            $x = $this->lMargin; $y = $this->GetY();
            if ($n % 2 === 1) { $this->color($this->fondo, 'fill'); $this->Rect($x, $y, $disp, $h, 'F'); }
            $this->color($this->linea, 'draw'); $this->Line($x, $y + $h, $x + $disp, $y + $h);
            $this->color($this->texto);
            foreach ($cols as $i => $c) {
                $this->SetXY($x, $y + 0.8);
                $this->MultiCell($anchos[$i], $lh, $valores[$i], 0, isset($c['a']) ? $c['a'] : 'L');
                $x += $anchos[$i];
            }
            $this->SetXY($this->lMargin, $y + $h);
            $n++;
        }
        $this->Ln(2);
    }

    /** Totales en recuadros: array('Mujeres'=>3, ...). */
    function resumen($pares)
    {
        $this->espacio(16);
        $this->Ln(2);
        $x = $this->lMargin; $y = $this->GetY(); $w = 34; $gap = 3;
        foreach ($pares as $etiqueta => $valor) {
            if ($x + $w > $this->lMargin + $this->areaUtil()) { $x = $this->lMargin; $y += 13; }
            $this->color($this->fondo, 'fill'); $this->color($this->linea, 'draw');
            $this->Rect($x, $y, $w, 11, 'DF');
            $this->SetXY($x, $y + 1);
            $this->color($this->gris); $this->SetFont('Arial', 'B', 6.5);
            $this->Cell($w, 3.5, $this->t(mb_strtoupper($etiqueta, 'UTF-8')), 0, 2, 'C');
            $this->color($this->verdeOscuro); $this->SetFont('Arial', 'B', 11);
            $this->Cell($w, 5, (string)$valor, 0, 0, 'C');
            $x += $w + $gap;
        }
        $this->SetXY($this->lMargin, $y + 14);
        $this->color($this->texto);
    }

    /** Líneas de firma al final del documento. $firmas: array('Nombre o cargo', ...). */
    function firmas($firmas)
    {
        $this->espacio(34);
        $this->Ln(16);
        $n = count($firmas); $cw = $this->areaUtil() / max(1, $n); $y = $this->GetY();
        $this->color($this->gris, 'draw');
        foreach ($firmas as $i => $f) {
            $x = $this->lMargin + $i * $cw;
            $this->Line($x + 12, $y, $x + $cw - 12, $y);
            $this->SetXY($x, $y + 1.5);
            $this->color($this->texto); $this->SetFont('Arial', 'B', 8.5);
            $this->Cell($cw, 4.5, $this->t($f[0]), 0, 2, 'C');
            $this->color($this->gris); $this->SetFont('Arial', '', 7.5);
            $this->Cell($cw, 4, $this->t(isset($f[1]) ? $f[1] : 'Firma y sello'), 0, 0, 'C');
        }
        $this->SetXY($this->lMargin, $y + 12);
    }

    /** Edad legible a partir del intervalo de PostgreSQL ("34 years 3 mons"). */
    function edadTexto($edad)
    {
        $e = (string)$edad;
        if (preg_match('/(\d+)\s+year/', $e, $a)) { return $a[1].($a[1] == 1 ? ' año' : ' años'); }
        if (preg_match('/(\d+)\s+mon/', $e, $a)) { return $a[1].($a[1] == 1 ? ' mes' : ' meses'); }
        if (preg_match('/(\d+)\s+day/', $e, $a)) { return $a[1].($a[1] == 1 ? ' día' : ' días'); }
        return $e;
    }
}
