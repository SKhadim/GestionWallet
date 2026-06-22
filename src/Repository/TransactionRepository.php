<?php
namespace App\Repository;

use App\Config\Database;
use App\Entity\Transaction;

class TransactionRepository {
    private function __construct() {
        throw new \Exception('Not implemented');
    }

    public static function insert(Transaction $transaction): int {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("INSERT INTO transactions (wallet_id, code, montant, date_heure, type) VALUES (:wallet_id, :code, :montant, :date_heure, :type)");
        $cursor->execute([
            ":wallet_id" => $transaction->getWalletId(),
            ":code" => $transaction->getCode(),
            ":montant" => $transaction->getMontant(),
            ":date_heure" => $transaction->getDateHeure(),
            ":type" => $transaction->getType()
        ]);
        Database::closeConnection();
        return $cursor->rowCount();
    }

    public static function selectAll(): array {
        $pdo = Database::getConnection();
        $cursor = $pdo->query("SELECT * FROM transactions ORDER BY date_heure DESC");
        $transactions = $cursor->fetchAll(\PDO::FETCH_CLASS, Transaction::class);
        Database::closeConnection();
        return $transactions;
    }

    public static function selectByWalletId(int $walletId): array {
        $pdo = Database::getConnection();
        $cursor = $pdo->prepare("SELECT * FROM transactions WHERE wallet_id = :wallet_id ORDER BY date_heure DESC");
        $cursor->execute([':wallet_id' => $walletId]);
        $transactions = $cursor->fetchAll(\PDO::FETCH_CLASS, Transaction::class);
        Database::closeConnection();
        return $transactions;
    }
}
