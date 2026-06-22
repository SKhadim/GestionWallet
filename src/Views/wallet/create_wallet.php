<div class="container">
    <div class="card">
        <h2>Créer une Wallet</h2>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success show">
                <?php foreach ($success as $msg): ?>
                    <p><?php echo htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?action=createWallet">
            <div class="form-group <?php echo isset($errors['telephone']) ? 'form-error' : ''; ?>">
                <label for="telephone">Téléphone *</label>
                <input type="tel" id="telephone" name="telephone" value="<?php echo isset($old['telephone']) ? htmlspecialchars($old['telephone']) : ''; ?>" required>
                <?php if (isset($errors['telephone'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['telephone']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors['nom']) ? 'form-error' : ''; ?>">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?php echo isset($old['nom']) ? htmlspecialchars($old['nom']) : ''; ?>" required>
                <?php if (isset($errors['nom'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['nom']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors['prenom']) ? 'form-error' : ''; ?>">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?php echo isset($old['prenom']) ? htmlspecialchars($old['prenom']) : ''; ?>" required>
                <?php if (isset($errors['prenom'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['prenom']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors['solde']) ? 'form-error' : ''; ?>">
                <label for="solde">Solde Initial (CFA) *</label>
                <input type="number" id="solde" name="solde" step="0.01" value="<?php echo isset($old['solde']) ? htmlspecialchars($old['solde']) : '0'; ?>" required>
                <?php if (isset($errors['solde'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['solde']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors['code']) ? 'form-error' : ''; ?>">
                <label for="code">Code *</label>
                <input type="text" id="code" name="code" value="<?php echo isset($old['code']) ? htmlspecialchars($old['code']) : ''; ?>" required>
                <?php if (isset($errors['code'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['code']); ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit">Créer Wallet</button>
        </form>
    </div>
</div>
