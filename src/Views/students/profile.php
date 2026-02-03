<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Student Profile</h1>
        <div>
            <button class="btn btn-sm btn-primary shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#editStudentModal">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Profile
            </button>
            <a href="<?php echo BASE_URL; ?>/students" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <?php if (!empty($student['profile_pic'])): ?>
                        <img class="img-profile rounded-circle mb-3" src="<?php echo BASE_URL . '/' . $student['profile_pic']; ?>" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px; font-size: 4rem;">
                            <?php echo strtoupper(substr($student['first_name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h4 class="font-weight-bold text-dark mb-1"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
                    <p class="text-muted mb-1"><?php echo htmlspecialchars($student['admission_number']); ?></p>
                    <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($currentClass['name'] ?? 'No Class Assigned'); ?></span>
                    
                    <hr>
                    
                    <div class="text-start">
                        <p><strong><i class="fas fa-calendar-alt me-2"></i> Admission Date:</strong> <?php echo htmlspecialchars($student['admission_date'] ?? 'N/A'); ?></p>
                        <p>
                            <strong><i class="fas fa-birthday-cake me-2"></i> DOB:</strong> <?php echo htmlspecialchars($student['dob'] ?? 'N/A'); ?>
                            <span class="badge bg-secondary ms-2"><?php echo $age; ?> Years Old</span>
                        </p>
                        
                        <?php if ($isBirthdayToday): ?>
                            <div class="alert alert-warning py-2 mb-2 text-center">
                                <i class="fas fa-birthday-cake fa-lg me-2"></i> <strong>Happy Birthday!</strong>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info py-2 mb-2 text-center">
                                <small><i class="fas fa-hourglass-half me-1"></i> <?php echo $daysUntilBirthday; ?> days to next birthday</small>
                            </div>
                        <?php endif; ?>
                        <p><strong><i class="fas fa-flag me-2"></i> Nationality:</strong> <?php echo htmlspecialchars($student['nationality'] ?? 'N/A'); ?></p>
                        <p><strong><i class="fas fa-map-marker-alt me-2"></i> Address:</strong> <?php echo htmlspecialchars($student['address'] ?? 'N/A'); ?></p>
                        <p><strong><i class="fas fa-phone me-2"></i> Phone:</strong> <?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></p>
                        <p><strong><i class="fas fa-envelope me-2"></i> Email:</strong> <?php echo htmlspecialchars($student['email'] ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Guardians Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Guardians</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($parents as $parent): ?>
                        <div class="mb-3 border-bottom pb-2">
                            <h6 class="font-weight-bold"><?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?> <small class="text-muted">(<?php echo htmlspecialchars($parent['relationship']); ?>)</small></h6>
                            <p class="mb-0"><i class="fas fa-phone fa-sm me-2"></i> <?php echo htmlspecialchars($parent['phone']); ?></p>
                            <p class="mb-0"><i class="fas fa-envelope fa-sm me-2"></i> <?php echo htmlspecialchars($parent['email']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="academic-tab" data-bs-toggle="tab" href="#academic" role="tab">Academic History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-bs-toggle="tab" href="#financial" role="tab">Financial History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="medical-tab" data-bs-toggle="tab" href="#medical" role="tab">Medical / Notes</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="profileTabsContent">
                        
                        <!-- Academic Tab -->
                        <div class="tab-pane fade show active" id="academic" role="tabpanel">
                            <h5 class="mb-3">Performance Summary</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Year</th>
                                            <th>Term</th>
                                            <th>Class</th>
                                            <th>Avg. Score</th>
                                            <th>Subjects</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($academicHistory)): ?>
                                            <tr><td colspan="6" class="text-center">No academic records found.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($academicHistory as $history): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($history['year']); ?></td>
                                                    <td><?php echo htmlspecialchars($history['term']); ?></td>
                                                    <td><?php echo htmlspecialchars($history['class_name']); ?></td>
                                                    <td><?php echo number_format($history['average_score'], 1); ?>%</td>
                                                    <td><?php echo $history['subjects_count']; ?></td>
                                                    <td>
                                                        <a href="<?php echo BASE_URL; ?>/reports/student/<?php echo $student['id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="fas fa-print"></i> Report
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Financial Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel">
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white h-100 py-2">
                                        <div class="card-body">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Billed</div>
                                            <div class="h5 mb-0 font-weight-bold">$<?php echo number_format($financialSummary['total_billed'] ?? 0, 2); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white h-100 py-2">
                                        <div class="card-body">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Paid</div>
                                            <div class="h5 mb-0 font-weight-bold">$<?php echo number_format($financialSummary['total_paid'] ?? 0, 2); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-danger text-white h-100 py-2">
                                        <div class="card-body">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">Outstanding</div>
                                            <div class="h5 mb-0 font-weight-bold">$<?php echo number_format(($financialSummary['total_billed'] ?? 0) - ($financialSummary['total_paid'] ?? 0), 2); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h6 class="font-weight-bold text-primary">Payment History</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Receipt #</th>
                                            <th>Method</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($payments)): ?>
                                            <tr><td colspan="5" class="text-center">No payments recorded.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($payments as $payment): ?>
                                                <tr>
                                                    <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($payment['receipt_number']); ?></td>
                                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                                    <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                                    <td>
                                                        <a href="<?php echo BASE_URL; ?>/finance/payments/receipt/<?php echo $payment['id']; ?>" class="btn btn-sm btn-secondary">
                                                            <i class="fas fa-file-invoice"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Medical Tab -->
                        <div class="tab-pane fade" id="medical" role="tabpanel">
                            <h5 class="mb-3">Medical & Special Notes</h5>
                            <div class="bg-light p-3 rounded border">
                                <?php echo nl2br(htmlspecialchars($student['medical_notes'] ?? 'No notes available.')); ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">Edit Student Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/students/update/<?php echo $student['id']; ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="dob" value="<?php echo htmlspecialchars($student['dob'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nationality</label>
                            <input type="text" class="form-control" name="nationality" value="<?php echo htmlspecialchars($student['nationality'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2"><?php echo htmlspecialchars($student['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Medical Notes</label>
                        <textarea class="form-control" name="medical_notes" rows="2"><?php echo htmlspecialchars($student['medical_notes'] ?? ''); ?></textarea>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('editStudentModal');
        document.body.appendChild(modal);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
