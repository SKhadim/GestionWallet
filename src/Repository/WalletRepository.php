<?php
namespace App\Repository;

use App\Config\Database;
use App\Entity\Wallet;

class WalletRepository {
    private function __construct() {
        throw new \Exception('Not implemented');
    }

    public static function insert(Wallet $wallet): int {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("INSERT INTO wallets (telephone, nom, prenom, solde, code) VALUES (:telephone, :nom, :prenom, :solde, :code)");
        $cursor->execute([
            ":telephone" => $wallet->getTelephone(),
            ":nom" => $wallet->getNom(),
            ":prenom" => $wallet->getPrenom(),
            ":solde" => $wallet->getSolde(),
            ":code" => $wallet->getCode()
        ]);
        Database::closeConnection();
        return $cursor->rowCount();
    }

    public static function selectAll(): array {
        $pdo = Database::getConnection();
        $cursor = $pdo->query("SELECT * FROM wallets");
        $wallets = $cursor->fetchAll(\PDO::FETCH_CLASS, Wallet::class);
        Database::closeConnection();
        return $wallets;
    }

    public static function selectByTelephone(string $telephone): ?Wallet {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("SELECT * FROM wallets WHERE telephone = :telephone");
        $cursor->execute([':telephone' => $telephone]);
        $wallet = $cursor->fetchObject(Wallet::class);
        Database::closeConnection();
        return $wallet ?: null;
    }

    public static function updateSolde(int $walletId, float $newSolde): int {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("UPDATE wallets SET solde = :solde WHERE id = :id");
        $cursor->execute([
            ':solde' => $newSolde,
            ':id' => $walletId
        ]);
        Database::closeConnection();
        return $cursor->rowCount();
    }

    public static function telephoneExists(string $telephone): bool {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("SELECT COUNT(*) as count FROM wallets WHERE telephone = :telephone");
        $cursor->execute([':telephone' => $telephone]);
        $result = $cursor->fetch(\PDO::FETCH_ASSOC);
        Database::closeConnection();
        return $result['count'] > 0;
    }

    public static function codeExists(string $code): bool {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("SELECT COUNT(*) as count FROM wallets WHERE code = :code");
        $cursor->execute([':code' => $code]);
        $result = $cursor->fetch(\PDO::FETCH_ASSOC);
        Database::closeConnection();
        return $result['count'] > 0;
    }
}
