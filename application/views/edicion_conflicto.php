<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Revisa la versión del registro · POLI Salud</title>
<link rel="stylesheet" href="<?=html_escape(base_url('assets/css/error.css'))?>">
</head>
<body><main>
<h1>Estos datos cambiaron mientras los editabas</h1>
<p><?=html_escape($message)?></p>
<?php if($draft!==''): ?>
<h2>Tu edición sin guardar</h2>
<p>Puedes copiar este texto antes de volver al historial. Revisa los cambios actuales antes de incorporarlo.</p>
<textarea rows="16" cols="55" readonly aria-label="Tu edición sin guardar"><?=html_escape($draft)?></textarea>
<?php endif; ?>
<p><a href="<?=html_escape($return_url)?>">Volver al historial</a></p>
</main></body></html>
