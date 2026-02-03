<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <h2>System Settings</h2>
    <p class="text-muted">Manage global system configurations.</p>
    
    <?php \App\Helpers\Flash::display(); ?>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">General Configuration</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo BASE_URL; ?>/settings/update" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">System Currency</label>
                            <p class="small text-muted">Select the default currency for the system. This will affect all financial displays.</p>
                            <select name="system_currency" class="form-select" style="max-width: 300px;">
                                <option value="GHS" <?php echo ($settings['system_currency'] ?? 'GHS') === 'GHS' ? 'selected' : ''; ?>>Ghanaian Cedi (GHS - ₵)</option>
                                <option value="USD" <?php echo ($settings['system_currency'] ?? '') === 'USD' ? 'selected' : ''; ?>>US Dollar (USD - $)</option>
                                <option value="EUR" <?php echo ($settings['system_currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>Euro (EUR - €)</option>
                                <option value="GBP" <?php echo ($settings['system_currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>British Pound (GBP - £)</option>
                                <option value="NGN" <?php echo ($settings['system_currency'] ?? '') === 'NGN' ? 'selected' : ''; ?>>Nigerian Naira (NGN - ₦)</option>
                            </select>
                        </div>
                        
                        <hr>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h6><i class="fas fa-info-circle me-2"></i> About Settings</h6>
                    <p class="small mb-0">
                        Changes made here apply globally to the entire system. 
                        Currency changes will update the symbol displayed next to financial figures but will <strong>not</strong> convert existing values.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
