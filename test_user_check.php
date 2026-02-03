<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/User.php';

use App\Models\User;

$userModel = new User();

$username = 'nonexistent_user_' . time();
$email = 'nonexistent_' . time() . '@example.com';

echo "Testing with Username: $username\n";
echo "Testing with Email: $email\n";

$userByUsername = $userModel->findByUsername($username);
echo "findByUsername result: ";
var_dump($userByUsername);

$userByEmail = $userModel->findByEmail($email);
echo "findByEmail result: ";
var_dump($userByEmail);

if ($userByUsername || $userByEmail) {
    echo "FAIL: User found (should not exist)\n";
} else {
    echo "PASS: User not found (as expected)\n";
}

// Test with existing user if possible (assuming admin exists)
$existingUser = 'admin'; // Adjust if known
$userByUsernameExisting = $userModel->findByUsername($existingUser);
echo "Testing with existing username '$existingUser': ";
var_dump($userByUsernameExisting ? "Found" : "Not Found");
