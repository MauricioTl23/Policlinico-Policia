<?php
// Authenticated streaming encryption. No passwords/keys are accepted on the command line.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
if(!extension_loaded('sodium')){fwrite(STDERR,"Falta la extensión sodium de PHP.\n");exit(1);}
$mode=$argv[1]??'';$keyFile=getenv('POLI_BACKUP_KEY');$input=$argv[2]??'';$output=$argv[3]??'';$createdOutput=false;
try{
 if(!in_array($mode,['encrypt','decrypt'],true)||!is_file($keyFile?:'')||$input===$output){throw new RuntimeException('Parámetros de cifrado no válidos.');}
 $key=file_get_contents($keyFile);if(strlen($key)!==SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_KEYBYTES){throw new RuntimeException('Clave de respaldo no válida.');}
 $in=@fopen($input,'rb');$out=@fopen($output,'xb');$createdOutput=is_resource($out);if(!$in||!$out){throw new RuntimeException('No se pudo abrir el archivo.');}chmod($output,0600);
 $read=function($n)use($in){$s='';while(strlen($s)<$n&&!feof($in)){$part=fread($in,$n-strlen($s));if($part===false){throw new RuntimeException('Error de lectura.');}$s.=$part;}if(strlen($s)!==$n){throw new RuntimeException('Respaldo truncado.');}return $s;};
 $write=function($s)use($out){while($s!==''){$n=fwrite($out,$s);if($n===false||$n===0){throw new RuntimeException('Error al escribir el respaldo.');}$s=substr($s,$n);}};
 if($mode==='encrypt'){
  [$state,$header]=sodium_crypto_secretstream_xchacha20poly1305_init_push($key);$write('POLIBKP1'.$header);
  while(!feof($in)){$chunk=fread($in,1048576);if($chunk===false){throw new RuntimeException('Error de lectura.');}if($chunk===''){break;}$cipher=sodium_crypto_secretstream_xchacha20poly1305_push($state,$chunk);$write(pack('N',strlen($cipher)).$cipher);}
  $cipher=sodium_crypto_secretstream_xchacha20poly1305_push($state,'','',SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL);$write(pack('N',strlen($cipher)).$cipher);
 }else{
  if($read(8)!=='POLIBKP1'){throw new RuntimeException('Formato no reconocido.');}$state=sodium_crypto_secretstream_xchacha20poly1305_init_pull($read(SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES),$key);$final=false;
  while(!$final){$size=unpack('N',$read(4))[1];if($size<17||$size>1048593){throw new RuntimeException('Bloque no válido.');}$pair=sodium_crypto_secretstream_xchacha20poly1305_pull($state,$read($size));if($pair===false){throw new RuntimeException('No se pudo autenticar el respaldo: clave incorrecta o archivo modificado.');}[$plain,$tag]=$pair;if(!in_array($tag,[SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_MESSAGE,SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL],true)){throw new RuntimeException('Etiqueta de bloque no válida.');}$write($plain);$final=$tag===SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL;}
  if(fread($in,1)!==''){throw new RuntimeException('Datos adicionales no válidos.');}
 }
 fflush($out);if(function_exists('fsync')){fsync($out);}fclose($in);fclose($out);sodium_memzero($key);
}catch(Throwable $e){if(isset($out)&&is_resource($out)){fclose($out);}if(isset($in)&&is_resource($in)){fclose($in);}if($createdOutput&&is_file($output)){unlink($output);}fwrite(STDERR,$e->getMessage()."\n");exit(1);}
