<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Staff Directory</h2>
        <?php if ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin'): ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="fas fa-plus"></i> Add Staff
            </button>
        <?php endif; ?>
    </div>

    <?php \App\Helpers\Flash::display(); ?>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="staffTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="grid-tab" data-bs-toggle="tab" data-bs-target="#grid-view" type="button" role="tab" aria-controls="grid-view" aria-selected="true">
                <i class="fas fa-th-large me-1"></i> Grid View
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-view" type="button" role="tab" aria-controls="list-view" aria-selected="false">
                <i class="fas fa-list me-1"></i> List View
            </button>
        </li>
    </ul>

    <div class="tab-content" id="staffTabsContent">
        <!-- Grid View Tab -->
        <div class="tab-pane fade show active" id="grid-view" role="tabpanel" aria-labelledby="grid-tab">
            <!-- Filters -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <select class="form-select" id="filterType" onchange="filterStaff()">
                                <option value="all">All Types</option>
                                <option value="teaching">Teaching</option>
                                <option value="non-teaching">Non-Teaching</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="searchName" placeholder="Search by name..." onkeyup="filterStaff()">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="staffList">
                <?php foreach ($staffMembers as $staff): ?>
                    <div class="col-md-4 mb-4 staff-card" data-type="<?php echo htmlspecialchars($staff['staff_type'] ?? 'other'); ?>" data-name="<?php echo htmlspecialchars(strtolower($staff['first_name'] . ' ' . $staff['last_name'])); ?>">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <img src="<?php echo $staff['profile_pic'] ? BASE_URL . '/uploads/' . $staff['profile_pic'] : 'https://source.unsplash.com/QAB-WJcbgJk/100x100'; ?>" 
                                         class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></h5>
                                <p class="card-text text-muted mb-1"><?php echo htmlspecialchars($staff['position'] ?? $staff['role_name'] ?? ''); ?></p>
                                <span class="badge bg-<?php echo ($staff['staff_type'] === 'teaching') ? 'primary' : 'info'; ?> mb-2">
                                    <?php echo ucfirst($staff['staff_type'] ?? 'Staff'); ?>
                                </span>
                                <div class="d-grid gap-2">
                                    <a href="<?php echo BASE_URL; ?>/staff/profile/<?php echo $staff['id']; ?>" class="btn btn-outline-primary btn-sm">View Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- List View Tab -->
        <div class="tab-pane fade" id="list-view" role="tabpanel" aria-labelledby="list-tab">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-striped table-hover text-nowrap" id="staffTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Role/Position</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staffMembers as $staff): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $staff['profile_pic'] ? BASE_URL . '/uploads/' . $staff['profile_pic'] : 'https://source.unsplash.com/QAB-WJcbgJk/100x100'; ?>" 
                                                     class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($staff['position'] ?? $staff['role_name'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($staff['email'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($staff['phone'] ?? ''); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo ($staff['staff_type'] === 'teaching') ? 'primary' : 'info'; ?>">
                                                <?php echo ucfirst($staff['staff_type'] ?? 'Staff'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo BASE_URL; ?>/staff/profile/<?php echo $staff['id']; ?>" class="btn btn-outline-info" title="View Profile">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin'): ?>
                                                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?php echo $staff['id']; ?>)" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Staff Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this staff member? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/modals.php'; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
    // Move modals to body to avoid z-index issues
    document.addEventListener('DOMContentLoaded', function() {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => document.body.appendChild(modal));
    });

    function filterStaff() {
        const type = document.getElementById('filterType').value;
        const search = document.getElementById('searchName').value.toLowerCase();
        const cards = document.querySelectorAll('.staff-card');

        cards.forEach(card => {
            const cardType = card.dataset.type;
            const cardName = card.dataset.name;
            
            let typeMatch = (type === 'all') || (cardType === type);
            let nameMatch = cardName.includes(search);

            if (typeMatch && nameMatch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function confirmDelete(id) {
        document.getElementById('confirmDeleteBtn').href = '<?php echo BASE_URL; ?>/staff/delete/' + id;
        new bootstrap.Modal(document.getElementById('deleteStaffModal')).show();
    }
</script>
