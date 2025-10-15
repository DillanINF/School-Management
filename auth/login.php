<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT id, email, password, role FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            if ($row['role'] === 'admin') {
                header("Location: ../dashboard.php");
                exit();
            } else {
                header("Location: ../index.php?error=notadmin");
                exit();
            }
        } else {
            header("Location: ../index.php?error=invalid");
            exit();
        }
    } else {
        header("Location: ../index.php?error=invalid");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?> 