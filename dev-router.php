<?php
// Router for the loopback-only PHP development server.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$root = realpath(__DIR__);
$file = realpath(__DIR__.$path);
if (str_contains($path, "\0") || preg_match('~(^|/)(\.[^/]*|application|system|scripts|user_guide)(/|$)~i', $path)) {
    http_response_code(404); exit('Not found');
}
if (preg_match('~^/(assets|bootstrap)/~', $path)) {
    if ($file && str_starts_with($file, $root.'/') && is_file($file)
        && preg_match('/\.(css|js|png|jpe?g|gif|svg|ico|woff2?|ttf|eot|map)$/i', $file)) {
        return false;
    }
    http_response_code(404); exit('Not found');
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/index.php';
require __DIR__.'/index.php';
