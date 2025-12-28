<?php
// check_env.php
echo "<h1>Vérification de l'environnement PHP</h1>";

// 1. Check PDO
if (class_exists('PDO')) {
    echo "<p style='color:green'>✅ PDO est activé.</p>";
    
    // 2. Check PDO Drivers
    $drivers = PDO::getAvailableDrivers();
    echo "<h3>Pilotes PDO disponibles :</h3>";
    if (in_array('mysql', $drivers)) {
        echo "<p style='color:green'>✅ Pilote MySQL (pdo_mysql) est INSTALLÉ et ACTIVÉ.</p>";
    } else {
        echo "<p style='color:red; font-weight:bold'>❌ Pilote MySQL (pdo_mysql) est MANQUANT.</p>";
        echo "<p>C'est la cause de votre erreur 'could not find driver'.</p>";
    }
    echo "<pre>" . print_r($drivers, true) . "</pre>";
    
} else {
    echo "<p style='color:red'>❌ PDO n'est pas activé du tout.</p>";
}

echo "<h3>Chemin du php.ini chargé :</h3>";
echo php_ini_loaded_file();
?>
