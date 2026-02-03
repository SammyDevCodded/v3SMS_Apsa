<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Timetable Management</h2>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="timetableTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff-view" type="button" role="tab" aria-controls="staff-view" aria-selected="true">Staff Timetables</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="class-tab" data-bs-toggle="tab" data-bs-target="#class-view" type="button" role="tab" aria-controls="class-view" aria-selected="false">Class Timetables</button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="timetableTabContent">
                <!-- Staff View Tab -->
                <div class="tab-pane fade show active" id="staff-view" role="tabpanel" aria-labelledby="staff-tab">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4">
                            <label for="staffSelect" class="form-label"><strong>Select Staff Member:</strong></label>
                            <select id="staffSelect" class="form-select" onchange="loadStaffData()">
                                <option value="">-- Select Staff --</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="timetableContent" style="display: none;">
                        <div class="row">
                            <!-- Left Column: Add Entry Form -->
                            <div class="col-md-4">
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Add Timetable Entry</h6>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/timetable/store">
                                            <input type="hidden" name="teacher_id" id="formTeacherId">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Subject & Class</label>
                                                <select name="subject_class_combo" id="subjectSelect" class="form-select" required onchange="updateFormIds()">
                                                    <option value="">Select Subject</option>
                                                </select>
                                                <input type="hidden" name="class_id" id="classId">
                                                <input type="hidden" name="subject_id" id="subjectId">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Day</label>
                                                <select name="day_of_week" class="form-select" required>
                                                    <option value="Monday">Monday</option>
                                                    <option value="Tuesday">Tuesday</option>
                                                    <option value="Wednesday">Wednesday</option>
                                                    <option value="Thursday">Thursday</option>
                                                    <option value="Friday">Friday</option>
                                                    <option value="Saturday">Saturday</option>
                                                    <option value="Sunday">Sunday</option>
                                                </select>
                                            </div>

                                            <div class="row">
                                                <div class="col-6 mb-3">
                                                    <label class="form-label">Start Time</label>
                                                    <input type="time" name="start_time" class="form-control" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label">End Time</label>
                                                    <input type="time" name="end_time" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Room (Optional)</label>
                                                <input type="text" name="room" class="form-control" placeholder="e.g. Room 101">
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-save me-2"></i> Save Entry
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Current Timetable -->
                            <div class="col-md-8">
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Current Schedule</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover" id="timetableTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Day</th>
                                                        <th>Time</th>
                                                        <th>Subject</th>
                                                        <th>Class</th>
                                                        <th>Room</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="timetableBody">
                                                    <!-- Populated via JS -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Class View Tab -->
                <div class="tab-pane fade" id="class-view" role="tabpanel" aria-labelledby="class-tab">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4">
                            <label for="classSelect" class="form-label"><strong>Select Class:</strong></label>
                            <select id="classSelect" class="form-select" onchange="loadClassData()">
                                <option value="">-- Select Class --</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>">
                                        <?php echo htmlspecialchars($class['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="classTimetableContent" style="display: none;">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Class Schedule</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Day</th>
                                                <th>Time</th>
                                                <th>Subject</th>
                                                <th>Teacher</th>
                                                <th>Room</th>
                                            </tr>
                                        </thead>
                                        <tbody id="classTimetableBody">
                                            <!-- Populated via JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadStaffData() {
    const staffId = document.getElementById('staffSelect').value;
    const contentDiv = document.getElementById('timetableContent');
    
    if (!staffId) {
        contentDiv.style.display = 'none';
        return;
    }

    // Set hidden teacher_id in form
    document.getElementById('formTeacherId').value = staffId;
    
    // Show loading state?
    contentDiv.style.display = 'block'; // Or keep hidden until loaded
    
    fetch('<?php echo BASE_URL; ?>/timetable/get-data/' + staffId)
        .then(response => response.json())
        .then(data => {
            // 1. Populate Subject Dropdown
            const subjectSelect = document.getElementById('subjectSelect');
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            
            if (data.subjects && data.subjects.length > 0) {
                data.subjects.forEach(item => {
                    const option = document.createElement('option');
                    // Value format: class_id|subject_id
                    option.value = item.class_id + '|' + item.subject_id;
                    option.textContent = item.subject_name + ' (' + item.class_name + ')';
                    subjectSelect.appendChild(option);
                });
            } else {
                subjectSelect.innerHTML = '<option value="">No subjects assigned</option>';
            }

            // 2. Populate Timetable Table
            const tbody = document.getElementById('timetableBody');
            tbody.innerHTML = '';
            
            if (data.timetable && data.timetable.length > 0) {
                data.timetable.forEach(entry => {
                    const row = `
                        <tr>
                            <td>${entry.day_of_week}</td>
                            <td>${formatTime(entry.start_time)} - ${formatTime(entry.end_time)}</td>
                            <td>${entry.subject_name}</td>
                            <td>${entry.class_name}</td>
                            <td>${entry.room || '-'}</td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>/timetable/delete/${entry.id}" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No timetable entries found</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load data');
        });
}

function updateFormIds() {
    const combo = document.getElementById('subjectSelect').value;
    if (combo) {
        const parts = combo.split('|');
        document.getElementById('classId').value = parts[0];
        document.getElementById('subjectId').value = parts[1];
    } else {
        document.getElementById('classId').value = '';
        document.getElementById('subjectId').value = '';
    }
}

function loadClassData() {
    const classId = document.getElementById('classSelect').value;
    const contentDiv = document.getElementById('classTimetableContent');
    
    if (!classId) {
        contentDiv.style.display = 'none';
        return;
    }

    contentDiv.style.display = 'block';
    
    fetch('<?php echo BASE_URL; ?>/timetable/get-class-data/' + classId)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('classTimetableBody');
            tbody.innerHTML = '';
            
            if (data.timetable && data.timetable.length > 0) {
                data.timetable.forEach(entry => {
                    const row = `
                        <tr>
                            <td>${entry.day_of_week}</td>
                            <td>${formatTime(entry.start_time)} - ${formatTime(entry.end_time)}</td>
                            <td>${entry.subject_name}</td>
                            <td>${entry.first_name} ${entry.last_name}</td>
                            <td>${entry.room || '-'}</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No timetable entries found</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load data');
        });
}

function formatTime(timeString) {
    // Simple formatter, assumes HH:MM:SS
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
