<?php
$host = 'localhost';
$dbname = 'tp_php';
$user = 'root';
$pass = ''; // Laissez vide sous XAMPP/WAMP (mettez 'root' sur Mac MAMP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}