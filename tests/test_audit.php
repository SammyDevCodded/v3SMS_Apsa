<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/AuditLog.php';
require_once __DIR__ . '/../src/Models/AcademicYear.php';

use App\Models\AuditLog;
use App\Models\AcademicYear;

echo "1. Testing Audit Log...\n";
$audit = new AuditLog();
// Simulate a log
if ($audit->log(1, 'Test Action', 'Testing audit log')) {
    echo "   [PASS] Log entry created.\n";
} else {
    echo "   [FAIL] Log entry creation failed.\n";
}

$logs = $audit->getAll();
if (count($logs) > 0 && $logs[0]['action'] === 'Test Action') {
    echo "   [PASS] Log retrieval successful.\n";
} else {
    echo "   [FAIL] Log retrieval failed.\n";
}

echo "\n2. Testing Archive...\n";
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();

if ($activeYear) {
    echo "   Active Year: " . $activeYear['name'] . "\n";
    
    // Archive it
    if ($yearModel->archive($activeYear['id'])) {
        echo "   [PASS] Year archived (deactivated).\n";
        
        $check = $yearModel->getActive();
        if (!$check) {
            echo "   [PASS] No active year found (confirmed archived).\n";
        } else {
            echo "   [FAIL] Active year still exists: " . $check['name'] . "\n";
        }
        
        // Restore for other tests? Or leave it. 
        // Let's restore it to be nice for manual testing
        $yearModel->setActive($activeYear['id']);
        echo "   [INFO] Restored active year for subsequent tests.\n";
    } else {
        echo "   [FAIL] Archive failed.\n";
    }
} else {
    echo "   [INFO] No active year to test archive.\n";
}
