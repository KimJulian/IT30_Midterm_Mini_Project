<?php
$host = 'sql112.byethost6.com';
$db   = 'b6_43692505_leave_system'; // Replace with the exact DB name from step 1
$user = 'b6_43692505';
$pass = 'YOUR_CPANEL_PASSWORD';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>