<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controller\WalletController;

$controller = new WalletController();
$action = isset($_GET['action']) ? $_GET['action'] : 'createWalletForm';

switch ($action) {
    case 'createWalletForm':
        $controller->createWalletForm();
        break;
    case 'createWallet':
        $controller->createWallet();
        break;
    case 'depositForm':
        $controller->depositForm();
        break;
    case 'deposit':
        $controller->deposit();
        break;
    case 'withdrawForm':
        $controller->withdrawForm();
        break;
    case 'withdraw':
        $controller->withdraw();
        break;
    case 'listTransactions':
        $controller->listTransactions();
        break;
    case 'createWalletForm':
    default:
        $controller->createWalletForm();
        break;
}
