<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Subject Teacher Assignment</h2>
    </div>

    <?php \App\Helpers\Flash::display(); ?>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" id="searchClass" placeholder="Search Class..." onkeyup="filterAssignments()">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" id="searchSubject" placeholder="Search Subject..." onkeyup="filterAssignments()">
                </div>
            </div>
        </div>
    </div>

    <!-- Assignments Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Category</th>
                            <th>Assigned Teachers</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="assignmentTable">
                        <?php foreach ($assignments as $assignment): ?>
                            <tr class="assignment-row">
                                <td class="class-name"><?php echo htmlspecialchars($assignment['class_name']); ?></td>
                                <td class="subject-name"><?php echo htmlspecialchars($assignment['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($assignment['category']); ?></td>
                                <td>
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
                <h6 class="mb-2">Assign New Teacher</h6>
                <form action="<?php echo BASE_URL; ?>/subject-teachers/assign" method="POST">
                    <input type="hidden" name="class_subject_id" id="modalClassSubjectId">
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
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
        
        // Fetch current teachers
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
                // Reload page to reflect changes (simplest way)
                location.reload();
            } else {
                alert('Error removing teacher');
            }
        });
    }

    // Move modal to body to avoid stacking context issues with .fade-in
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('manageTeachersModal');
        if (modal) {
            document.body.appendChild(modal);
        }
    });
</script>
