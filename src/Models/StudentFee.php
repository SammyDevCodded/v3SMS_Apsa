<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class StudentFee {
    private $conn;
    private $table = 'student_fees';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function assign($studentId, $feeStructureId, $amount) {
        // Check if already billed
        $check = "SELECT id FROM " . $this->table . " WHERE student_id = :sid AND fee_structure_id = :fid";
        $stmt = $this->conn->prepare($check);
        $stmt->bindParam(':sid', $studentId);
        $stmt->bindParam(':fid', $feeStructureId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) return false;

        $query = "INSERT INTO " . $this->table . " (student_id, fee_structure_id, amount_billed, academic_year_id, term_id) 
                  VALUES (:student_id, :fee_structure_id, :amount, :academic_year_id, :term_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':fee_structure_id', $feeStructureId);
        $stmt->bindParam(':amount', $amount);
        
        // Fetch year/term from fee structure if not passed (or pass them as args)
        // For better binding, we should fetch them from the fee structure to ensure consistency
        $fsQuery = "SELECT academic_year_id, term_id FROM fee_structures WHERE id = :fid";
        $fsStmt = $this->conn->prepare($fsQuery);
        $fsStmt->bindParam(':fid', $feeStructureId);
        $fsStmt->execute();
        $fsData = $fsStmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt->bindParam(':academic_year_id', $fsData['academic_year_id']);
        $stmt->bindParam(':term_id', $fsData['term_id']);
        return $stmt->execute();
    }

    public function getByStudent($studentId) {
        $query = "SELECT sf.*, fs.name as fee_name, fs.term_id 
                  FROM " . $this->table . " sf
                  JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                  WHERE sf.student_id = :student_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePayment($id, $amountPaid) {
        // Get current state
        $query = "SELECT amount_billed, amount_paid FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $fee = $stmt->fetch(PDO::FETCH_ASSOC);

        $newPaid = $fee['amount_paid'] + $amountPaid;
        $isFullyPaid = ($newPaid >= $fee['amount_billed']) ? 1 : 0;

        $update = "UPDATE " . $this->table . " SET amount_paid = :paid, is_fully_paid = :full WHERE id = :id";
        $stmt = $this->conn->prepare($update);
        $stmt->bindParam(':paid', $newPaid);
        $stmt->bindParam(':full', $isFullyPaid);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    public function getClassFinancials($classId, $academicYearId) {
        $query = "SELECT IFNULL(SUM(sf.amount_billed), 0) as total_billed, IFNULL(SUM(sf.amount_paid), 0) as total_paid
                  FROM " . $this->table . " sf
                  JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                  JOIN student_classes sc ON sf.student_id = sc.student_id
                  WHERE sc.class_id = :class_id 
                  AND sc.academic_year_id = :year_id
                  AND fs.academic_year_id = :year_id";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
