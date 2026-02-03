<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/SchoolClass.php';

use App\Models\SchoolClass;

$model = new SchoolClass();
$classes = $model->getAll();

echo "<h1>Classes Debug</h1>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Teacher ID</th><th>Teacher First Name</th><th>Teacher Last Name</th></tr>";
foreach ($classes as $class) {
    echo "<tr>";
    echo "<td>" . $class['id'] . "</td>";
    echo "<td>" . $class['name'] . "</td>";
    echo "<td>" . $class['class_teacher_id'] . "</td>";
    echo "<td>" . $class['teacher_first_name'] . "</td>";
    echo "<td>" . $class['teacher_last_name'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Also check raw join for one class if possible
echo "<h2>Raw Join Test</h2>";
$db = new \App\Config\Database();
$conn = $db->connect();
$query = "SELECT c.id, c.name, c.class_teacher_id, 
                 u.first_name as user_fname, 
                 sp.first_name as staff_fname 
          FROM classes c
          LEFT JOIN users u ON c.class_teacher_id = u.id
          LEFT JOIN staff_profiles sp ON c.class_teacher_id = sp.user_id";
$stmt = $conn->prepare($query);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1'>";
echo "<tr><th>Class ID</th><th>Name</th><th>Teacher ID</th><th>User First Name</th><th>Staff First Name</th></tr>";
foreach ($results as $row) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['class_teacher_id'] . "</td>";
    echo "<td>" . $row['user_fname'] . "</td>";
    echo "<td>" . $row['staff_fname'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Staff Profiles Dump</h2>";
$query = "SELECT * FROM staff_profiles";
$stmt = $conn->prepare($query);
$stmt->execute();
$staff = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>User ID</th><th>First Name</th><th>Last Name</th><th>Staff Type</th></tr>";
foreach ($staff as $s) {
    echo "<tr>";
    echo "<td>" . $s['id'] . "</td>";
    echo "<td>" . $s['user_id'] . "</td>";
    echo "<td>" . $s['first_name'] . "</td>";
    echo "<td>" . $s['last_name'] . "</td>";
    echo "<td>" . $s['staff_type'] . "</td>";
    echo "</tr>";
}
echo "</table>";
