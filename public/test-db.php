<?php
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../src/Database.php';
$config = require __DIR__ . '/../config/config.php';
echo '<pre>';
try {
    $db = App\Database::getInstance($config['db']);
    echo "✅ Connexion OK\n";
    print_r($db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN));
} catch (Throwable $e) {
    echo "❌ " . $e->getMessage();
}
echo '</pre>';