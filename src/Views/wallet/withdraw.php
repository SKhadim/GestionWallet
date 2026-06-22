<div class="container">
    <div class="card">
        <h2>Faire un Retrait</h2>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success show">
                <?php foreach ($success as $msg): ?>
                    <p><?php echo htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger show">
                <?php foreach ($errors as $field => $msg): ?>
                    <p><?php echo htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?action=withdraw">
            <div class="form-group <?php echo isset($errors['telephone']) ? 'form-error' : ''; ?>">
                <label for="telephone">Téléphone de la Wallet *</label>
                <input type="tel" id="telephone" name="telephone" value="<?php echo isset($old['telephone']) ? htmlspecialchars($old['telephone']) : ''; ?>" required>
                <?php if (isset($errors['telephone'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['telephone']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors['montant']) ? 'form-error' : ''; ?>">
                <label for="montant">Montant (CFA) *</label>
                <input type="number" id="montant" name="montant" step="0.01" value="<?php echo isset($old['montant']) ? htmlspecialchars($old['montant']) : ''; ?>" required>
                <?php if (isset($errors['montant'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($errors['montant']); ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit">Effectuer le Retrait</button>
        </form>
    </div>
</div>
