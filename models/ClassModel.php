<?php
class ClassModel {
    private $conn;
    private $table_name = "classes";

    public $id;
    public $class_name;
    public $grade_level;
    public $section;
    public $class_teacher_id;
    public $academic_year_id;
    public $room_number;
    public $capacity;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        try {
            // Try with class_teacher_id and status
            $query = "SELECT c.*, 
                             CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                             NULL as year_name,
                             (SELECT COUNT(*) FROM class_students cs WHERE cs.class_id = c.id AND cs.status = 'active') as student_count
                      FROM " . $this->table_name . " c
                      LEFT JOIN teachers t ON c.class_teacher_id = t.id
                      ORDER BY c.grade_level, c.class_name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            try {
                // Fallback without class_teacher_id
                $query = "SELECT c.*, 
                                 NULL as teacher_name,
                                 NULL as year_name,
                                 (SELECT COUNT(*) FROM class_students cs WHERE cs.class_id = c.id AND cs.status = 'active') as student_count
                          FROM " . $this->table_name . " c
                          ORDER BY c.grade_level, c.class_name";
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute();
                return $stmt;
            } catch (PDOException $e2) {
                // Final fallback without status column
                $query = "SELECT c.*, 
                                 NULL as teacher_name,
                                 NULL as year_name,
                                 (SELECT COUNT(*) FROM class_students cs WHERE cs.class_id = c.id) as student_count
                          FROM " . $this->table_name . " c
                          ORDER BY c.grade_level, c.class_name";
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute();
                return $stmt;
            }
        }
    }

    public function getById($id) {
        try {
            $query = "SELECT c.*, 
                             CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                             NULL as year_name
                      FROM " . $this->table_name . " c
                      LEFT JOIN teachers t ON c.class_teacher_id = t.id
                      WHERE c.id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Fallback without class_teacher_id
            $query = "SELECT c.*, 
                             NULL as teacher_name,
                             NULL as year_name
                      FROM " . $this->table_name . " c
                      WHERE c.id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    public function getStudents($class_id) {
        try {
            $query = "SELECT s.*, cs.roll_number, cs.enrollment_date
                      FROM class_students cs
                      JOIN students s ON cs.student_id = s.id
                      WHERE cs.class_id = :class_id AND cs.status = 'active'
                      ORDER BY cs.roll_number, s.first_name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':class_id', $class_id);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            // Fallback without status column
            $query = "SELECT s.*, cs.roll_number, cs.enrollment_date
                      FROM class_students cs
                      JOIN students s ON cs.student_id = s.id
                      WHERE cs.class_id = :class_id
                      ORDER BY cs.roll_number, s.first_name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':class_id', $class_id);
            $stmt->execute();
            return $stmt;
        }
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET class_name = :class_name,
                      grade_level = :grade_level,
                      section = :section,
                      class_teacher_id = :class_teacher_id,
                      academic_year_id = :academic_year_id,
                      room_number = :room_number,
                      capacity = :capacity";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':class_name', $this->class_name);
        $stmt->bindParam(':grade_level', $this->grade_level);
        $stmt->bindParam(':section', $this->section);
        $stmt->bindParam(':class_teacher_id', $this->class_teacher_id);
        $stmt->bindParam(':academic_year_id', $this->academic_year_id);
        $stmt->bindParam(':room_number', $this->room_number);
        $stmt->bindParam(':capacity', $this->capacity);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET class_name = :class_name,
                      grade_level = :grade_level,
                      section = :section,
                      class_teacher_id = :class_teacher_id,
                      academic_year_id = :academic_year_id,
                      room_number = :room_number,
                      capacity = :capacity
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':class_name', $this->class_name);
        $stmt->bindParam(':grade_level', $this->grade_level);
        $stmt->bindParam(':section', $this->section);
        $stmt->bindParam(':class_teacher_id', $this->class_teacher_id);
        $stmt->bindParam(':academic_year_id', $this->academic_year_id);
        $stmt->bindParam(':room_number', $this->room_number);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
