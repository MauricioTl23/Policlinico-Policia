<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Shared capture rules. Clinical narrative is not restricted to alphabetic text. */
class Validacion_entrada
{
    public function perfiles() {
        static $profiles;
        if ($profiles===null) { $profiles=json_decode(file_get_contents(APPPATH.'config/entrada.json'),true,512,JSON_THROW_ON_ERROR); }
        return $profiles;
    }
    public function nombre($value) {
        $value=preg_replace('/\s+/u',' ',trim($value));
        $value=preg_replace_callback('/\p{L}[\p{L}\p{M}]*/u',function($m) {
            $word=$m[0];
            // Preserve established mixed capitalization, such as McDonald.
            if (preg_match('/^\p{Lu}/u',$word) && preg_match('/\p{Ll}/u',$word)) { return $word; }
            return mb_convert_case($word,MB_CASE_TITLE,'UTF-8');
        },$value);
        $words=explode(' ',$value);
        foreach($words as $i=>&$word) {
            if ($i>0 && in_array(mb_strtolower($word,'UTF-8'),array('de','del','la','las','los','y'),true)) { $word=mb_strtolower($word,'UTF-8'); }
        }
        return implode(' ',$words);
    }
    public function campo($value,$rule,$required=false) {
        $label=$rule['label']??'Campo';$type=$rule['type']??'text';
        if (!is_string($value)) { return array($value,$label.': ingresa un solo valor válido.'); }
        if (!mb_check_encoding($value,'UTF-8') || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]|\p{Cf}/u',$value)) { return array($value,$label.': contiene caracteres no permitidos.'); }
        $value=trim(str_replace(array("\r\n","\r"),"\n",$value));
        if ($value==='') { return array($value,$required?$label.': completa este campo.':null); }
        if ($type==='name') { $value=$this->nombre($value); }
        if ($type==='ci'||$type==='code') { $value=mb_strtoupper(preg_replace('/[ \t]+/u',' ',$value),'UTF-8'); }
        if ($type==='choice') { foreach($rule['options'] as $option) { if (mb_strtoupper($option,'UTF-8')===mb_strtoupper($value,'UTF-8')) { $value=$option;break; } } }
        if ($type==='email') { $value=strtolower($value); }
        if (!in_array($type,array('number','id'),true) && mb_strlen($value,'UTF-8')>($rule['max']??2000)) { return array($value,$label.': usa hasta '.($rule['max']??2000).' caracteres.'); }
        $error=null;
        switch($type) {
            case 'name':
                if (!preg_match("/^\\p{L}[\\p{L}\\p{M}]*(?:[ '\x{2019}-]\\p{L}[\\p{L}\\p{M}]*)*$/uD",$value)) { $error='usa solo letras, espacios, apóstrofes o guiones; por ejemplo, Juan Manuel.'; }break;
            case 'ci':
                if (!preg_match('/^[0-9]+(?:-[0-9]+[A-Z])?$/D',$value)) { $error='usa un CI numérico; el complemento opcional va con guion, por ejemplo 1234567-1A.'; }break;
            case 'phone':
                $digits=preg_replace('/\D/','',$value);
                if ($value!=='0' && (!preg_match('/^\+?[0-9 ()-]+$/D',$value)||strlen($digits)<7||strlen($digits)>15||substr_count($value,'(')!==substr_count($value,')')||substr_count($value,'(')>1)) { $error='usa entre 7 y 15 dígitos, con + al inicio si corresponde. Déjalo vacío si no se conoce.'; }break;
            case 'number':
                $precision=$rule['precision']??2;$pattern=$precision?'/^\d+(?:[.,]\d{1,'.$precision.'})?$/D':'/^\d+$/D';
                $numeric=str_replace(',','.',$value);
                if (!preg_match($pattern,$value)||!is_finite((float)$numeric)||(float)$numeric<$rule['min']||(float)$numeric>$rule['max']) { $error='ingresa '.(!empty($rule['integer'])?'un número entero':'un número de hasta '.$precision.' decimales').' entre '.$rule['min'].' y '.$rule['max'].'.'; }
                else { $value=$numeric; }break;
            case 'id':
                if (!ctype_digit($value)||strlen($value)>10||(int)$value<1||(int)$value>2147483647) { $error='selecciona un registro válido.'; }break;
            case 'date':
                $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value);
                if (!$date || $date->format('Y-m-d')!==$value || $value<'0001-01-01' || (!empty($rule['past'])&&$value>date('Y-m-d'))) { $error='selecciona una fecha real que no esté en el futuro.'; }break;
            case 'time':if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',$value)) { $error='usa una hora válida, por ejemplo 09:30.'; }break;
            case 'pressure':
                $value=preg_replace('/\s*\/\s*/','/',$value);
                if (!preg_match('/^\d{1,3}\/\d{1,3}$/D',$value)) { $error='usa el formato 120/80, sin escribir mmHg.'; }break;
            case 'email':if (!filter_var($value,FILTER_VALIDATE_EMAIL)) { $error='escribe un correo electrónico válido.'; }break;
            case 'choice':if (!in_array($value,$rule['options'],true)) { $error='selecciona una de las opciones disponibles.'; }break;
            case 'code':if (!preg_match('/^[A-Z0-9][A-Z0-9.\-]*$/D',$value)) { $error='usa un código CIE-10 válido.'; }break;
        }
        return array($value,$error?$label.': '.$error:null);
    }
    public function validar($route,$input) {
        $profiles=$this->perfiles();$profile=$profiles[$route]??array('fields'=>array(),'required'=>array());
        $errors=array();$normalized=$input;
        foreach($profile['fields'] as $key=>$rule) {
            list($value,$error)=$this->campo($input[$key]??'',$rule,in_array($key,$profile['required'],true));
            if ($error) { $errors[$key]=$error; } else { $normalized[$key]=$value; }
        }
        return array($normalized,$errors);
    }
}
