<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h2>Create Timetable Entry</h2>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/timetable/store">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Staff (Teacher)</label>
                                <select name="teacher_id" id="teacher_id" class="form-control" required onchange="loadSubjects()">
                                    <option value="">Select Staff</option>
                                    <?php foreach ($teachers as $teacher): ?>
                                        <option value="<?php echo $teacher['id']; ?>">
                                            <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label>Subject & Class</label>
                                <select name="subject_class_combo" id="subject_id" class="form-control" required onchange="updateClassId()">
                                    <option value="">Select Staff First</option>
                                </select>
                                <input type="hidden" name="class_id" id="class_id">
                                <input type="hidden" name="subject_id" id="real_subject_id">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label>Room (Optional)</label>
                                <input type="text" name="room" class="form-control">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Day</label>
                                <select name="day_of_week" class="form-control" required>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label>Start Time</label>
                                <input type="time" name="start_time" class="form-control" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label>End Time</label>
                                <input type="time" name="end_time" class="form-control" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save Entry</button>
                        <a href="<?php echo BASE_URL; ?>/timetable" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadSubjects() {
    const staffId = document.getElementById('teacher_id').value;
    const subjectSelect = document.getElementById('subject_id');
    
    subjectSelect.innerHTML = '<option value="">Loading...</option>';
    
    if (!staffId) {
        subjectSelect.innerHTML = '<option value="">Select Staff First</option>';
        return;
    }
    
    fetch('<?php echo BASE_URL; ?>/timetable/get-subjects/' + staffId)
        .then(response => response.json())
        .then(data => {
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            if (data.length > 0) {
                data.forEach(item => {
                    // We need both subject_id and class_id. 
                    // We'll combine them in the value and parse it on submission or change.
                    // Value format: class_id|subject_id
                    const option = document.createElement('option');
                    option.value = item.class_id + '|' + item.subject_id;
                    option.textContent = item.subject_name + ' (' + item.class_name + ')';
                    subjectSelect.appendChild(option);
                });
            } else {
                subjectSelect.innerHTML = '<option value="">No subjects assigned</option>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
        });
}

function updateClassId() {
    const combo = document.getElementById('subject_id').value;
    if (combo) {
        const parts = combo.split('|');
        document.getElementById('class_id').value = parts[0];
        document.getElementById('real_subject_id').value = parts[1];
    } else {
        document.getElementById('class_id').value = '';
        document.getElementById('real_subject_id').value = '';
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
