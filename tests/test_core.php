<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Core/Auth.php';

use App\Config\Database;
use App\Models\User;
use App\Core\Auth;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "1. Testing Database Connection...\n";
$db = new Database();
$conn = $db->connect();
if ($conn) {
    echo "   [PASS] Connected to database.\n";
} else {
    echo "   [FAIL] Could not connect.\n";
    exit;
}

echo "\n2. Testing User Lookup (Seed Data)...\n";
// Assuming 'admin' user exists from seed, if not we might fail.
// Let's try to find a user.
$userModel = new User();
// We don't know the seed data exactly, but let's try to find any user or just check if table exists.
$stmt = $conn->query("SELECT count(*) FROM users");
$count = $stmt->fetchColumn();
echo "   Found $count users in database.\n";

if ($count > 0) {
    $stmt = $conn->query("SELECT username FROM users LIMIT 1");
    $username = $stmt->fetchColumn();
    echo "   Testing findByUsername for '$username'...\n";
    
    $user = $userModel->findByUsername($username);
    if ($user) {
        echo "   [PASS] User found: " . $user['username'] . " (Role: " . ($user['role_name'] ?? 'N/A') . ")\n";
        
        echo "\n3. Testing Auth Login...\n";
        // Mock session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        Auth::login($user);
        
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']) {
            echo "   [PASS] Session set correctly.\n";
            echo "   User ID: " . $_SESSION['user_id'] . "\n";
            echo "   Role Name: " . $_SESSION['role_name'] . "\n";
        } else {
            echo "   [FAIL] Session not set.\n";
        }
        
        echo "\n4. Testing Auth Logout...\n";
        Auth::logout();
        if (empty($_SESSION)) {
            echo "   [PASS] Session cleared.\n";
        } else {
            echo "   [FAIL] Session not cleared.\n";
        }
        
    } else {
        echo "   [FAIL] findByUsername returned null.\n";
    }
} else {
    echo "   [WARN] No users in database to test Auth.\n";
}
