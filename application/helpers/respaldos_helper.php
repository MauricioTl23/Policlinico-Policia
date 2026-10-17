<?php
defined('BASEPATH') OR exit('No direct script access allowed');
function poli_backup_status(){
 $raw=@file_get_contents(FCPATH.'.local/backup-state.json');$state=$raw?json_decode($raw,true):[];if(!is_array($state)){$state=[];}
 $local=is_array($state['local']??null)?$state['local']:[];$usb=is_array($state['usb']??null)?$state['usb']:[];
 foreach(['created_at','restore_verified_at'] as $key){if(!is_string($local[$key]??null)){$local[$key]=null;}}
 if(!is_string($usb['last_created_at']??null)){$usb['last_created_at']=null;}
 foreach(['usb_error','last_error'] as $key){if(isset($state[$key])&&!is_string($state[$key])){$state[$key]='No se pudo interpretar el estado del respaldo.';}}
 $rawConfig=@file_get_contents(FCPATH.'.local/backup-config.json');$cfg=$rawConfig?json_decode($rawConfig,true):[];$hours=is_array($cfg)&&is_int($cfg['interval_hours']??null)?max(1,$cfg['interval_hours']):4;
 $created=strtotime($local['created_at']??'');$fresh=$created&&time()-$created<2*$hours*3600;
 $external=strtotime($usb['last_created_at']??'');$full=$fresh&&!empty($local['restore_verified_at'])&&$external&&$external>=$created&&empty($state['usb_error'])&&empty($state['last_error']);
 return ['level'=>$full?'success':(!empty($state['last_error'])||!$fresh?'danger':'warning'),'message'=>$full?'Las copias local y USB están verificadas.':(!empty($state['last_error'])?'La última ejecución de respaldo falló. Revisa la configuración con el ingeniero.':(!$fresh?'No hay un respaldo local verificado reciente.':'La copia local está verificada; falta completar la protección en el USB.')),'local_at'=>$local['created_at']??null,'restore_at'=>$local['restore_verified_at']??null,'usb_at'=>$usb['last_created_at']??null,'usb_error'=>array_key_exists('usb_error',$state)?$state['usb_error']:'USB pendiente de configurar.','error'=>$state['last_error']??null,'bytes'=>(int)($local['bytes']??0)];
}
