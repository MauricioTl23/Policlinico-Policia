<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$title=htmlspecialchars((string)$heading,ENT_QUOTES,'UTF-8');$text=(string)$message;
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<title><?=htmlspecialchars(strip_tags($title),ENT_QUOTES,'UTF-8')?> · POLI Salud</title>
<link rel="stylesheet" href="<?=function_exists('base_url')?htmlspecialchars(base_url('assets/css/error.css'),ENT_QUOTES,'UTF-8'):'/assets/css/error.css'?>">
</head>
<body><main>
<h1><?=$title?></h1>
<?=$text?>
<a href="<?=function_exists('base_url')?htmlspecialchars(base_url(),ENT_QUOTES,'UTF-8'):'/'?>">Volver al inicio</a>
</main></body>
</html>
