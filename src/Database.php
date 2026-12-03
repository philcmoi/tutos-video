<?php
// src/Database.php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(array $config): PDO
    {
        if (self::$instance === null) {
            $host    = $config['host']    ?? 'localhost';
            $port    = (int)($config['port'] ?? 3306);
            $name    = $config['name']    ?? '';
            $charset = $config['charset'] ?? 'utf8mb4';
            $user    = $config['user']    ?? 'root';
            $pass    = $config['pass']    ?? '';

            if ($name === '') {
                http_response_code(500);
                exit('Configuration BDD invalide : nom de base manquant (config/config.php).');
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $host,
                $port,
                $name,
                $charset
            );

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log('DB Error: ' . $e->getMessage());

                $debug = getenv('APP_DEBUG') !== false
                    && !in_array(strtolower((string)getenv('APP_DEBUG')), ['0', 'false', 'off', ''], true);

                http_response_code(500);
                if ($debug) {
                    exit(
                        "Erreur de connexion à la base de données.\n\n" .
                        "DSN    : mysql:host={$host};port={$port};dbname={$name};charset={$charset}\n" .
                        "User   : {$user}\n" .
                        "Détail : " . $e->getMessage()
                    );
                }
                exit('Erreur de connexion à la base de données.');
            }
        }
        return self::$instance;
    }
}