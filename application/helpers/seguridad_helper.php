<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Native CI CSRF hidden field; also used in directory row forms. */
function poli_csrf_field()
{
    $app =& get_instance();
    return '<input type="hidden" name="'.html_escape($app->security->get_csrf_token_name()).'" value="'.html_escape($app->security->get_csrf_hash()).'">';
}
