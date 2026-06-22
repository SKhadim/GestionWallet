<?php
namespace App\Controller;

use App\Entity\Wallet;
use App\Entity\Transaction;
use App\Services\WalletService;
use App\Repository\WalletRepository;
use App\Repository\TransactionRepository;

class WalletController {
    private array $errors = [];
    private array $success = [];

    public function createWalletForm(): void {
        $this->render("wallet/create_wallet");
    }

    public function createWallet(): void {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $telephone = trim($_POST['telephone'] ?? '');
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $solde = trim($_POST['solde'] ?? '');
            $code = trim($_POST['code'] ?? '');

            if (empty($telephone)) {
                $this->errors['telephone'] = 'Le téléphone est obligatoire';
            } elseif (WalletRepository::telephoneExists($telephone)) {
                $this->errors['telephone'] = 'Ce téléphone existe déjà';
            }

            if (empty($nom)) {
                $this->errors['nom'] = 'Le nom est obligatoire';
            }

            if (empty($prenom)) {
                $this->errors['prenom'] = 'Le prénom est obligatoire';
            }

            if (empty($solde) || !is_numeric($solde) || $solde < 0) {
                $this->errors['solde'] = 'Le solde doit être positif ou nul';
            }

            if (empty($code)) {
                $this->errors['code'] = 'Le code est obligatoire';
            } elseif (WalletRepository::codeExists($code)) {
                $this->errors['code'] = 'Ce code existe déjà';
            }

            if (count($this->errors) > 0) {
                $this->render("wallet/create_wallet", [
                    'errors' => $this->errors,
                    'old' => compact('telephone', 'nom', 'prenom', 'solde', 'code')
                ]);
                return;
            }

            $wallet = new Wallet();
            $wallet->setTelephone($telephone);
            $wallet->setNom($nom);
            $wallet->setPrenom($prenom);
            $wallet->setSolde((float)$solde);
            $wallet->setCode($code);

            if (WalletService::createWallet($wallet)) {
                $this->success[] = 'Wallet créée avec succès';
                $this->render("wallet/create_wallet", ['success' => $this->success]);
            }
        } else {
            $this->render("wallet/create_wallet");
        }
    }

    public function depositForm(): void {
        $this->render("wallet/deposit");
    }

    public function deposit(): void {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $telephone = trim($_POST['telephone'] ?? '');
            $montant = trim($_POST['montant'] ?? '');

            if (empty($telephone)) {
                $this->errors['telephone'] = 'Le téléphone est obligatoire';
            }

            if (empty($montant) || !is_numeric($montant) || $montant <= 0) {
                $this->errors['montant'] = 'Le montant doit être positif';
            }

            if (count($this->errors) > 0) {
                $this->render("wallet/deposit", [
                    'errors' => $this->errors,
                    'old' => compact('telephone', 'montant')
                ]);
                return;
            }

            $result = WalletService::makeDeposit($telephone, (float)$montant);
            
            if ($result['success']) {
                $this->success[] = $result['message'];
                $this->render("wallet/deposit", ['success' => $this->success]);
            } else {
                $this->errors['general'] = $result['message'];
                $this->render("wallet/deposit", [
                    'errors' => $this->errors,
                    'old' => compact('telephone', 'montant')
                ]);
            }
        } else {
            $this->render("wallet/deposit");
        }
    }

    public function withdrawForm(): void {
        $this->render("wallet/withdraw");
    }

    public function withdraw(): void {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $telephone = trim($_POST['telephone'] ?? '');
            $montant = trim($_POST['montant'] ?? '');

            if (empty($telephone)) {
                $this->errors['telephone'] = 'Le téléphone est obligatoire';
            }

            if (empty($montant) || !is_numeric($montant) || $montant <= 0) {
                $this->errors['montant'] = 'Le montant doit être positif';
            }

            if (count($this->errors) > 0) {
                $this->render("wallet/withdraw", [
                    'errors' => $this->errors,
                    'old' => compact('telephone', 'montant')
                ]);
                return;
            }

            $result = WalletService::makeWithdraw($telephone, (float)$montant);
            
            if ($result['success']) {
                $this->success[] = $result['message'];
                $this->render("wallet/withdraw", ['success' => $this->success]);
            } else {
                $this->errors['general'] = $result['message'];
                $this->render("wallet/withdraw", [
                    'errors' => $this->errors,
                    'old' => compact('telephone', 'montant')
                ]);
            }
        } else {
            $this->render("wallet/withdraw");
        }
    }

    public function listTransactions(): void {
        $transactions = TransactionRepository::selectAll();
        $wallets = WalletRepository::selectAll();
        $this->render("wallet/list_transactions", [
            'transactions' => $transactions,
            'wallets' => $wallets
        ]);
    }

    private function render(string $view, array $data = []): void {
        extract($data);
        require_once dirname(__DIR__) . "/Views/layout/header.partial.php";
        require_once dirname(__DIR__) . "/Views/$view.php";
        require_once dirname(__DIR__) . "/Views/layout/footer.partial.php";
    }
}
