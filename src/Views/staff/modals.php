<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo BASE_URL; ?>/staff/store" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- User Account Info -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Account Details</h6>
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nationality</label>
                                <input type="text" name="nationality" class="form-control" required>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="createUserAccount" name="create_user_account" checked onchange="toggleUserFields()">
                                <label class="form-check-label" for="createUserAccount">Create User Login Account</label>
                            </div>

                            <div id="userAccountFields">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" id="usernameInput" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" id="passwordInput" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role_id" id="roleInput" class="form-select" required>
                                        <option value="2">Teacher</option>
                                        <option value="3">Accountant</option>
                                        <option value="4">Librarian</option>
                                        <option value="5">Receptionist</option>
                                        <option value="6">Staff</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Staff Profile Info -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Staff Profile</h6>
                            <div class="mb-3">
                                <label class="form-label">Staff Type</label>
                                <select name="staff_type" class="form-select" required onchange="toggleStaffFields(this.value)">
                                    <option value="teaching">Teaching Staff</option>
                                    <option value="non-teaching">Non-Teaching Staff</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Position / Job Title</label>
                                <input type="text" name="position" class="form-control" placeholder="e.g. Senior Teacher, Secretary">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" placeholder="e.g. Science, Administration">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" name="qualification" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Employment Date</label>
                                <input type="date" name="employment_date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" name="profile_pic" class="form-control" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Salary</label>
                                <input type="number" name="salary" class="form-control" step="0.01" placeholder="0.00">
                            </div>


                            <div class="mb-3" id="shiftField" style="display:none;">
                                <label class="form-label">Shift</label>
                                <select name="shift" class="form-select">
                                    <option value="">Select Shift</option>
                                    <option value="Morning">Morning</option>
                                    <option value="Afternoon">Afternoon</option>
                                    <option value="Night">Night</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Edit Staff Modal -->
<div class="modal fade" id="editStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editStaffForm" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_staff_id">
                <input type="hidden" name="current_profile_pic">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- User Account Info -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Account Details</h6>
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nationality</label>
                                <input type="text" name="nationality" class="form-control" required>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="editCreateUserAccount" name="create_user_account" onchange="toggleEditUserFields()">
                                <label class="form-check-label" for="editCreateUserAccount">Linked User Account</label>
                            </div>

                            <div id="editUserAccountFields" style="display:none;">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password (Leave blank to keep current)</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role_id" class="form-select">
                                        <option value="2">Teacher</option>
                                        <option value="3">Accountant</option>
                                        <option value="4">Librarian</option>
                                        <option value="5">Receptionist</option>
                                        <option value="6">Staff</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Staff Profile Info -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Staff Profile</h6>
                            <div class="mb-3">
                                <label class="form-label">Staff Type</label>
                                <select name="staff_type" class="form-select" required onchange="toggleEditStaffFields(this.value)">
                                    <option value="teaching">Teaching Staff</option>
                                    <option value="non-teaching">Non-Teaching Staff</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Position / Job Title</label>
                                <input type="text" name="position" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" name="qualification" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Employment Date</label>
                                <input type="date" name="employment_date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" name="profile_pic" class="form-control" accept="image/*">
                                <small class="text-muted">Leave blank to keep current photo</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Salary</label>
                                <input type="number" name="salary" class="form-control" step="0.01">
                            </div>
                            <div class="mb-3" id="editShiftField" style="display:none;">
                                <label class="form-label">Shift</label>
                                <select name="shift" class="form-select">
                                    <option value="">Select Shift</option>
                                    <option value="Morning">Morning</option>
                                    <option value="Afternoon">Afternoon</option>
                                    <option value="Night">Night</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleStaffFields(type) {
    const shiftField = document.getElementById('shiftField');
    if (type === 'non-teaching') {
        shiftField.style.display = 'block';
    } else {
        shiftField.style.display = 'none';
    }
}

function toggleUserFields() {
    const isChecked = document.getElementById('createUserAccount').checked;
    const fields = document.getElementById('userAccountFields');
    const inputs = fields.querySelectorAll('input, select');
    
    if (isChecked) {
        fields.style.display = 'block';
        inputs.forEach(input => input.setAttribute('required', 'required'));
    } else {
        fields.style.display = 'none';
        inputs.forEach(input => input.removeAttribute('required'));
    }
}

// Move modal to body to avoid stacking context issues with .fade-in
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('addStaffModal');
    if (modal) {
        document.body.appendChild(modal);
    }
    const editModal = document.getElementById('editStaffModal');
    if (editModal) {
        document.body.appendChild(editModal);
    }
});

function openEditModal(id) {
    console.log('Opening edit modal for ID:', id);
    
    if (typeof bootstrap === 'undefined') {
        alert('Bootstrap is not loaded. Cannot open modal.');
        return;
    }

    fetch('<?php echo BASE_URL; ?>/staff/edit/' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            if (data.error) {
                alert(data.error);
                return;
            }
            
            // Populate fields
            const form = document.getElementById('editStaffForm');
            if (!form) {
                console.error('Edit form not found');
                return;
            }
            
            document.getElementById('edit_staff_id').value = data.id;
            form.action = '<?php echo BASE_URL; ?>/staff/update/' + data.id;
            
            // Helper to safely set value
            const setVal = (selector, value) => {
                const el = document.querySelector(selector);
                if (el) el.value = value;
            };

            setVal('#editStaffModal input[name="first_name"]', data.first_name);
            setVal('#editStaffModal input[name="last_name"]', data.last_name);
            setVal('#editStaffModal input[name="email"]', data.email);
            setVal('#editStaffModal input[name="phone"]', data.phone || '');
            setVal('#editStaffModal textarea[name="address"]', data.address || '');
            setVal('#editStaffModal input[name="nationality"]', data.nationality || '');
            setVal('#editStaffModal input[name="dob"]', data.dob || '');
            setVal('#editStaffModal input[name="qualification"]', data.qualification || '');
            setVal('#editStaffModal input[name="employment_date"]', data.employment_date || '');
            setVal('#editStaffModal input[name="salary"]', data.salary || '');
            setVal('#editStaffModal input[name="position"]', data.position || '');
            setVal('#editStaffModal input[name="department"]', data.department || '');
            setVal('#editStaffModal input[name="current_profile_pic"]', data.profile_pic || '');
            
            // Handle Selects
            const typeSelect = document.querySelector('#editStaffModal select[name="staff_type"]');
            if (typeSelect) {
                typeSelect.value = data.staff_type;
                toggleEditStaffFields(data.staff_type);
            }
            
            const shiftSelect = document.querySelector('#editStaffModal select[name="shift"]');
            if (shiftSelect) shiftSelect.value = data.shift || '';

            // User Account Fields (If linked)
            const userCheck = document.getElementById('editCreateUserAccount');
            const userFields = document.getElementById('editUserAccountFields');
            
            if (userCheck && userFields) {
                if (data.user_id) {
                    userCheck.checked = true;
                    userFields.style.display = 'block';
                    setVal('#editStaffModal input[name="username"]', data.username || '');
                    const roleSelect = document.querySelector('#editStaffModal select[name="role_id"]');
                    if (roleSelect) roleSelect.value = data.role_id || 6;
                } else {
                    userCheck.checked = false;
                    userFields.style.display = 'none';
                    setVal('#editStaffModal input[name="username"]', '');
                }
            }
            
            const modalEl = document.getElementById('editStaffModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            } else {
                console.error('Modal element not found');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load staff data: ' + error.message);
        });
}

function toggleEditStaffFields(type) {
    const shiftField = document.getElementById('editShiftField');
    if (type === 'non-teaching') {
        shiftField.style.display = 'block';
    } else {
        shiftField.style.display = 'none';
    }
}

function toggleEditUserFields() {
    const isChecked = document.getElementById('editCreateUserAccount').checked;
    const fields = document.getElementById('editUserAccountFields');
    
    if (isChecked) {
        fields.style.display = 'block';
    } else {
        fields.style.display = 'none';
    }
}
</script>
