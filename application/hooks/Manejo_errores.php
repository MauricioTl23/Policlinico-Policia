<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * En producción, una excepción o un error fatal muestra una página genérica en español y deja el detalle
 * en application/logs. En desarrollo se conserva el comportamiento normal de CodeIgniter.
 */
class Manejo_errores
{
    private static function pagina()
    {
        if (!headers_sent()) { http_response_code(500);header('Content-Type: text/html; charset=UTF-8');header('Cache-Control: no-store'); }
        while (ob_get_level() > 0) { @ob_end_clean(); }
        $heading = 'No pudimos completar la operación';
        $message = '<p>Ocurrió un problema inesperado. No se guardaron cambios. Inténtalo de nuevo y, si continúa, avisa a la administración del sistema.</p>';
        include APPPATH.'views/errors/html/error_general.php';
    }
    public function registrar()
    {
        if (ENVIRONMENT === 'development') { return; }
        set_exception_handler(function ($exception) {
            log_message('error', 'Severity: error --> Exception: '.$exception->getMessage().' '.$exception->getFile().' '.$exception->getLine());
            self::pagina();
            exit(1);
        });
        register_shutdown_function(function () {
            $error = error_get_last();
            if ($error && in_array($error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR), true)) {
                log_message('error', 'Severity: Fatal --> '.$error['message'].' '.$error['file'].' '.$error['line']);
                self::pagina();
            }
        });
    }
}
