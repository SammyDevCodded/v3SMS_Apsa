<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Record Payment</h1>
        <a href="<?php echo BASE_URL; ?>/finance/payments" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> History
        </a>
    </div>

    <div class="row">
        <!-- Student Search -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Find Student</h6>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="studentSearch" placeholder="Name or Admission No...">
                        <button class="btn btn-primary" type="button" id="btnSearch"><i class="fas fa-search"></i></button>
                    </div>
                    <div class="list-group" id="searchResults"></div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="col-md-8">
            <?php if ($student): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Payment for: <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?> 
                            (<?php echo htmlspecialchars($student['admission_number']); ?>)
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo BASE_URL; ?>/finance/payments/store" id="paymentForm">
                            <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Total Amount Received</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control form-control-lg fw-bold" name="amount_paid" id="totalAmount" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Payment Method</label>
                                    <select class="form-select" name="payment_method" required>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Mobile Money">Mobile Money</option>
                                    </select>
                                </div>
                            </div>

                            <h6 class="fw-bold mt-4 mb-3">Allocate to Outstanding Fees:</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Fee Item</th>
                                            <th>Billed</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th width="150">Allocate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($fees)): ?>
                                            <tr><td colspan="5" class="text-center">No outstanding fees found.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($fees as $fee): ?>
                                                <?php $balance = $fee['amount_billed'] - $fee['amount_paid']; ?>
                                                <tr>
                                                    <td>
                                                        <?php echo htmlspecialchars($fee['name']); ?> 
                                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($fee['fee_type']); ?></span>
                                                    </td>
                                                    <td><?php echo number_format($fee['amount_billed'], 2); ?></td>
                                                    <td><?php echo number_format($fee['amount_paid'], 2); ?></td>
                                                    <td class="text-danger fw-bold"><?php echo number_format($balance, 2); ?></td>
                                                    <td>
                                                        <input type="number" step="0.01" max="<?php echo $balance; ?>" 
                                                               class="form-control allocation-input" 
                                                               name="allocations[<?php echo $fee['id']; ?>]" 
                                                               data-balance="<?php echo $balance; ?>">
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">Total Allocated:</td>
                                            <td class="fw-bold text-primary" id="totalAllocated">0.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle me-2"></i> Confirm Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-arrow-left me-2"></i> Please search and select a student to proceed.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search Logic
    const searchInput = document.getElementById('studentSearch');
    const searchBtn = document.getElementById('btnSearch');
    const resultsDiv = document.getElementById('searchResults');

    function performSearch() {
        const query = searchInput.value;
        if (query.length < 2) return;

        fetch('<?php echo BASE_URL; ?>/finance/payments/search-student?q=' + query)
            .then(response => response.json())
            .then(data => {
                resultsDiv.innerHTML = '';
                if (data.length === 0) {
                    resultsDiv.innerHTML = '<div class="list-group-item">No students found.</div>';
                    return;
                }
                data.forEach(student => {
                    const a = document.createElement('a');
                    a.href = '<?php echo BASE_URL; ?>/finance/payments/create?student_id=' + student.id;
                    a.className = 'list-group-item list-group-item-action';
                    a.innerHTML = `<strong>${student.first_name} ${student.last_name}</strong> <br> <small class="text-muted">${student.admission_number}</small>`;
                    resultsDiv.appendChild(a);
                });
            });
    }

    if (searchBtn) {
        searchBtn.addEventListener('click', performSearch);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') performSearch();
        });
    }

    // Allocation Logic
    const totalAmountInput = document.getElementById('totalAmount');
    const allocationInputs = document.querySelectorAll('.allocation-input');
    const totalAllocatedDisplay = document.getElementById('totalAllocated');

    function updateTotalAllocated() {
        let total = 0;
        allocationInputs.forEach(input => {
            total += parseFloat(input.value || 0);
        });
        totalAllocatedDisplay.textContent = total.toFixed(2);
        
        // Optional: Validate against total received
        const received = parseFloat(totalAmountInput.value || 0);
        if (total > received) {
            totalAllocatedDisplay.classList.add('text-danger');
        } else {
            totalAllocatedDisplay.classList.remove('text-danger');
        }
    }

    allocationInputs.forEach(input => {
        input.addEventListener('input', updateTotalAllocated);
    });
    
    if (totalAmountInput) {
        totalAmountInput.addEventListener('input', function() {
            // Auto-distribute logic could go here
            updateTotalAllocated();
        });
    }
});
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
