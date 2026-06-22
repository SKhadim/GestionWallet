<?php
namespace App\Services;

use App\Entity\Wallet;
use App\Repository\WalletRepository;
use App\Repository\TransactionRepository;

class WalletService {
    public static function createWallet(Wallet $wallet): bool {
        return WalletRepository::insert($wallet) != 0;
    }

    public static function getAllWallets(): array {
        return WalletRepository::selectAll();
    }

    public static function getWalletByTelephone(string $telephone): ?Wallet {
        return WalletRepository::selectByTelephone($telephone);
    }

    public static function makeDeposit(string $telephone, float $montant): array {
        $wallet = WalletRepository::selectByTelephone($telephone);
        
        if (!$wallet) {
            return ['success' => false, 'message' => 'Wallet introuvable'];
        }

        if ($montant <= 0) {
            return ['success' => false, 'message' => 'Le montant doit être positif'];
        }

        $newSolde = $wallet->getSolde() + $montant;
        WalletRepository::updateSolde($wallet->getId(), $newSolde);

        $transaction = new \App\Entity\Transaction();
        $transaction->setWalletId($wallet->getId());
        $transaction->setCode(uniqid('TXN_'));
        $transaction->setMontant($montant);
        $transaction->setDateHeure(date('Y-m-d H:i:s'));
        $transaction->setType('Dépôt');
        
        TransactionRepository::insert($transaction);

        return ['success' => true, 'message' => 'Dépôt effectué avec succès'];
    }

    public static function makeWithdraw(string $telephone, float $montant): array {
        $wallet = WalletRepository::selectByTelephone($telephone);
        
        if (!$wallet) {
            return ['success' => false, 'message' => 'Wallet introuvable'];
        }

        if ($montant <= 0) {
            return ['success' => false, 'message' => 'Le montant doit être positif'];
        }

        $frais = $montant * 0.01;
        if ($frais > 5000) {
            $frais = 5000;
        }

        $totalARetirer = $montant + $frais;

        if ($totalARetirer > $wallet->getSolde()) {
            return ['success' => false, 'message' => 'Solde insuffisant'];
        }

        $newSolde = $wallet->getSolde() - $totalARetirer;
        WalletRepository::updateSolde($wallet->getId(), $newSolde);

        $transaction = new \App\Entity\Transaction();
        $transaction->setWalletId($wallet->getId());
        $transaction->setCode(uniqid('TXN_'));
        $transaction->setMontant($montant);
        $transaction->setDateHeure(date('Y-m-d H:i:s'));
        $transaction->setType('Retrait');
        
        TransactionRepository::insert($transaction);

        return ['success' => true, 'message' => "Retrait effectué avec succès. Frais: {$frais} CFA"];
    }
}
