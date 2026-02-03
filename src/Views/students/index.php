<?php require_once __DIR__ . '/../layouts/header.php'; ?>


    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Student Management</h1>
        <div class="d-flex">
            <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search me-3" method="GET" action="<?php echo BASE_URL; ?>/students">
                <div class="input-group">
                    <input type="text" class="form-control bg-white border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
            <button type="button" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#registerModal">
                <i class="fas fa-user-plus fa-sm text-white-50"></i> Register Student
            </button>
        </div>
    </div>

    <!-- Student List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">All Students</h6>
            
            <!-- Records Per Page -->
            <form method="GET" action="<?php echo BASE_URL; ?>/students" class="form-inline">
                <?php if (!empty($search)): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <?php endif; ?>
                <label class="me-2">Show</label>
                <select name="limit" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                    <option value="10" <?php echo $limit == 10 ? 'selected' : ''; ?>>10</option>
                    <option value="25" <?php echo $limit == 25 ? 'selected' : ''; ?>>25</option>
                    <option value="50" <?php echo $limit == 50 ? 'selected' : ''; ?>>50</option>
                    <option value="100" <?php echo $limit == 100 ? 'selected' : ''; ?>>100</option>
                </select>
                <label class="ms-2">entries</label>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Admission No</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Parent/Guardian</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="6" class="text-center">No students found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['admission_number'] ?? ''); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($student['profile_pic'])): ?>
                                                <img src="<?php echo BASE_URL . '/' . $student['profile_pic']; ?>" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                    <?php echo strtoupper(substr($student['first_name'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            echo htmlspecialchars($student['class_name'] ?? 'Not Assigned');
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                            // Similar for parent.
                                            echo '<span class="text-muted">View Profile</span>';
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($student['phone'] ?? $student['email'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/students/profile/<?php echo $student['id']; ?>" class="btn btn-info btn-sm btn-circle" title="View Profile">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-warning btn-sm btn-circle edit-student-btn" 
                                                data-id="<?php echo $student['id']; ?>"
                                                data-first-name="<?php echo htmlspecialchars($student['first_name']); ?>"
                                                data-last-name="<?php echo htmlspecialchars($student['last_name']); ?>"
                                                data-dob="<?php echo htmlspecialchars($student['dob'] ?? ''); ?>"
                                                data-admission-date="<?php echo htmlspecialchars($student['admission_date'] ?? ''); ?>"
                                                data-nationality="<?php echo htmlspecialchars($student['nationality'] ?? ''); ?>"
                                                data-address="<?php echo htmlspecialchars($student['address'] ?? ''); ?>"
                                                data-phone="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>"
                                                data-email="<?php echo htmlspecialchars($student['email'] ?? ''); ?>"
                                                data-medical="<?php echo htmlspecialchars($student['medical_notes'] ?? ''); ?>"
                                                data-bs-toggle="modal" data-bs-target="#editStudentModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm btn-circle delete-student-btn" 
                                                data-id="<?php echo $student['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>"
                                                data-bs-toggle="modal" data-bs-target="#deleteStudentModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $totalRecords); ?> of <?php echo $totalRecords; ?> entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <!-- Previous -->
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo BASE_URL; ?>/students?page=<?php echo $page - 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                        </li>
                        
                        <!-- Page Numbers -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo BASE_URL; ?>/students?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <!-- Next -->
                        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo BASE_URL; ?>/students?page=<?php echo $page + 1; ?>&limit=<?php echo $limit; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>


<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Register New Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/students/store" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Personal Info -->
                    <h6 class="text-primary mb-3">Personal Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nationality</label>
                            <input type="text" class="form-control" name="nationality">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" name="profile_pic" accept="image/*">
                    </div>

                    <!-- Enrollment -->
                    <h6 class="text-primary mb-3 mt-4">Enrollment</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Admission Date</label>
                            <input type="date" class="form-control" name="admission_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admission Number</label>
                            <input type="text" class="form-control" value="Auto-generated" disabled>
                            <small class="text-muted">Will be generated automatically (e.g. STU-2024-0001)</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Assign Class <span class="text-danger">*</span></label>
                            <select class="form-select" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Parent Info -->
                    <h6 class="text-primary mb-3 mt-4">Parent/Guardian Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Guardian First Name</label>
                            <input type="text" class="form-control" name="parent_first_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guardian Last Name</label>
                            <input type="text" class="form-control" name="parent_last_name">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Guardian Phone</label>
                            <input type="text" class="form-control" name="parent_phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guardian Email</label>
                            <input type="email" class="form-control" name="parent_email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Relationship</label>
                        <select class="form-select" name="relationship">
                            <option value="">Select Relationship</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                        </select>
                    </div>

                    <!-- Medical Notes -->
                    <h6 class="text-primary mb-3 mt-4">Medical / Special Notes</h6>
                    <div class="mb-3">
                        <textarea class="form-control" name="medical_notes" rows="2" placeholder="Allergies, conditions, etc."></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Register Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">Edit Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStudentForm" method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="redirect_to" value="/students">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" id="editFirstName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" id="editLastName" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="dob" id="editDob" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admission Date</label>
                            <input type="date" class="form-control" name="admission_date" id="editAdmissionDate" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nationality</label>
                        <input type="text" class="form-control" name="nationality" id="editNationality">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="editAddress" rows="2"></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" id="editPhone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="editEmail">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Medical Notes</label>
                        <textarea class="form-control" name="medical_notes" id="editMedical" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Update Profile Picture</label>
                        <input type="file" class="form-control" name="profile_pic" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Student Modal -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteStudentName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <form id="deleteStudentForm" method="POST" action="">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fix Modal Z-Index Issues by moving them to body
        var modals = ['registerModal', 'editStudentModal', 'deleteStudentModal'];
        modals.forEach(function(id) {
            var modal = document.getElementById(id);
            if (modal) {
                document.body.appendChild(modal);
            }
        });

        // Edit Student Modal
        var editModal = document.getElementById('editStudentModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var firstName = button.getAttribute('data-first-name');
            var lastName = button.getAttribute('data-last-name');
            var dob = button.getAttribute('data-dob');
            var admissionDate = button.getAttribute('data-admission-date');
            var nationality = button.getAttribute('data-nationality');
            var address = button.getAttribute('data-address');
            var phone = button.getAttribute('data-phone');
            var email = button.getAttribute('data-email');
            var medical = button.getAttribute('data-medical');

            var form = document.getElementById('editStudentForm');
            form.action = '<?php echo BASE_URL; ?>/students/update/' + id;

            document.getElementById('editFirstName').value = firstName;
            document.getElementById('editLastName').value = lastName;
            document.getElementById('editDob').value = dob;
            document.getElementById('editAdmissionDate').value = admissionDate;
            document.getElementById('editNationality').value = nationality;
            document.getElementById('editAddress').value = address;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editEmail').value = email;
            document.getElementById('editMedical').value = medical;
        });

        // Delete Student Modal
        var deleteModal = document.getElementById('deleteStudentModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');

            var form = document.getElementById('deleteStudentForm');
            form.action = '<?php echo BASE_URL; ?>/students/delete/' + id;

            document.getElementById('deleteStudentName').textContent = name;
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
