<?php
class Attendance {
    private $conn;
    private $table_name = "attendance";

    public $id;
    public $student_id;
    public $class_id;
    public $date;
    public $status;
    public $remarks;
    public $marked_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function markAttendance($attendanceData) {
        try {
            $this->conn->beginTransaction();
            
            foreach ($attendanceData as $data) {
                $query = "INSERT INTO " . $this->table_name . " 
                          (student_id, class_id, date, status, remarks, marked_by) 
                          VALUES (:student_id, :class_id, :date, :status, :remarks, :marked_by)
                          ON DUPLICATE KEY UPDATE 
                          status = :status, remarks = :remarks, marked_by = :marked_by";
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute($data);
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getByClassAndDate($class_id, $date) {
        $query = "SELECT a.*, s.first_name, s.last_name, s.student_id 
                  FROM " . $this->table_name . " a
                  JOIN students s ON a.student_id = s.id
                  WHERE a.class_id = :class_id AND a.date = :date
                  ORDER BY s.first_name, s.last_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $class_id);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        
        return $stmt;
    }

    public function getStudentAttendance($student_id, $start_date, $end_date) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE student_id = :student_id 
                  AND date BETWEEN :start_date AND :end_date
                  ORDER BY date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
        
        return $stmt;
    }

    public function getAttendanceStats($student_id, $start_date = null, $end_date = null) {
        $query = "SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days
                  FROM " . $this->table_name . " 
                  WHERE student_id = :student_id";
        
        if ($start_date && $end_date) {
            $query .= " AND date BETWEEN :start_date AND :end_date";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        
        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        }
        
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
