<?php
session_start();

$_SESSION = [];

$params = session_get_cookie_params();

setcookie(
    session_name(),
    '',
    strtotime('-1 year'),
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly']
);

session_destroy();

header('Location: login.php');
exit();