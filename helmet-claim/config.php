<?php
$host = "localhost";
$db   = "helmet_claim"; // same name as your database
$user = "root";         // XAMPP default user
$pass = "";             // XAMPP default password (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
