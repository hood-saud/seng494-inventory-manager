<?php

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if ($path === '/assets/app.css') {
    return false;
}
if ($path === '/' || $path === '/index.php') {
    require __DIR__.'/index.php';

    return true;
}
http_response_code(404);
echo 'Not found.';

return true;
