<?php
// config/database.php

$host = 'localhost';
$db_name = 'location_voiture';
$username = 'root';
$password = ''; // Mot de passe vide par défaut sous XAMPP

try {
    // Connexion standard (Port 3306 par défaut)
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
