<?php
class Student {
    private $conn;
    private $table_name = "students";

    public $id;
    public $user_id;
    public $student_id;
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $gender;
    public $blood_group;
    public $address;
    public $city;
    public $state;
    public $postal_code;
    public $phone;
    public $emergency_contact;
    public $email;
    public $parent_id;
    public $admission_date;
    public $status;
    public $photo;
    public $medical_info;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all students
    public function getAll($limit = null, $offset = 0) {
        // Query without parents JOIN; provide NULL aliases for UI compatibility
        $query = "SELECT s.*, NULL as parent_first_name, NULL as parent_last_name 
                  FROM " . $this->table_name . " s 
                  ORDER BY s.first_name, s.last_name";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt;
    }

    // Get student by ID
    public function getById($id) {
        $query = "SELECT s.*, NULL as parent_first_name, NULL as parent_last_name 
                  FROM " . $this->table_name . " s 
                  WHERE s.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create student
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET student_id = :student_id,
                      first_name = :first_name,
                      last_name = :last_name,
                      date_of_birth = :date_of_birth,
                      gender = :gender,
                      blood_group = :blood_group,
                      address = :address,
                      city = :city,
                      state = :state,
                      postal_code = :postal_code,
                      phone = :phone,
                      emergency_contact = :emergency_contact,
                      email = :email,
                      parent_id = :parent_id,
                      admission_date = :admission_date,
                      status = :status,
                      medical_info = :medical_info";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':student_id', $this->student_id);
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':date_of_birth', $this->date_of_birth);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':blood_group', $this->blood_group);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':city', $this->city);
        $stmt->bindParam(':state', $this->state);
        $stmt->bindParam(':postal_code', $this->postal_code);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':emergency_contact', $this->emergency_contact);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':parent_id', $this->parent_id);
        $stmt->bindParam(':admission_date', $this->admission_date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':medical_info', $this->medical_info);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update student
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET first_name = :first_name,
                      last_name = :last_name,
                      date_of_birth = :date_of_birth,
                      gender = :gender,
                      blood_group = :blood_group,
                      address = :address,
                      city = :city,
                      state = :state,
                      postal_code = :postal_code,
                      phone = :phone,
                      emergency_contact = :emergency_contact,
                      email = :email,
                      parent_id = :parent_id,
                      status = :status,
                      medical_info = :medical_info
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':date_of_birth', $this->date_of_birth);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':blood_group', $this->blood_group);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':city', $this->city);
        $stmt->bindParam(':state', $this->state);
        $stmt->bindParam(':postal_code', $this->postal_code);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':emergency_contact', $this->emergency_contact);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':parent_id', $this->parent_id);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':medical_info', $this->medical_info);
        $stmt->bindParam(':id', $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete student
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Count total students
    public function count() {
        // Check if status column exists
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = 'active'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (PDOException $e) {
            // Fallback if status column doesn't exist
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        }
    }

    // Search students
    public function search($keyword) {
        $query = "SELECT s.*, NULL as parent_first_name, NULL as parent_last_name 
                  FROM " . $this->table_name . " s 
                  WHERE (s.first_name LIKE :keyword 
                         OR s.last_name LIKE :keyword 
                         OR s.student_id LIKE :keyword 
                         OR s.email LIKE :keyword)
                  ORDER BY s.first_name, s.last_name";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>
