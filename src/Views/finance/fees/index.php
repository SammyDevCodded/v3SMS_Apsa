<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Fee Structures</h1>
        <a href="<?php echo BASE_URL; ?>/finance/fees/create" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i> Create New Fee
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Fee Structures</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Fee Name</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fees as $fee): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fee['year_name']); ?></td>
                                <td><?php echo htmlspecialchars($fee['term_name']); ?></td>
                                <td><?php echo htmlspecialchars($fee['name']); ?></td>
                                <td><span class="badge bg-info"><?php echo htmlspecialchars($fee['fee_type']); ?></span></td>
                                <td><?php echo number_format($fee['amount'], 2); ?></td>
                                <td><?php echo htmlspecialchars($fee['description']); ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                    <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
