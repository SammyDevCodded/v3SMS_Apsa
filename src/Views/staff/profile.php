<!DOCTYPE html>
<html>
<head>
    <title>Staff Profile - <?php echo htmlspecialchars(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? '')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar / Profile Card -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <img src="<?php echo $staff['profile_pic'] ? BASE_URL . '/uploads/' . $staff['profile_pic'] : 'https://source.unsplash.com/QAB-WJcbgJk/150x150'; ?>" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        <h4><?php echo htmlspecialchars(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? '')); ?></h4>
                        <p class="text-muted mb-1"><?php echo htmlspecialchars($staff['position'] ?? $staff['role_name'] ?? 'Staff'); ?></p>
                        <span class="badge bg-<?php echo ($staff['staff_type'] === 'teaching') ? 'primary' : 'info'; ?>">
                            <?php echo ucfirst($staff['staff_type'] ?? 'Staff'); ?>
                        </span>
                        
                        <?php if ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin'): ?>
                            <div class="mt-3">
                                <button class="btn btn-primary btn-sm" onclick="openEditModal(<?php echo $staff['id']; ?>)">
                                    <i class="fas fa-edit"></i> Edit Profile
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4 text-start">
                            <hr>
                            <p><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($staff['email'] ?? 'N/A'); ?></p>
                            <p><i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($staff['phone'] ?? 'N/A'); ?></p>
                            <p><i class="fas fa-building me-2"></i> <?php echo htmlspecialchars($staff['department'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content / Tabs -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="info-tab" data-bs-toggle="tab" href="#info" role="tab">Personal Info</a>
                            </li>
                            <?php if ($staff['staff_type'] === 'teaching'): ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="subjects-tab" data-bs-toggle="tab" href="#subjects" role="tab">Assigned Subjects</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="timetable-tab" data-bs-toggle="tab" href="#timetable" role="tab">Timetable</a>
                                </li>
                            <?php endif; ?>
                            <?php if ($staff['staff_type'] === 'non-teaching'): ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="work-tab" data-bs-toggle="tab" href="#work" role="tab">Work Details</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="profileTabsContent">
                            <!-- Personal Info Tab -->
                            <div class="tab-pane fade show active" id="info" role="tabpanel">
                                <h5 class="card-title">Employment Details</h5>
                                <dl class="row">
                                    <dt class="col-sm-3">Employment Date</dt>
                                    <dd class="col-sm-9"><?php echo $staff['employment_date'] ? date('F d, Y', strtotime($staff['employment_date'])) : 'N/A'; ?></dd>

                                    <dt class="col-sm-3">Qualification</dt>
                                    <dd class="col-sm-9"><?php echo htmlspecialchars($staff['qualification'] ?? 'N/A'); ?></dd>

                                    <dt class="col-sm-3">Address</dt>
                                    <dd class="col-sm-9"><?php echo htmlspecialchars($staff['address'] ?? 'N/A'); ?></dd>
                                    
                                    <dt class="col-sm-3">Nationality</dt>
                                    <dd class="col-sm-9"><?php echo htmlspecialchars($staff['nationality'] ?? 'N/A'); ?></dd>

                                    <?php if ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin'): ?>
                                        <dt class="col-sm-3">Salary</dt>
                                        <dd class="col-sm-9"><?php echo \App\Helpers\SettingsHelper::getCurrencySymbol(); ?><?php echo number_format($staff['salary'] ?? 0, 2); ?></dd>
                                    <?php endif; ?>
                                </dl>
                            </div>

                            <!-- Assigned Subjects Tab (Teaching) -->
                            <?php if ($staff['staff_type'] === 'teaching'): ?>
                                <div class="tab-pane fade" id="subjects" role="tabpanel">
                                    <h5 class="card-title">Assigned Classes & Subjects</h5>
                                    <?php if (empty($assignedSubjects)): ?>
                                        <div class="alert alert-info">No subjects assigned yet.</div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Class</th>
                                                        <th>Subject</th>
                                                        <th>Code</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($assignedSubjects as $subject): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($subject['class_name']); ?></td>
                                                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="tab-pane fade" id="timetable" role="tabpanel">
                                    <h5 class="card-title">Weekly Timetable</h5>
                                    <?php if (empty($timetable)): ?>
                                        <div class="alert alert-info">No timetable entries found.</div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Day</th>
                                                        <th>Time</th>
                                                        <th>Subject</th>
                                                        <th>Class</th>
                                                        <th>Room</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($timetable as $entry): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($entry['day_of_week']); ?></td>
                                                            <td><?php echo date('H:i', strtotime($entry['start_time'])) . ' - ' . date('H:i', strtotime($entry['end_time'])); ?></td>
                                                            <td><?php echo htmlspecialchars($entry['subject_name']); ?></td>
                                                            <td><?php echo htmlspecialchars($entry['class_name']); ?></td>
                                                            <td><?php echo htmlspecialchars($entry['room'] ?? '-'); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Work Details Tab (Non-Teaching) -->
                            <?php if ($staff['staff_type'] === 'non-teaching'): ?>
                                <div class="tab-pane fade" id="work" role="tabpanel">
                                    <h5 class="card-title">Work Configuration</h5>
                                    <dl class="row">
                                        <dt class="col-sm-3">Shift</dt>
                                        <dd class="col-sm-9"><?php echo htmlspecialchars($staff['shift'] ?? 'Standard'); ?></dd>
                                        
                                        <dt class="col-sm-3">Department</dt>
                                        <dd class="col-sm-9"><?php echo htmlspecialchars($staff['department'] ?? 'N/A'); ?></dd>
                                    </dl>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/modals.php'; ?>
    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
