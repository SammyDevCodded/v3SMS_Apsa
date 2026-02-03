<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/StaffProfile.php';

use App\Models\StaffProfile;

$model = new StaffProfile();
$teachers = $model->getTeachingStaff();

echo "<h1>Teachers Debug</h1>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>User ID</th><th>First Name</th><th>Last Name</th></tr>";
foreach ($teachers as $teacher) {
    echo "<tr>";
    echo "<td>" . ($teacher['id'] ?? 'N/A') . "</td>";
    echo "<td>" . ($teacher['user_id'] ?? 'NULL') . "</td>";
    echo "<td>" . ($teacher['first_name'] ?? 'N/A') . "</td>";
    echo "<td>" . ($teacher['last_name'] ?? 'N/A') . "</td>";
    echo "</tr>";
}
echo "</table>";
