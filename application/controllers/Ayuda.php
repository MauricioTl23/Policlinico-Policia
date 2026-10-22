<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Ayuda dentro del sistema y guía rápida en PDF, según el rol. */
class Ayuda extends MY_Controller
{
    private function secciones()
    {
        $this->config->load('ayuda', true);
        $ayuda = $this->config->item('ayuda', 'ayuda');
        $rol = (string)$this->session->userdata('rol');
        $secciones = array($ayuda['general']);
        if ($rol === 'Administrador Consultorio') {
            foreach ($ayuda['roles'] as $rolEquipo => $seccion) {
                if ($rolEquipo === 'Psicologo') {
                    $seccion['resumen'] .= ' Estas tareas corresponden exclusivamente al psicólogo.';
                    foreach ($seccion['tareas'] as &$tarea) { unset($tarea['enlace']); } unset($tarea);
                }
                $secciones[] = $seccion;
            }
        } elseif (isset($ayuda['roles'][$rol])) {
            $secciones[] = $ayuda['roles'][$rol];
        }
        return array($secciones, $ayuda['faq']);
    }
    public function index()
    {
        list($secciones, $faq) = $this->secciones();
        $this->load->view('templete/header');
        $this->load->view('ayuda', array('secciones' => $secciones, 'faq' => $faq));
        $this->load->view('templete/footer');
    }
    public function guia()
    {
        if ($this->input->method() !== 'post') { show_error('Usa el botón «Descargar la guía en PDF» de la ayuda.', 405); }
        list($secciones, $faq) = $this->secciones();
        $rol = (string)$this->session->userdata('rol');
        $this->load->library('Pdf');
        $pdf = new Pdf();
        $pdf->documentoClinico = false;
        $pdf->docTitulo = 'GUÍA RÁPIDA DE POLI SALUD';
        $pdf->docSubtitulo = $rol === 'Administrador Consultorio' ? 'Administración y orientación del equipo' : 'Para '.($rol === 'Recepcion' ? 'Recepción' : $rol);
        $pdf->usuario = trim((string)$this->session->userdata('completo'));
        $pdf->AddPage();
        foreach ($secciones as $seccion) {
            $pdf->espacio(60);
            $pdf->seccion($seccion['titulo']);
            $pdf->aviso($seccion['resumen']);
            foreach ($seccion['tareas'] as $tarea) {
                $pdf->subtitulo($tarea['titulo']);
                $pdf->pasos($tarea['pasos']);
            }
        }
        $pdf->espacio(40);
        $pdf->seccion('Preguntas frecuentes');
        foreach ($faq as $item) { $pdf->bloque($item['p'], $item['r']); }
        $pdf->Output('D', 'GuiaRapida.pdf');
    }
}
