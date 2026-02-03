<?php
session_start();
require_once __DIR__ . '/src/Helpers/Flash.php';

use App\Helpers\Flash;

// Set a test message
Flash::set("Test Success Message", "success");
Flash::set("Test Error Message", "danger");

// Display messages
echo "Testing Flash::display()...\n";
Flash::display();
echo "\nDone.\n";
