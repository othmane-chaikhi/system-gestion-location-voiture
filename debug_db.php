<?php
// debug_db.php
$host = 'localhost';
$username = 'root';
$password = 'root'; // Utilisez le même mot de passe que dans votre config

try {
    // Connexion sans spécifier de base de données
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Connexion MySQL Réussie ! ✅</h1>";
    echo "<h2>Bases de données disponibles :</h2>";
    echo "<ul>";
    
    $stmt = $pdo->query("SHOW DATABASES");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>" . htmlspecialchars($row['Database']) . "</li>";
    }
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h1>Erreur de Connexion ❌</h1>";
    echo "Message : " . $e->getMessage();
}
?>
