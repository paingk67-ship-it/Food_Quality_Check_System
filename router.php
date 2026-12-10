<?php
/*
 * Router for PHP's built-in development server (no Apache needed):
 *     php -S 127.0.0.1:8000 router.php
 * Gives pretty API URLs and blocks private folders, like .htaccess does on Apache.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (preg_match('#^/api/(products|inspections)/?$#', $path, $m)) {
    require __DIR__ . '/api/' . $m[1] . '.php';
    return true;
}
if (preg_match('#^/(includes|storage|database)(/|$)#', $path) || preg_match('#\.(sqlite3?|db|sql|env|yml|md|txt)$#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
return false; // let the built-in server serve the file normally
