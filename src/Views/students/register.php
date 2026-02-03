<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Register Student</h1>
        <a href="<?php echo BASE_URL; ?>/users" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Back to Users
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-lg mt-0">
                <div class="card-header justify-content-center">
                    <h3 class="font-weight-light my-2 text-center">Student Registration Form</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/students/store">
                        
                        <h5 class="mb-3 text-primary border-bottom pb-2">Personal Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputFirstName" name="first_name" type="text" placeholder="Enter first name" required />
                                    <label for="inputFirstName">First Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputLastName" name="last_name" type="text" placeholder="Enter last name" required />
                                    <label for="inputLastName">Last Name</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputAdmission" name="admission_number" type="text" placeholder="Enter admission number" required />
                                    <label for="inputAdmission">Admission Number</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputPhone" name="phone" type="text" placeholder="Enter phone number" />
                                    <label for="inputPhone">Phone Number (Optional)</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputEmail" name="email" type="email" placeholder="name@example.com" />
                            <label for="inputEmail">Email Address (Optional)</label>
                        </div>

                        <!-- Account Details Removed -->

                        <h5 class="mb-3 mt-4 text-primary border-bottom pb-2">Parent/Guardian Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputParentFirstName" name="parent_first_name" type="text" placeholder="Enter first name" />
                                    <label for="inputParentFirstName">Guardian First Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputParentLastName" name="parent_last_name" type="text" placeholder="Enter last name" />
                                    <label for="inputParentLastName">Guardian Last Name</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputParentEmail" name="parent_email" type="email" placeholder="name@example.com" />
                                    <label for="inputParentEmail">Guardian Email</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputParentPhone" name="parent_phone" type="text" placeholder="Enter phone number" />
                                    <label for="inputParentPhone">Guardian Phone</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <select class="form-select" id="inputRelationship" name="relationship" required>
                                <option value="">Select Relationship</option>
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Guardian">Guardian</option>
                            </select>
                            <label for="inputRelationship">Relationship</label>
                        </div>

                        <h5 class="mb-3 mt-4 text-primary border-bottom pb-2">Enrollment (Optional)</h5>
                        <div class="form-floating mb-3">
                            <select class="form-select" id="inputClass" name="class_id">
                                <option value="">Select a Class to Enroll</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="inputClass">Assign to Class</label>
                        </div>

                        <div class="mt-4 mb-0">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-block btn-lg">Register Student</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="<?php echo BASE_URL; ?>/users">View all users</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
