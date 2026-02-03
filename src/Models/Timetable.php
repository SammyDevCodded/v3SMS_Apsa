<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Timetable {
    private $conn;
    private $table = 'timetable_entries';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($data) {
        // Conflict Check
        if ($this->checkConflict($data['teacher_id'], $data['class_id'], $data['day_of_week'], $data['start_time'], $data['end_time'], $data['academic_year_id'], $data['term_id'])) {
            return false; // Conflict detected
        }

        $query = "INSERT INTO " . $this->table . " 
                  (academic_year_id, term_id, class_id, subject_id, teacher_id, day_of_week, start_time, end_time, room) 
                  VALUES (:academic_year_id, :term_id, :class_id, :subject_id, :teacher_id, :day_of_week, :start_time, :end_time, :room)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':class_id', $data['class_id']);
        $stmt->bindParam(':subject_id', $data['subject_id']);
        $stmt->bindParam(':teacher_id', $data['teacher_id']);
        $stmt->bindParam(':day_of_week', $data['day_of_week']);
        $stmt->bindParam(':start_time', $data['start_time']);
        $stmt->bindParam(':end_time', $data['end_time']);
        $stmt->bindParam(':room', $data['room']);
        
        return $stmt->execute();
    }

    public function checkConflict($teacherId, $classId, $day, $start, $end, $yearId, $termId) {
        // 1. Teacher Conflict: Is teacher busy?
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE teacher_id = :teacher_id 
                  AND day_of_week = :day 
                  AND academic_year_id = :year_id 
                  AND term_id = :term_id
                  AND (
                      (start_time <= :start AND end_time > :start) OR 
                      (start_time < :end AND end_time >= :end) OR
                      (start_time >= :start AND end_time <= :end)
                  )";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':teacher_id', $teacherId);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->bindParam(':start', $start);
        $stmt->bindParam(':end', $end);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) return true;

        // 2. Class Conflict: Is class busy?
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE class_id = :class_id 
                  AND day_of_week = :day 
                  AND academic_year_id = :year_id 
                  AND term_id = :term_id
                  AND (
                      (start_time <= :start AND end_time > :start) OR 
                      (start_time < :end AND end_time >= :end) OR
                      (start_time >= :start AND end_time <= :end)
                  )";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->bindParam(':start', $start);
        $stmt->bindParam(':end', $end);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    public function getByClass($classId, $yearId, $termId) {
        $query = "SELECT t.*, s.name as subject_name, sp.first_name, sp.last_name 
                  FROM " . $this->table . " t
                  JOIN subjects s ON t.subject_id = s.id
                  JOIN staff_profiles sp ON t.teacher_id = sp.id
                  WHERE t.class_id = :class_id 
                  AND t.academic_year_id = :year_id 
                  AND t.term_id = :term_id
                  ORDER BY FIELD(t.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), t.start_time";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByTeacher($teacherId, $yearId, $termId) {
        $query = "SELECT t.*, s.name as subject_name, c.name as class_name 
                  FROM " . $this->table . " t
                  JOIN subjects s ON t.subject_id = s.id
                  JOIN classes c ON t.class_id = c.id
                  WHERE t.teacher_id = :teacher_id 
                  AND t.academic_year_id = :year_id 
                  AND t.term_id = :term_id
                  ORDER BY FIELD(t.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), t.start_time";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':teacher_id', $teacherId);
        $stmt->bindParam(':year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
