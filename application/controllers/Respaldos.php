<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Respaldos extends MY_Controller
{
 public function index(){
  $this->load->helper('respaldos');$data=['backup'=>poli_backup_status()];
  $this->load->view('templete/header');$this->load->view('respaldos',$data);$this->load->view('templete/footer');
 }
 public function descargar(){
  if($this->input->method()!=='post'){show_error('Usa el botón de descarga del apartado Respaldos.',405);}
  $state=json_decode(@file_get_contents(FCPATH.'.local/backup-state.json')?:'{}',true);
  $cfg=json_decode(@file_get_contents(FCPATH.'.local/backup-config.json')?:'{}',true);
  $meta=is_array($state['local']??null)?$state['local']:[];$name=$meta['filename']??'';
  if(!is_string($name)||!preg_match('/^poli-\d{8}T\d{6}Z-[a-f0-9]{8}\.pbackup$/D',$name)||empty($meta['restore_verified_at'])||!is_string($meta['sha256']??null)){
   show_error('Todavía no hay una copia verificada disponible para descargar.',409);
  }
  $directory=is_string($cfg['local_dir']??null)?realpath($cfg['local_dir']):false;
  $path=$directory?realpath($directory.DIRECTORY_SEPARATOR.$name):false;
  if(!$directory||!$path||$path!==$directory.DIRECTORY_SEPARATOR.$name||!is_file($path)){show_error('La copia ya no está disponible. Recarga la página o consulta al encargado de mantenimiento.',409);}
  $file=@fopen($path,'rb');if(!$file){show_error('No se pudo abrir la copia. Consulta al encargado de mantenimiento.',409);}
  $stat=fstat($file);$hash=hash_init('sha256');hash_update_stream($hash,$file);$digest=hash_final($hash);rewind($file);
  if(!hash_equals($meta['sha256'],$digest)||fread($file,8)!=='POLIBKP1'){fclose($file);show_error('La copia no superó la comprobación de integridad. No se descargó ningún dato.',409);}
  rewind($file);
  @set_time_limit(0);
  if(session_status()===PHP_SESSION_ACTIVE){session_write_close();}
  header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.$name.'"');
  header('Content-Length: '.(int)$stat['size']);header('Cache-Control: no-store, private');header('Pragma: no-cache');header('X-Content-Type-Options: nosniff');
  while(!feof($file)){ $chunk=fread($file,1048576);if($chunk===false){break;}echo $chunk; }
  fclose($file);exit;
 }
}
