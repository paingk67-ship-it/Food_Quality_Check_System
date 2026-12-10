<?php
/* Helpers for the HTML pages: session, CSRF protection, flash messages, escaping, small renderers. */
require_once __DIR__ . '/db.php';

if (config('debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}
set_exception_handler(function ($ex) {
    error_log((string)$ex);
    http_response_code(500);
    echo '<h2>Something went wrong</h2><p>Please try again. Set APP_DEBUG=true to see details.</p>';
    if (config('debug')) {
        echo '<pre>' . htmlspecialchars((string)$ex) . '</pre>';
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const CATEGORIES = ['Dairy', 'Bakery', 'Beverage', 'Meat', 'Seafood',
                    'Fruit & Vegetable', 'Snack', 'Frozen Food', 'Other'];
const CRITERIA = ['appearance' => 'Appearance', 'color' => 'Color',
                  'smell' => 'Smell', 'packaging' => 'Packaging'];

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function fmt_date($d)
{
    $t = strtotime((string)$d);
    return $t ? date('d M Y', $t) : (string)$d;
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function set_flash($msg)
{
    $_SESSION['flash'] = $msg;
}

function pull_flash()
{
    $m = isset($_SESSION['flash']) ? $_SESSION['flash'] : '';
    unset($_SESSION['flash']);
    return $m;
}

/* ---- CSRF protection for every POST form ---- */
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $t = isset($_POST['_token']) ? (string)$_POST['_token'] : '';
        if (!hash_equals(csrf_token(), $t)) {
            http_response_code(419);
            die('<h2>Page expired</h2><p>Please go back, reload the page and try again.</p>');
        }
    }
}

function badge($result)
{
    return '<span class="badge ' . e($result) . '">' . e($result) . '</span>';
}

function nav_link($active, $key, $href, $label)
{
    return '<a href="' . $href . '" class="' . ($active === $key ? 'active' : '') . '">' . $label . '</a>';
}

function errors_html($errors)
{
    if (!$errors) {
        return '';
    }
    $out = '<div class="errors"><ul>';
    foreach ($errors as $er) {
        $out .= '<li>' . e($er) . '</li>';
    }
    return $out . '</ul></div>';
}

function scores_html($r)
{
    $out = '<div class="scores">';
    foreach (CRITERIA as $k => $label) {
        $out .= '<div class="score"><small>' . e($label) . '</small><b>' . (int)$r[$k] . '</b></div>';
    }
    return $out . '</div>';
}

function avg_html($r)
{
    $hint = $r['result'] === 'Pass' ? 'Pass when average is at least 3' : 'Fail when average is below 3';
    return '<div class="avg ' . e($r['result']) . '"><span>Average score: <b>'
        . number_format((float)$r['average'], 2) . '</b> <span class="muted">(' . $hint . ')</span></span>'
        . badge($r['result']) . '</div>';
}
