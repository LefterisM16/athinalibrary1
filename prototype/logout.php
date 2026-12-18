<?php
require_once __DIR__ . '/lib/app.php';
requireLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validToken()) {
    http_response_code(403);
    exit('Forbidden Action');
}
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();
go('index.php');
