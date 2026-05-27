<?php
declare(strict_types=1);

$database = "blog";
$connections = [
    ["127.0.0.1", "root", "root", 8889],
    ["localhost", "root", "root", 8889],
    ["localhost", "root", "", 3306],
    ["127.0.0.1", "root", "", 3306],
];

$conn = false;

foreach ($connections as [$host, $user, $password, $port]) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect($host, $user, $password, "", $port);

    if ($conn) {
        break;
    }
}

if (!$conn) {
    die("Connection failed. Start MySQL in MAMP, then refresh this page.");
}

mysqli_set_charset($conn, "utf8mb4");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

if (!mysqli_select_db($conn, $database)) {
    die("Connection failed. Could not select the blog database.");
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
