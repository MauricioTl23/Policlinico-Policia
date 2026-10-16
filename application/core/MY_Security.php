<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Security extends CI_Security
{
    public function csrf_show_error()
    {
        show_error('No se pudo verificar el formulario. Recarga la página y vuelve a intentarlo.',403,'Formulario vencido o no válido');
    }
}
