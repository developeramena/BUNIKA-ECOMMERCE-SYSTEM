<?php

ini_set('error_reporting', E_ALL);
date_default_timezone_set('Asia/Dhaka');

$dbhost = 'localhost';
$dbname = 'YOUR_DATABASE_NAME';
$dbuser = 'YOUR_DATABASE_USER';
$dbpass = 'YOUR_DATABASE_PASSWORD';

define("BASE_URL", "http://localhost/bunika/");
define("ADMIN_URL", BASE_URL . "admin" . "/");

try {
    $pdo = new PDO(
        "mysql:host={$dbhost};dbname={$dbname}",
        $dbuser,
        $dbpass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    echo "Database connection failed.";
}