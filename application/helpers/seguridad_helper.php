<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Native CI CSRF hidden field; also used in directory row forms. */
function poli_csrf_field()
{
    $app =& get_instance();
    return '<input type="hidden" name="'.html_escape($app->security->get_csrf_token_name()).'" value="'.html_escape($app->security->get_csrf_hash()).'">'
        .'<input type="hidden" name="poli_historial" value="'.html_escape(poli_contexto_historial()).'">'
        .'<input type="hidden" name="poli_edicion" value="'.html_escape(poli_versiones_edicion()).'">';
}

/** URL de un recurso estático con su fecha de modificación, para que los navegadores recarguen los cambios. */
function asset_url($path)
{
    $file=FCPATH.$path;
    return base_url($path).(is_file($file)?'?v='.filemtime($file):'');
}

/** Contexto de la ficha renderizada, vinculado a esta sesión y cuenta. No sustituye permisos ni CSRF. */
function poli_contexto_historial()
{
    $app =& get_instance();
    $h=$app->session->userdata('historial');
    if ($app->session->userdata('login')!=1 || !is_array($h) || empty($h[0])) { return ''; }
    $secret=$app->session->userdata('contexto_historial_clave');
    if (!is_string($secret) || strlen($secret)!==64) {
        $secret=bin2hex(random_bytes(32));$app->session->set_userdata('contexto_historial_clave',$secret);
    }
    $id=(string)(int)$h[0];
    return $id.'.'.hash_hmac('sha256',$id.':'.$app->session->userdata('account_id').':'.$app->session->userdata('credential_version'),$secret);
}

/** Enlaces clínicos mantienen el contexto de la página, incluso al abrir otra pestaña. */
function poli_historial_url($path)
{
    $url=base_url($path);$token=poli_contexto_historial();
    return $token===''?$url:$url.(strpos($url,'?')===false?'?':'&').'poli_historial='.rawurlencode($token);
}

/** Versión capturada antes de consultar los valores que se muestran en el formulario. */
function poli_versiones_edicion()
{
    $app =& get_instance();
    return isset($app->edicion_versiones)?$app->edicion_versiones:'';
}
