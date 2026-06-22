<div class="container">
    <div class="card">
        <h2>Liste des Transactions</h2>
        
        <?php if (!empty($transactions)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Code Transaction</th>
                        <th>Téléphone</th>
                        <th>Nom Titulaire</th>
                        <th>Type</th>
                        <th>Montant (CFA)</th>
                        <th>Date & Heure</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction): ?>
                        <?php 
                            $wallet = null;
                            foreach ($wallets as $w) {
                                if ($w->getId() == $transaction->getWalletId()) {
                                    $wallet = $w;
                                    break;
                                }
                            }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transaction->getCode()); ?></td>
                            <td><?php echo $wallet ? htmlspecialchars($wallet->getTelephone()) : 'N/A'; ?></td>
                            <td><?php echo $wallet ? htmlspecialchars($wallet->getNom() . ' ' . $wallet->getPrenom()) : 'N/A'; ?></td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 3px; 
                                    <?php echo $transaction->getType() == 'Dépôt' ? 'background-color: #d4edda; color: #155724;' : 'background-color: #f8d7da; color: #721c24;'; ?>">
                                    <?php echo htmlspecialchars($transaction->getType()); ?>
                                </span>
                            </td>
                            <td><?php echo number_format($transaction->getMontant(), 2, ',', ' '); ?></td>
                            <td><?php echo htmlspecialchars($transaction->getDateHeure()); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #999; padding: 20px;">Aucune transaction disponible</p>
        <?php endif; ?>
    </div>
</div>
