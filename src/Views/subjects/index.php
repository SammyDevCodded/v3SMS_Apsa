<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h1>Subjects</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            <i class="fas fa-plus me-1"></i> Add Subject
        </button>
    </div>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active">Subjects</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-book me-1"></i>
                    Manage Subjects
                </div>
                <form action="" method="GET" class="d-flex gap-2">
                    <select name="class_id" class="form-select form-select-sm" style="width: 200px;">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>" <?= (isset($_GET['class_id']) && $_GET['class_id'] == $class['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Search subjects..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    <?php if (!empty($_GET['q']) || !empty($_GET['class_id'])): ?>
                        <a href="<?= BASE_URL ?>/subjects" class="btn btn-sm btn-secondary">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="subjectsTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Category</th>
                            <th>Department</th>
                            <th>Assigned Classes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['name']); ?></td>
                                <td><?php echo htmlspecialchars($subject['code']); ?></td>
                                <td><?php echo htmlspecialchars($subject['category'] ?? 'Core'); ?></td>
                                <td><?php echo htmlspecialchars($subject['department'] ?? '-'); ?></td>
                                <td>
                                    <?php if (!empty($subject['assigned_classes'])): ?>
                                        <small><?= htmlspecialchars($subject['assigned_classes']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted small"><em>None</em></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo ($subject['status'] ?? 'Active') === 'Active' ? 'success' : 'secondary'; ?>">
                                        <?php echo $subject['status'] ?? 'Active'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info" onclick="openViewModal(<?php echo $subject['id']; ?>)" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" onclick="openEditModal(<?php echo $subject['id']; ?>)" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" onclick="openDeleteModal(<?php echo $subject['id']; ?>)" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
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

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo BASE_URL; ?>/subjects/create" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Mathematics" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code" class="form-control" placeholder="e.g. MATH101">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="Core">Core</option>
                            <option value="Elective">Elective</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" placeholder="e.g. Science">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign to Class (Optional)</label>
                        <select name="class_id" class="form-select">
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>">
                                    <?= htmlspecialchars($class['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Assigns this subject to the selected class for the current term.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editSubjectForm" action="" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_subject_id">
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code" id="edit_code" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" id="edit_category" class="form-select">
                            <option value="Core">Core</option>
                            <option value="Elective">Elective</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" id="edit_department" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Subject Modal -->
<div class="modal fade" id="viewSubjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Subject Profile: <span id="viewSubjectName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="subjectProfileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="classes-tab" data-bs-toggle="tab" data-bs-target="#classes" type="button" role="tab">Classes & Teachers</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab">Academic History</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="subjectProfileTabContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <table class="table table-bordered">
                            <tr>
                                <th>Code</th>
                                <td id="view_code"></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td id="view_category"></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td id="view_department"></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td id="view_status"></td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Classes & Teachers Tab -->
                    <div class="tab-pane fade" id="classes" role="tabpanel">
                        <h6>Assigned Classes & Teachers</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Level</th>
                                        <th>Assigned Teacher</th>
                                    </tr>
                                </thead>
                                <tbody id="viewSubjectClasses">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Academic History Tab -->
                    <div class="tab-pane fade" id="academic" role="tabpanel">
                        <h6>Class Performance (Average Scores)</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Average Score</th>
                                    </tr>
                                </thead>
                                <tbody id="viewSubjectAcademic">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Subject Modal -->
<div class="modal fade" id="deleteSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this subject? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
// Move modals to body to avoid z-index issues
document.addEventListener('DOMContentLoaded', function() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => document.body.appendChild(modal));
});

function openEditModal(id) {
    fetch('<?php echo BASE_URL; ?>/subjects/edit/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }
            document.getElementById('edit_subject_id').value = data.id;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_code').value = data.code;
            document.getElementById('edit_category').value = data.category;
            document.getElementById('edit_department').value = data.department;
            document.getElementById('edit_status').value = data.status;
            
            document.getElementById('editSubjectForm').action = '<?php echo BASE_URL; ?>/subjects/update/' + data.id;
            
            new bootstrap.Modal(document.getElementById('editSubjectModal')).show();
        })
        .catch(error => console.error('Error:', error));
}

function openViewModal(id) {
    // Reset tabs
    const firstTabEl = document.querySelector('#subjectProfileTabs button[data-bs-target="#overview"]');
    if (firstTabEl) {
        const firstTab = new bootstrap.Tab(firstTabEl);
        firstTab.show();
    }

    // Clear previous data
    document.getElementById('viewSubjectName').textContent = 'Loading...';
    document.getElementById('view_code').textContent = '...';
    document.getElementById('view_category').textContent = '...';
    document.getElementById('view_department').textContent = '...';
    document.getElementById('view_status').textContent = '...';
    document.getElementById('viewSubjectClasses').innerHTML = '<tr><td colspan="3" class="text-center">Loading...</td></tr>';
    document.getElementById('viewSubjectAcademic').innerHTML = '<tr><td colspan="2" class="text-center">Loading...</td></tr>';

    fetch('<?php echo BASE_URL; ?>/subjects/profile/' + id)
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error('Server Error: ' + response.status + ' ' + text);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }
            
            const subject = data.subject;
            const classes = data.classes;
            const academic = data.academic;

            // Overview
            document.getElementById('viewSubjectName').textContent = subject.name;
            document.getElementById('view_code').textContent = subject.code;
            document.getElementById('view_category').textContent = subject.category;
            document.getElementById('view_department').textContent = subject.department || '-';
            document.getElementById('view_status').innerHTML = `<span class="badge bg-${subject.status === 'Active' ? 'success' : 'secondary'}">${subject.status}</span>`;
            
            // Classes & Teachers
            const classesBody = document.getElementById('viewSubjectClasses');
            classesBody.innerHTML = '';
            if (classes && classes.length > 0) {
                classes.forEach(cls => {
                    const teacherName = cls.teacher_name ? cls.teacher_name : '<span class="text-muted">Not Assigned</span>';
                    const row = `
                        <tr>
                            <td>${cls.name}</td>
                            <td>${cls.level}</td>
                            <td>${teacherName}</td>
                        </tr>
                    `;
                    classesBody.innerHTML += row;
                });
            } else {
                classesBody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">No classes assigned.</td></tr>';
            }

            // Academic History
            const academicBody = document.getElementById('viewSubjectAcademic');
            academicBody.innerHTML = '';
            if (academic && academic.length > 0) {
                academic.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.class_name}</td>
                            <td>${parseFloat(item.average_score).toFixed(2)}</td>
                        </tr>
                    `;
                    academicBody.innerHTML += row;
                });
            } else {
                academicBody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">No academic data available.</td></tr>';
            }
            
            new bootstrap.Modal(document.getElementById('viewSubjectModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load subject profile: ' + error.message);
        });
}

function openDeleteModal(id) {
    document.getElementById('confirmDeleteBtn').href = '<?php echo BASE_URL; ?>/subjects/delete/' + id;
    new bootstrap.Modal(document.getElementById('deleteSubjectModal')).show();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
