<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Core/CSRF.php';
require_once __DIR__ . '/../src/Helpers/Validator.php';
require_once __DIR__ . '/../src/Models/PasswordReset.php';
require_once __DIR__ . '/../src/Models/User.php';

use App\Core\CSRF;
use App\Helpers\Validator;
use App\Models\PasswordReset;
use App\Models\User;

// Start session for CSRF
session_start();

echo "1. Testing CSRF...\n";
$token = CSRF::generate();
if (CSRF::validate($token)) {
    echo "   [PASS] CSRF Token generated and validated.\n";
} else {
    echo "   [FAIL] CSRF Validation failed.\n";
}

if (!CSRF::validate('invalid_token')) {
    echo "   [PASS] Invalid CSRF Token rejected.\n";
} else {
    echo "   [FAIL] Invalid CSRF Token accepted.\n";
}

echo "\n2. Testing Validator...\n";
$validator = new Validator();
$data = ['email' => 'test@example.com', 'password' => '123'];
$rules = ['email' => 'required|email', 'password' => 'required|min:6'];

if (!$validator->validate($data, $rules)) {
    echo "   [PASS] Validation failed as expected (password too short).\n";
    print_r($validator->errors());
} else {
    echo "   [FAIL] Validation passed unexpectedly.\n";
}

$data['password'] = '123456';
if ($validator->validate($data, $rules)) {
    echo "   [PASS] Validation passed with correct data.\n";
} else {
    echo "   [FAIL] Validation failed with correct data.\n";
}

echo "\n3. Testing Password Reset...\n";
$resetModel = new PasswordReset();
$email = 'admin@school.com'; // Ensure this user exists or use a known one
// Create a dummy user if needed for FK constraints? 
// The password_resets table doesn't enforce FK on email usually, but let's check.
// My createTable SQL didn't add FK. So any email works for the model test.

$token = $resetModel->createToken($email);
if ($token) {
    echo "   [PASS] Reset token created: " . substr($token, 0, 10) . "...\n";
    
    $verifiedEmail = $resetModel->verifyToken($token);
    if ($verifiedEmail === $email) {
        echo "   [PASS] Token verified successfully.\n";
        
        $resetModel->deleteToken($email);
        if (!$resetModel->verifyToken($token)) {
            echo "   [PASS] Token deleted after use.\n";
        } else {
            echo "   [FAIL] Token still valid after delete.\n";
        }
    } else {
        echo "   [FAIL] Token verification failed.\n";
    }
} else {
    echo "   [FAIL] Token creation failed.\n";
}
