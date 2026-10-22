<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$title='No pudimos completar la operación';$text='<p>Hubo un problema al acceder a la base de datos. No se guardaron cambios. Inténtalo de nuevo y, si continúa, avisa a la administración del sistema.</p>';
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<title><?=htmlspecialchars(strip_tags($title),ENT_QUOTES,'UTF-8')?> · POLI Salud</title>
<style>
:root{color-scheme:light dark;--bg:#f0f5ee;--card:#fff;--ink:#14301f;--muted:#5d6f64;--btn:#1f6b3a;--line:#dce6dd}
@media (prefers-color-scheme:dark){:root{--bg:#0b130e;--card:#142019;--ink:#e9f3eb;--muted:#92a89a;--btn:#2a8f53;--line:#26392c}}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:var(--bg);color:var(--ink);font:16px/1.6 "Avenir Next",Avenir,"Segoe UI",system-ui,sans-serif}
main{max-width:520px;width:100%;background:var(--card);border:1px solid var(--line);border-radius:18px;padding:34px;box-shadow:0 18px 50px -28px rgba(18,58,36,.5)}
main:before{content:"";display:block;height:5px;margin:-34px -34px 26px;border-radius:18px 18px 0 0;background:linear-gradient(90deg,#c8102e 0 33.4%,#f6c945 33.4% 66.7%,#2a8f53 66.7%)}
h1{margin:0 0 10px;font-size:26px}p{margin:0 0 14px;color:var(--muted)}a{display:inline-block;margin-top:8px;padding:11px 20px;border-radius:10px;background:var(--btn);color:#fff;text-decoration:none;font-weight:650}
</style>
</head>
<body><main>
<h1><?=$title?></h1>
<?=$text?>
<a href="<?=function_exists('base_url')?htmlspecialchars(base_url(),ENT_QUOTES,'UTF-8'):'/'?>">Volver al inicio</a>
</main></body>
</html>
