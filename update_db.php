<?php
// update_db.php
require_once 'config/database.php';

try {
    // Create admins table
    $sql = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Table 'admins' created successfully.<br>";

    // Check if admin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        // Insert default admin (password: password)
        $hash = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hash]);
        echo "Default admin user created (User: admin / Pass: password).<br>";
    } else {
        echo "Admin user already exists.<br>";
    }

    echo "<h1>Mise à jour de la base de données terminée ! ✅</h1>";
    echo "<a href='index.php'>Aller vers le Dashboard</a>";

} catch (PDOException $e) {
    die("Erreur lors de la mise à jour : " . $e->getMessage());
}
?>
