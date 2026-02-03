<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Classes</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active">Classes</li>
    </ol>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-school me-1"></i>
                    Manage Classes
                </div>
                <div class="card-body">
                    <div class="mb-3 text-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClassModal">
                            <i class="fas fa-plus"></i> Add New Class
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Level</th>
                                    <th>Teacher</th>
                                    <th>Grading</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($classes as $class): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($class['name']); ?></td>
                                        <td><span class="badge bg-primary rounded-pill">Level <?php echo $class['level']; ?></span></td>
                                        <td>
                                            <?php if (!empty($class['teacher_first_name'])): ?>
                                                <?php echo htmlspecialchars($class['teacher_first_name'] . ' ' . $class['teacher_last_name']); ?>
                                            <?php else: ?>
                                                <span class="text-muted small">Not Assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($class['grading_scheme_name'])): ?>
                                                <span class="badge bg-info text-dark"><?php echo htmlspecialchars($class['grading_scheme_name']); ?></span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $count = $class['student_count'] ?? 0;
                                                $capacity = $class['capacity'] ?? 50;
                                                $percentage = ($count / $capacity) * 100;
                                                $color = $percentage >= 100 ? 'danger' : ($percentage >= 80 ? 'warning' : 'success');
                                            ?>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2"><?php echo "$count / $capacity"; ?></span>
                                                <div class="progress flex-grow-1" style="height: 5px;">
                                                    <div class="progress-bar bg-<?php echo $color; ?>" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo ($class['status'] ?? 'Active') === 'Active' ? 'success' : 'secondary'; ?>">
                                                <?php echo $class['status'] ?? 'Active'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-info view-class-btn" data-id="<?php echo $class['id']; ?>" title="View Profile">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="<?php echo BASE_URL; ?>/classes/edit/<?php echo $class['id']; ?>" class="btn btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?php echo BASE_URL; ?>/reports/class/<?php echo $class['id']; ?>" class="btn btn-outline-success" title="Print Report">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                <a href="<?php echo BASE_URL; ?>/classes/delete/<?php echo $class['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this class? This action cannot be undone.');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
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

<!-- Add Class Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Class</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/classes/create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Class Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. JSS 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <input type="number" name="level" class="form-control" placeholder="Level" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="form-control" value="50" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Grading Scheme</label>
                        <select name="grading_scheme_id" class="form-select">
                            <option value="">Select Scheme (Optional)</option>
                            <?php foreach ($gradingSchemes as $scheme): ?>
                                <option value="<?php echo $scheme['id']; ?>"><?php echo htmlspecialchars($scheme['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class Teacher</label>
                        <select name="class_teacher_id" class="form-select">
                            <option value="">Select Teacher (Optional)</option>
                            <?php if(isset($teachers)): ?>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Class Modal -->
<div class="modal fade" id="viewClassModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Class Profile: <span id="viewClassName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="classProfileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab">Academic History</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="financial-tab" data-bs-toggle="tab" data-bs-target="#financial" type="button" role="tab">Financial History</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="classProfileTabContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Level:</strong> <span id="viewClassLevel"></span></p>
                                <p><strong>Teacher:</strong> <span id="viewClassTeacher"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span id="viewClassStatus"></span></p>
                                <p><strong>Capacity:</strong> <span id="viewClassCount"></span></p>
                                <div class="progress">
                                    <div id="viewClassProgress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <h6>Enrolled Students</h6>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Admission No.</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody id="viewClassStudents">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Academic History Tab -->
                    <div class="tab-pane fade" id="academic" role="tabpanel">
                        <h6>Subject Performance (Average Scores)</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Average Score</th>
                                    </tr>
                                </thead>
                                <tbody id="viewClassAcademic">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Financial History Tab -->
                    <div class="tab-pane fade" id="financial" role="tabpanel">
                        <h6>Financial Overview (Current Year)</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light mb-3">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-primary">Total Billed</h5>
                                        <p class="card-text display-6" id="viewClassBilled">0.00</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light mb-3">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-success">Total Paid</h5>
                                        <p class="card-text display-6" id="viewClassPaid">0.00</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> This data represents the total fees billed and collected for all students currently assigned to this class for the active academic year.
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Move modals to body to prevent z-index issues
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        document.body.appendChild(modal);
    });

    const viewButtons = document.querySelectorAll('.view-class-btn');
    const viewModal = new bootstrap.Modal(document.getElementById('viewClassModal'));
    
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const classId = this.getAttribute('data-id');
            
            // Clear previous data
            document.getElementById('viewClassStudents').innerHTML = '<tr><td colspan="3" class="text-center">Loading...</td></tr>';
            document.getElementById('viewClassAcademic').innerHTML = '<tr><td colspan="2" class="text-center">Loading...</td></tr>';
            document.getElementById('viewClassBilled').textContent = '...';
            document.getElementById('viewClassPaid').textContent = '...';
            
            // Reset to first tab
            const firstTabEl = document.querySelector('#classProfileTabs button[data-bs-target="#overview"]');
            const firstTab = new bootstrap.Tab(firstTabEl);
            firstTab.show();
            
            // Fetch class data
            fetch('<?php echo BASE_URL; ?>/classes/profile/' + classId)
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error('Server Error: ' + response.status + ' ' + text);
                        });
                    }
                    return response.text().then(text => {
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            throw new Error('Invalid JSON: ' + text);
                        }
                    });
                })
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    
                    const cls = data.class;
                    const students = data.students;
                    const academic = data.academic;
                    const financial = data.financial;
                    
                    // Update Details
                    document.getElementById('viewClassName').textContent = cls.name;
                    document.getElementById('viewClassLevel').textContent = cls.level;
                    document.getElementById('viewClassTeacher').textContent = cls.teacher_name;
                    document.getElementById('viewClassStatus').innerHTML = `<span class="badge bg-${cls.status === 'Active' ? 'success' : 'secondary'}">${cls.status}</span>`;
                    
                    // Update Capacity
                    const count = cls.student_count;
                    const capacity = cls.capacity || 50;
                    const percentage = Math.min((count / capacity) * 100, 100);
                    const color = percentage >= 100 ? 'danger' : (percentage >= 80 ? 'warning' : 'success');
                    
                    document.getElementById('viewClassCount').textContent = `${count} / ${capacity}`;
                    const progressBar = document.getElementById('viewClassProgress');
                    progressBar.style.width = `${percentage}%`;
                    progressBar.className = `progress-bar bg-${color}`;
                    
                    // Update Student List
                    const tbody = document.getElementById('viewClassStudents');
                    tbody.innerHTML = '';
                    
                    if (students.length > 0) {
                        students.forEach(student => {
                            const row = `
                                <tr>
                                    <td><a href="<?php echo BASE_URL; ?>/students/profile/${student.id}" class="text-decoration-none fw-bold">${student.first_name} ${student.last_name}</a></td>
                                    <td>${student.admission_number || '-'}</td>
                                    <td>${student.email || '-'}</td>
                                </tr>
                            `;
                            tbody.innerHTML += row;
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">No students assigned to this class.</td></tr>';
                    }
                    
                    // Update Academic History
                    const academicBody = document.getElementById('viewClassAcademic');
                    academicBody.innerHTML = '';
                    if (academic && academic.length > 0) {
                        academic.forEach(item => {
                            const row = `
                                <tr>
                                    <td>${item.subject_name}</td>
                                    <td>${parseFloat(item.average_score).toFixed(2)}</td>
                                </tr>
                            `;
                            academicBody.innerHTML += row;
                        });
                    } else {
                        academicBody.innerHTML = '<tr><td colspan="2" class="text-center text-muted">No academic data available for this year.</td></tr>';
                    }
                    
                    // Update Financial History
                    const billed = financial ? (parseFloat(financial.total_billed) || 0) : 0;
                    const paid = financial ? (parseFloat(financial.total_paid) || 0) : 0;
                    
                    document.getElementById('viewClassBilled').textContent = billed.toFixed(2);
                    document.getElementById('viewClassPaid').textContent = paid.toFixed(2);
                    
                    viewModal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load class profile: ' + error.message);
                });
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
