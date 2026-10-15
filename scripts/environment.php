<?php
// Shared by the CLI tools and CodeIgniter. .env is private and never committed.
$envFile = dirname(__DIR__).'/.env';
if (is_file($envFile)) {
    foreach (parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: [] as $key => $value) {
        if (getenv($key) === false) { putenv($key.'='.$value); }
    }
}
date_default_timezone_set('America/La_Paz');
