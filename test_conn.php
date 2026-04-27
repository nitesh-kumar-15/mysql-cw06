<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$cfgPath = __DIR__ . "/config.local.php";
if (!is_file($cfgPath)) {
    die(
        "Missing config.local.php. Copy config.local.php.example to config.local.php and fill in your credentials."
    );
}

$cfg = require $cfgPath;
$host = $cfg['db_host'] ?? 'localhost';
$user = $cfg['db_user'] ?? '';
$pass = $cfg['db_pass'] ?? '';
$db   = $cfg['db_name'] ?? '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connection successful";
echo " | Server: " . $conn->server_info;
$conn->close();

