<?php
/* Helpers for the REST API (JSON only, read-only, open data). */
define('API_REQUEST', true);
require_once __DIR__ . '/db.php';

ini_set('display_errors', '0');

function api_json($payload, $status = 200)
{
    http_response_code($status);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function api_error($message, $status = 400, $errors = null)
{
    $body = ['success' => false, 'message' => $message];
    if ($errors) {
        $body['errors'] = $errors;
    }
    api_json($body, $status);
}

function api_boot()
{
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');          // open data: any website may read it
    header('Access-Control-Allow-Methods: GET, HEAD, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Accept');
    header('X-Content-Type-Options: nosniff');
    set_exception_handler(function ($ex) {
        error_log((string)$ex);
        api_error('Server error.', 500);
    });
    $m = $_SERVER['REQUEST_METHOD'];
    if ($m === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
    if ($m !== 'GET' && $m !== 'HEAD') {
        header('Allow: GET, HEAD, OPTIONS');
        api_error('Method not allowed. This open-data API is read-only (GET).', 405);
    }
}

/* Returns a trimmed string query parameter, or null if absent; flags arrays as errors. */
function api_param($name, &$errors, $max = 100)
{
    if (!isset($_GET[$name])) {
        return null;
    }
    if (!is_string($_GET[$name])) {
        $errors[$name][] = "The $name parameter must be a single value.";
        return null;
    }
    $v = trim($_GET[$name]);
    if ($v === '') {
        return null;
    }
    if (str_len($v) > $max) {
        $errors[$name][] = "The $name parameter may not be longer than $max characters.";
        return null;
    }
    return $v;
}
