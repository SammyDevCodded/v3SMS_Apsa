<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo BASE_URL; ?>/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar-wrapper">
            <div class="sidebar-brand">School System</div>
            <div class="list-group list-group-flush">
                <a href="<?php echo BASE_URL; ?>/dashboard" class="nav-link"><i class="fas fa-fw fa-tachometer-alt me-2"></i> Dashboard</a>
                
                <?php if (isset($_SESSION['role_name'])): ?>
                    <?php if (in_array($_SESSION['role_name'], ['Super Admin', 'School Admin'])): ?>
                        <!-- Debug: Current Role is <?php echo $_SESSION['role_name']; ?> -->
                        <a href="<?php echo BASE_URL; ?>/users" class="nav-link"><i class="fas fa-fw fa-users me-2"></i> Users</a>
                        <a href="<?php echo BASE_URL; ?>/staff" class="nav-link"><i class="fas fa-fw fa-chalkboard-teacher me-2"></i> Staff Management</a>
                        <a href="<?php echo BASE_URL; ?>/subject-assignment" class="nav-link"><i class="fas fa-fw fa-exchange-alt me-2"></i> Subject Assignment</a>
                        <a href="<?php echo BASE_URL; ?>/academic-years" class="nav-link"><i class="fas fa-fw fa-calendar me-2"></i> Academic Years</a>
                        <a href="<?php echo BASE_URL; ?>/classes" class="nav-link"><i class="fas fa-fw fa-school me-2"></i> Classes</a>
                        <a href="<?php echo BASE_URL; ?>/subjects" class="nav-link"><i class="fas fa-fw fa-book me-2"></i> Subjects</a>
                        <a href="<?php echo BASE_URL; ?>/timetable" class="nav-link"><i class="fas fa-fw fa-table me-2"></i> Timetable Management</a>
                        <a href="<?php echo BASE_URL; ?>/assessment" class="nav-link"><i class="fas fa-fw fa-clipboard-list me-2"></i> Assessment</a>
                        <a href="<?php echo BASE_URL; ?>/academic/attendance" class="nav-link"><i class="fas fa-fw fa-clock me-2"></i> Attendance</a>
                        <a href="<?php echo BASE_URL; ?>/academic/comments" class="nav-link"><i class="fas fa-fw fa-comment-alt me-2"></i> Remarks</a>
                        <a href="<?php echo BASE_URL; ?>/finance" class="nav-link"><i class="fas fa-fw fa-file-invoice-dollar me-2"></i> Fee Management</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['role_name'] === 'Student'): ?>
                        <a href="<?php echo BASE_URL; ?>/reports/student/<?php echo $_SESSION['user_id']; ?>" class="nav-link"><i class="fas fa-fw fa-file-alt me-2"></i> My Report</a>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php if (in_array($_SESSION['role_name'], ['Super Admin', 'School Admin'])): ?>
                    <a href="<?php echo BASE_URL; ?>/students" class="nav-link"><i class="fas fa-fw fa-user-graduate me-2"></i> Student Management</a>
                <?php endif; ?>

                <?php if ($_SESSION['role_name'] === 'Super Admin'): ?>
                    <a href="<?php echo BASE_URL; ?>/settings" class="nav-link"><i class="fas fa-cog me-2"></i> Settings</a>
                <?php endif; ?>

                <a href="<?php echo BASE_URL; ?>/logout" class="nav-link"><i class="fas fa-fw fa-sign-out-alt me-2"></i> Logout</a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg navbar-light topbar mb-4 static-top shadow px-4">
                <button class="btn btn-link d-md-none rounded-circle mr-3" id="sidebarToggle">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Notification Bell -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            <!-- Counter - Alerts -->
                            <span class="badge bg-danger badge-counter" id="notification-count" style="display: none;">0</span>
                        </a>
                        <!-- Dropdown - Alerts -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="alertsDropdown" style="width: 300px;">
                            <h6 class="dropdown-header bg-primary text-white p-2">
                                Alerts Center
                            </h6>
                            <div id="notification-list" style="max-height: 300px; overflow-y: auto;">
                                <!-- Notifications will be loaded here -->
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">System</div>
                                        <span class="font-weight-bold">No new notifications</span>
                                    </div>
                                </a>
                            </div>
                            <a class="dropdown-item text-center small text-gray-500" href="#" onclick="markAllRead()">Mark all as read</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?> 
                                (<?php echo htmlspecialchars($_SESSION['role_name'] ?? 'Guest'); ?>)
                            </span>
                            <img class="img-profile rounded-circle" src="https://source.unsplash.com/QAB-WJcbgJk/60x60" style="height: 2rem; width: 2rem;">
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid px-4 py-4 fade-in">
                <!-- Toast Container -->
                <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11"></div>
                
                <!-- Flash Messages Data -->
                <div id="flash-messages-data" data-messages='<?php echo json_encode(\App\Helpers\Flash::get()); ?>'></div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // 1. Handle Flash Messages as Toasts
                        const flashData = document.getElementById('flash-messages-data');
                        if (flashData) {
                            const messages = JSON.parse(flashData.getAttribute('data-messages'));
                            if (messages) {
                                messages.forEach(msg => showToast(msg.message, msg.type));
                            }
                        }

                        // 2. Fetch Notifications
                        fetchNotifications();
                        setInterval(fetchNotifications, 60000); // Poll every minute
                    });

                    function showToast(message, type = 'info') {
                        const toastContainer = document.querySelector('.toast-container');
                        const bgClass = type === 'danger' ? 'bg-danger' : (type === 'success' ? 'bg-success' : (type === 'warning' ? 'bg-warning' : 'bg-info'));
                        const textClass = type === 'warning' ? 'text-dark' : 'text-white';
                        
                        const toastHtml = `
                            <div class="toast align-items-center ${textClass} ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="d-flex">
                                    <div class="toast-body">
                                        ${message}
                                    </div>
                                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                            </div>
                        `;
                        
                        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
                        const toastEl = toastContainer.lastElementChild;
                        const toast = new bootstrap.Toast(toastEl);
                        toast.show();
                    }

                    function fetchNotifications() {
                        fetch('<?php echo BASE_URL; ?>/notifications/latest')
                            .then(response => response.json())
                            .then(data => {
                                const list = document.getElementById('notification-list');
                                const countBadge = document.getElementById('notification-count');
                                
                                if (data.length > 0) {
                                    countBadge.innerText = data.length;
                                    countBadge.style.display = 'inline-block';
                                    
                                    list.innerHTML = '';
                                    data.forEach(notif => {
                                        const iconClass = notif.type === 'success' ? 'fa-check-circle text-success' : (notif.type === 'danger' ? 'fa-exclamation-circle text-danger' : 'fa-info-circle text-primary');
                                        
                                        list.innerHTML += `
                                            <a class="dropdown-item d-flex align-items-center" href="${notif.link || '#'}" onclick="markRead(${notif.id})">
                                                <div class="me-3">
                                                    <div class="icon-circle bg-light">
                                                        <i class="fas ${iconClass}"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="small text-gray-500">${new Date(notif.created_at).toLocaleDateString()}</div>
                                                    <span class="font-weight-bold">${notif.message}</span>
                                                </div>
                                            </a>
                                        `;
                                    });
                                } else {
                                    countBadge.style.display = 'none';
                                    list.innerHTML = '<div class="p-3 text-center text-muted">No new notifications</div>';
                                }
                            });
                    }

                    function markRead(id) {
                        const formData = new FormData();
                        formData.append('id', id);
                        fetch('<?php echo BASE_URL; ?>/notifications/mark-read', {
                            method: 'POST',
                            body: formData
                        }).then(() => fetchNotifications());
                    }
                    
                    function markAllRead() {
                        fetch('<?php echo BASE_URL; ?>/notifications/mark-all-read', {
                            method: 'POST'
                        }).then(() => fetchNotifications());
                    }
                </script>

