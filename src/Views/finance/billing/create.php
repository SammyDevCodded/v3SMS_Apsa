<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Bill Students</h1>
        <a href="<?php echo BASE_URL; ?>/finance/billing" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/finance/billing/store" id="billingForm">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">1. Select Fee Structure</label>
                            <select class="form-select" name="fee_structure_id" required>
                                <option value="">Select Fee...</option>
                                <?php foreach ($feeStructures as $fee): ?>
                                    <option value="<?php echo $fee['id']; ?>">
                                        <?php echo htmlspecialchars($fee['name']); ?> 
                                        (<?php echo htmlspecialchars($fee['fee_type']); ?>) - 
                                        $<?php echo number_format($fee['amount'], 2); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">2. Select Billing Scope</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="scope" id="scopeClass" value="class" checked>
                                <label class="btn btn-outline-primary" for="scopeClass">Specific Class</label>

                                <input type="radio" class="btn-check" name="scope" id="scopeAll" value="all">
                                <label class="btn btn-outline-primary" for="scopeAll">Whole School</label>
                                
                                <!-- Individual billing to be added later -->
                            </div>
                        </div>

                        <div class="mb-4" id="classSelection">
                            <label for="class_id" class="form-label">Select Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">Select Class...</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This will generate a billing record for all active students in the selected scope.
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Process Billing</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scopeClass = document.getElementById('scopeClass');
    const scopeAll = document.getElementById('scopeAll');
    const classSelection = document.getElementById('classSelection');
    const classInput = document.getElementById('class_id');

    function toggleClassSelection() {
        if (scopeClass.checked) {
            classSelection.style.display = 'block';
            classInput.required = true;
        } else {
            classSelection.style.display = 'none';
            classInput.required = false;
        }
    }

    scopeClass.addEventListener('change', toggleClassSelection);
    scopeAll.addEventListener('change', toggleClassSelection);
    
    toggleClassSelection(); // Initial state
});
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
