<?php
// config/config.php — Configuration de l'application
declare(strict_types=1);

return [
    'db' => [
        'host'    => getenv('DB_HOST') ?: 'localhost',
        'port'    => (int)(getenv('DB_PORT') ?: 3306),
        'name'    => getenv('DB_NAME') ?: 'tutos_video',
        'user'    => getenv('DB_USER') ?: 'tutosvideo',
        'pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'l@99339R',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'  => 'Tutos Vidéo',
        'debug' => (bool)(getenv('APP_DEBUG') ?: true),
    ],
];