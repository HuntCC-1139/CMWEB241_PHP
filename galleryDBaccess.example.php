<?php
/**
 * Example PDO database connection template (no real credentials).
 * Copy to galleryDBaccess.php locally and provide environment variables.
 */
$dbHost = getenv("DB_HOST") ?: "127.0.0.1";
$dbName = getenv("DB_NAME") ?: "photo_gallery_demo";
$dbUser = getenv("DB_USER") ?: "demo_user";
$dbPass = getenv("DB_PASS") ?: "";

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
$myPDO = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
