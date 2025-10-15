<?php
class Teacher {
    private $conn;
    private $table_name = "teachers";

    public $id;
    public $user_id;
    public $teacher_id;
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $gender;
    public $phone;
    public $email;
    public $address;
    public $qualification;
    public $specialization;
    public $hire_date;
    public $salary;
    public $status;
    public $photo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY first_name, last_name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET teacher_id = :teacher_id,
                      first_name = :first_name,
                      last_name = :last_name,
                      date_of_birth = :date_of_birth,
                      gender = :gender,
                      phone = :phone,
                      email = :email,
                      address = :address,
                      qualification = :qualification,
                      specialization = :specialization,
                      hire_date = :hire_date,
                      salary = :salary,
                      status = :status";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':teacher_id', $this->teacher_id);
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':date_of_birth', $this->date_of_birth);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':qualification', $this->qualification);
        $stmt->bindParam(':specialization', $this->specialization);
        $stmt->bindParam(':hire_date', $this->hire_date);
        $stmt->bindParam(':salary', $this->salary);
        $stmt->bindParam(':status', $this->status);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET first_name = :first_name,
                      last_name = :last_name,
                      date_of_birth = :date_of_birth,
                      gender = :gender,
                      phone = :phone,
                      email = :email,
                      address = :address,
                      qualification = :qualification,
                      specialization = :specialization,
                      salary = :salary,
                      status = :status
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':date_of_birth', $this->date_of_birth);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':qualification', $this->qualification);
        $stmt->bindParam(':specialization', $this->specialization);
        $stmt->bindParam(':salary', $this->salary);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function count() {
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
}
?>
