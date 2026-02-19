<?php
// config/database.php — PDO singleton

class Database {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                env('DB_HOST',    'localhost'),
                env('DB_PORT',    '3306'),
                env('DB_NAME',    'grademanager'),
                env('DB_CHARSET', 'utf8mb4')
            );
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];
            try {
                self::$instance = new PDO(
                    $dsn,
                    env('DB_USER', 'root'),
                    env('DB_PASS', ''),
                    $options
                );
            } catch (PDOException $e) {
                if (APP_DEBUG) {
                    throw new RuntimeException('Database connection failed: ' . $e->getMessage());
                }
                throw new RuntimeException('Database connection failed. Please try again later.');
            }
        }
        return self::$instance;
    }

    // Prevent cloning and instantiation
    private function __construct() {}
    private function __clone()    {}
}
