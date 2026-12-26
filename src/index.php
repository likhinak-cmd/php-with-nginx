<?php
$host = 'db';
$db   = 'app_db';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    echo "<h1>Success! Connected to MySQL via PHP " . phpversion() . "</h1>";
} catch (PDOException $e) {
    echo "<h1>Connection failed:</h1> " . $e->getMessage();
}
