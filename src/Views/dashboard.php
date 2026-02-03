<?php require_once __DIR__ . '/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</p>
    </div>
    <div>
        <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm">
            <i class="fas fa-user-shield me-1"></i> <?php echo htmlspecialchars($roleName); ?>
        </span>
    </div>
</div>

<?php if (isset($_SESSION['impersonator_id'])): ?>
    <div class="alert alert-warning shadow-sm border-0 d-flex align-items-center" role="alert">
        <i class="fas fa-user-secret fa-2x me-3"></i>
        <div>
            <h5 class="alert-heading mb-1">Impersonation Active</h5>
            <p class="mb-0">You are currently viewing the system as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/impersonate/stop" class="btn btn-warning ms-auto fw-bold">Stop Impersonating</a>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Role Specific Widgets -->
    <?php if (in_array($roleName, ['Super Admin', 'School Admin'])): ?>
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-left-primary shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Manage Users</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary text-white rounded-circle p-3">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/users" class="stretched-link"></a>
                    <div class="mt-3 position-relative" style="z-index: 2;">
                        <a href="<?php echo BASE_URL; ?>/students/register" class="btn btn-sm btn-light text-primary fw-bold w-100">
                            <i class="fas fa-user-plus me-1"></i> Register Student
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-left-success shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Finance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Financial Overview</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success text-white rounded-circle p-3">
                                <i class="fas fa-dollar-sign fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/finance" class="stretched-link"></a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-left-info shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Academics</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Classes & Subjects</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info text-white rounded-circle p-3">
                                <i class="fas fa-school fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/classes" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-left-warning shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Audit</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">System Logs</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-warning text-white rounded-circle p-3">
                                <i class="fas fa-history fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/admin/audit" class="stretched-link"></a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($roleName === 'Teacher'): ?>
        <div class="col-xl-4 col-md-6">
            <div class="card h-100 border-left-info shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Assessments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Manage Scores</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info text-white rounded-circle p-3">
                                <i class="fas fa-clipboard-list fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/assessments" class="stretched-link"></a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($roleName === 'Student'): ?>
        <div class="col-xl-4 col-md-6">
            <div class="card h-100 border-left-warning shadow-hover">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">My Report</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">View Grades</div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-warning text-white rounded-circle p-3">
                                <i class="fas fa-file-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/reports/student/<?php echo $_SESSION['user_id']; ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">System Overview</h6>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <img src="https://illustrations.popsy.co/amber/surr-working.svg" alt="Working" style="height: 200px; opacity: 0.8;">
                    <h4 class="mt-4 text-gray-800">Welcome to the School Management System</h4>
                    <p class="text-muted">Select an option from the dashboard or sidebar to get started.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>/change-password" class="btn btn-light text-start"><i class="fas fa-key me-2 text-primary"></i> Change Password</a>
                    <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-light text-start"><i class="fas fa-sign-out-alt me-2 text-danger"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
