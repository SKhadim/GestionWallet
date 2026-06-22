<?php
namespace App\Config;

class Database {
    private static \PDO|null $pdo = null;

    private function __construct() {}

    public static function getConnection(): \PDO {
        if (self::$pdo === null) {
            try {
                self::$pdo = new \PDO(
                    "pgsql:host=localhost;port=5432;dbname=gestion_wallet",
                    "postgres",
                    "27400005",
                   
                );
            } catch (\PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    public static function closeConnection(): void {
        self::$pdo = null;
    }
}
