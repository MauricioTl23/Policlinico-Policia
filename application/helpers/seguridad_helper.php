<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Native CI CSRF hidden field; also used in directory row forms. */
function poli_csrf_field()
{
    $app =& get_instance();
    return '<input type="hidden" name="'.html_escape($app->security->get_csrf_token_name()).'" value="'.html_escape($app->security->get_csrf_hash()).'">';
}

/** URL de un recurso estático con su fecha de modificación, para que los navegadores recarguen los cambios. */
function asset_url($path)
{
    $file=FCPATH.$path;
    return base_url($path).(is_file($file)?'?v='.filemtime($file):'');
}
