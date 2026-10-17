<?php
defined('BASEPATH') OR exit('No direct script access allowed');
function poli_backup_status(){
 $raw=@file_get_contents(FCPATH.'.local/backup-state.json');$state=$raw?json_decode($raw,true):[];if(!is_array($state)){$state=[];}
 $local=is_array($state['local']??null)?$state['local']:[];
 foreach(['created_at','restore_verified_at'] as $key){if(!is_string($local[$key]??null)){$local[$key]=null;}}
 $error=$state['last_error']??null;if($error!==null&&!is_string($error)){$error='No se pudo interpretar el estado del respaldo.';}
 $rawConfig=@file_get_contents(FCPATH.'.local/backup-config.json');$cfg=$rawConfig?json_decode($rawConfig,true):[];$hours=is_array($cfg)&&is_int($cfg['interval_hours']??null)?max(1,$cfg['interval_hours']):4;
 $created=strtotime($local['created_at']??'');$fresh=$created&&time()-$created<2*$hours*3600;$verified=!empty($local['restore_verified_at']);
 $downloadable=$verified&&is_string($local['filename']??null)&&preg_match('/^poli-\d{8}T\d{6}Z-[a-f0-9]{8}\.pbackup$/D',$local['filename']);
 return ['level'=>$fresh&&$verified&&!$error?'success':'danger','message'=>$error?'La última ejecución de respaldo falló. Revisa la configuración con el ingeniero.':(!$fresh||!$verified?'No hay un respaldo local verificado reciente.':'La copia automática en esta PC está verificada.'),'local_at'=>$local['created_at'],'restore_at'=>$local['restore_verified_at'],'error'=>$error,'downloadable'=>(bool)$downloadable];
}
