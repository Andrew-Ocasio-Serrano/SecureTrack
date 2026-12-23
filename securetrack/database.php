<?php

$dsn = 'mysql:host=localhost;dbname=security_incidents_db';
$username = 'root';
$password = '';

try {
    $db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    $error = $e->getMessage();
    include 'database_error.php';
    exit();
}