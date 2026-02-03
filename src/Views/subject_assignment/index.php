<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-lg-flex">
                        <div>
                            <h5 class="mb-0">Subject Assignment</h5>
                            <p class="text-sm mb-0">
                                Assign subjects to teachers and classes.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="assignmentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="teacher-tab" data-bs-toggle="tab" data-bs-target="#teacher-assignment" type="button" role="tab" aria-controls="teacher-assignment" aria-selected="true">Subject-Teacher Assignment</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="class-tab" data-bs-toggle="tab" data-bs-target="#class-assignment" type="button" role="tab" aria-controls="class-assignment" aria-selected="false">Subject-Class Assignment</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content p-3" id="assignmentTabsContent">
                        <!-- Tab 1: Subject-Teacher Assignment (Table View) -->
                        <div class="tab-pane fade show active" id="teacher-assignment" role="tabpanel" aria-labelledby="teacher-tab">
                            
                            <!-- Filters -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control" id="searchClass" placeholder="Search Class..." onkeyup="filterAssignments()">
                                    <input type="text" class="form-control" id="searchSubject" placeholder="Search Subject..." onkeyup="filterAssignments()">
                                </div>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkAssignModal">
                                    <i class="fas fa-plus me-1"></i> Assign Teacher
                                </button>
                            </div>

                            <!-- Assignments Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Class</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subject</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Assigned Teachers</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="assignmentTable">
                                        <?php foreach ($assignments as $assignment): ?>
                                            <tr class="assignment-row">
                                                <td class="class-name text-sm font-weight-bold"><?php echo htmlspecialchars($assignment['class_name']); ?></td>
                                                <td class="subject-name text-sm"><?php echo htmlspecialchars($assignment['subject_name']); ?></td>
                                                <td class="text-sm"><?php echo htmlspecialchars($assignment['category']); ?></td>
                                                <td class="text-sm">
                                                    <?php if ($assignment['teachers']): ?>
                                                        <?php echo htmlspecialchars($assignment['teachers']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted"><em>Unassigned</em></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" onclick="manageTeachers(<?php echo $assignment['id']; ?>, '<?php echo htmlspecialchars($assignment['class_name'] . ' - ' . $assignment['subject_name']); ?>')">
                                                        <i class="fas fa-users-cog"></i> Manage
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Tab 2: Subject-Class Assignment -->
                        <div class="tab-pane fade" id="class-assignment" role="tabpanel" aria-labelledby="class-tab">
                            <form action="<?= BASE_URL ?>/subject-assignment/save-class-subjects" method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="class_select" class="form-label">Select Class</label>
                                        <select class="form-select" id="class_select" name="class_id" required>
                                            <option value="">-- Select Class --</option>
                                            <?php foreach ($classes as $class): ?>
                                                <option value="<?= $class['id'] ?>">
                                                    <?= htmlspecialchars($class['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div id="class_subjects_container" class="d-none">
                                    <h6 class="mb-3">Select Subjects for this Class</h6>
                                    <div class="row" id="class_subjects_list">
                                        <!-- Checkboxes will be loaded here -->
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">Save Class Subjects</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Assign Teacher Modal -->
<div class="modal fade" id="bulkAssignModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/subject-assignment/bulk-assign" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Teacher to Subjects</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Teacher</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">-- Select Teacher --</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?= $teacher['id'] ?>">
                                    <?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_primary" id="bulkIsPrimary">
                        <label class="form-check-label" for="bulkIsPrimary">
                            Set as Primary Teacher
                        </label>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Select Subjects to Assign</h6>
                    <div id="bulk_subjects_list" style="max-height: 400px; overflow-y: auto;">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Assign Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Manage Teachers Modal -->
<div class="modal fade" id="manageTeachersModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Manage Teachers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Current Teachers List -->
                <h6 class="mb-2">Current Teachers</h6>
                <ul class="list-group mb-4" id="currentTeachersList">
                    <!-- Loaded via JS -->
                </ul>

                <hr>

                <!-- Add Teacher Form -->
                <form action="<?php echo BASE_URL; ?>/subject-teachers/assign" method="POST">
                    <input type="hidden" name="class_subject_id" id="modalClassSubjectId">
                    <input type="hidden" name="redirect_to" value="/subject-assignment"> 
                    
                    <h6 class="mb-2">Assign New Teacher</h6>
                    <div class="mb-3">
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>">
                                    <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_primary" id="isPrimary">
                        <label class="form-check-label" for="isPrimary">
                            Primary Teacher
                        </label>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Assign Teacher</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab 2 Logic: Class Selection
    const classSelect = document.getElementById('class_select');
    const classContainer = document.getElementById('class_subjects_container');
    const classList = document.getElementById('class_subjects_list');
    
    if(classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            if (!classId) {
                classContainer.classList.add('d-none');
                return;
            }
            
            fetch(`<?= BASE_URL ?>/subject-assignment/get-class-subjects/${classId}`)
                .then(response => response.json())
                .then(data => {
                    classList.innerHTML = '';
                    data.forEach(subject => {
                        const col = document.createElement('div');
                        col.className = 'col-md-3 mb-2';
                        
                        const formCheck = document.createElement('div');
                        formCheck.className = 'form-check';
                        
                        const input = document.createElement('input');
                        input.className = 'form-check-input';
                        input.type = 'checkbox';
                        input.name = 'subject_ids[]';
                        input.value = subject.id;
                        input.id = `cs_${subject.id}`;
                        if (subject.is_assigned) input.checked = true;
                        
                        const label = document.createElement('label');
                        label.className = 'form-check-label';
                        label.htmlFor = `cs_${subject.id}`;
                        label.textContent = `${subject.name} (${subject.code})`;
                        
                        formCheck.appendChild(input);
                        formCheck.appendChild(label);
                        col.appendChild(formCheck);
                        classList.appendChild(col);
                    });
                    classContainer.classList.remove('d-none');
                });
        });
    }

    // Move modals to body
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => document.body.appendChild(modal));
    
    // Bulk Assign Modal Logic
    const bulkModal = document.getElementById('bulkAssignModal');
    if (bulkModal) {
        bulkModal.addEventListener('show.bs.modal', function () {
            const list = document.getElementById('bulk_subjects_list');
            
            fetch('<?= BASE_URL ?>/subject-assignment/get-all-class-subjects-grouped')
                .then(response => response.json())
                .then(data => {
                    list.innerHTML = '';
                    if (data.length === 0) {
                        list.innerHTML = '<p class="text-muted text-center">No subjects found. Please assign subjects to classes first.</p>';
                    } else {
                        data.forEach(group => {
                            const groupDiv = document.createElement('div');
                            groupDiv.className = 'mb-3 border p-3 rounded';
                            
                            const header = document.createElement('h6');
                            header.className = 'text-primary border-bottom pb-2 mb-2';
                            header.textContent = group.class_name;
                            groupDiv.appendChild(header);
                            
                            const row = document.createElement('div');
                            row.className = 'row';
                            
                            group.subjects.forEach(subject => {
                                const col = document.createElement('div');
                                col.className = 'col-md-4 mb-2';
                                
                                const formCheck = document.createElement('div');
                                formCheck.className = 'form-check';
                                
                                const input = document.createElement('input');
                                input.className = 'form-check-input';
                                input.type = 'checkbox';
                                input.name = 'class_subject_ids[]';
                                input.value = subject.id;
                                input.id = `bulk_cs_${subject.id}`;
                                
                                const label = document.createElement('label');
                                label.className = 'form-check-label';
                                label.htmlFor = `bulk_cs_${subject.id}`;
                                label.innerHTML = `${subject.subject_name} <small class="text-muted d-block">${subject.teachers || 'Unassigned'}</small>`;
                                
                                formCheck.appendChild(input);
                                formCheck.appendChild(label);
                                col.appendChild(formCheck);
                                row.appendChild(col);
                            });
                            
                            groupDiv.appendChild(row);
                            list.appendChild(groupDiv);
                        });
                    }
                });
        });
    }
});

// Tab 1 Logic: Table Functions
function filterAssignments() {
    const classSearch = document.getElementById('searchClass').value.toLowerCase();
    const subjectSearch = document.getElementById('searchSubject').value.toLowerCase();
    const rows = document.querySelectorAll('.assignment-row');

    rows.forEach(row => {
        const className = row.querySelector('.class-name').innerText.toLowerCase();
        const subjectName = row.querySelector('.subject-name').innerText.toLowerCase();
        
        if (className.includes(classSearch) && subjectName.includes(subjectSearch)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function manageTeachers(id, title) {
    document.getElementById('modalTitle').innerText = 'Manage Teachers: ' + title;
    document.getElementById('modalClassSubjectId').value = id;
    
    // Fetch current teachers using existing endpoint
    fetch('<?php echo BASE_URL; ?>/subject-teachers/manage/' + id)
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('currentTeachersList');
            list.innerHTML = '';
            
            if (data.length === 0) {
                list.innerHTML = '<li class="list-group-item text-muted">No teachers assigned</li>';
            } else {
                data.forEach(teacher => {
                    list.innerHTML += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                ${teacher.first_name} ${teacher.last_name}
                                ${teacher.is_primary == 1 ? '<span class="badge bg-success ms-2">Primary</span>' : ''}
                            </div>
                            <button class="btn btn-sm btn-danger" onclick="removeTeacher(${id}, ${teacher.teacher_id})">
                                <i class="fas fa-times"></i>
                            </button>
                        </li>
                    `;
                });
            }
            
            const modal = new bootstrap.Modal(document.getElementById('manageTeachersModal'));
            modal.show();
        });
}

function removeTeacher(classSubjectId, teacherId) {
    if (!confirm('Are you sure you want to remove this teacher?')) return;

    const formData = new FormData();
    formData.append('class_subject_id', classSubjectId);
    formData.append('teacher_id', teacherId);

    fetch('<?php echo BASE_URL; ?>/subject-teachers/remove', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Refresh the modal list
            manageTeachers(classSubjectId, document.getElementById('modalTitle').innerText.replace('Manage Teachers: ', ''));
            // Also reload page to update table? Or just reload page.
            // Reloading page is safer to update the main table too.
            location.reload();
        } else {
            alert('Error removing teacher');
        }
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
