<?php

$host = "localhost";
$dbname = "crud_sample";
$username = "admin";
$password = "admin2023";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected";

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}