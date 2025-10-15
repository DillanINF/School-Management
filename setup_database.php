<?php
/**
 * AUTO SETUP DATABASE - Jalankan sekali untuk membuat semua tabel
 * Akses: http://localhost/native/setup_database.php
 */

// Cek apakah sudah di-setup (untuk keamanan)
$setup_done_file = __DIR__ . '/setup_done.txt';
if (file_exists($setup_done_file)) {
    die('Setup sudah selesai! Hapus file "setup_done.txt" jika ingin setup ulang.');
}

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<html><head><title>Setup Database</title><style>
body { font-family: Arial; padding: 20px; background: #f5f5f5; }
.success { color: green; padding: 10px; background: #d4edda; margin: 5px 0; border-radius: 5px; }
.error { color: red; padding: 10px; background: #f8d7da; margin: 5px 0; border-radius: 5px; }
.info { color: blue; padding: 10px; background: #d1ecf1; margin: 5px 0; border-radius: 5px; }
h1 { color: #333; }
</style></head><body>";
echo "<h1>🚀 Setup Database School Management System</h1>";

$errors = [];
$success = [];

try {
    // 1. Cek dan buat tabel USERS
    echo "<div class='info'>Mengecek tabel users...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `email` varchar(255) NOT NULL,
        `password` varchar(255) NOT NULL,
        `role` enum('admin','teacher','student','parent','staff') NOT NULL,
        `is_active` tinyint(1) DEFAULT 1,
        `last_login` datetime DEFAULT NULL,
        `profile_image` varchar(255) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `email` (`email`),
        KEY `role` (`role`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel users OK";

    // 2. Tabel STUDENTS
    echo "<div class='info'>Mengecek tabel students...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `students` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `student_id` varchar(50) DEFAULT NULL,
        `first_name` varchar(100) NOT NULL,
        `last_name` varchar(100) NOT NULL,
        `date_of_birth` date DEFAULT NULL,
        `gender` enum('male','female','other') DEFAULT NULL,
        `blood_group` varchar(10) DEFAULT NULL,
        `address` text DEFAULT NULL,
        `city` varchar(100) DEFAULT NULL,
        `state` varchar(100) DEFAULT NULL,
        `postal_code` varchar(20) DEFAULT NULL,
        `phone` varchar(20) DEFAULT NULL,
        `emergency_contact` varchar(20) DEFAULT NULL,
        `email` varchar(255) DEFAULT NULL,
        `parent_id` int(11) DEFAULT NULL,
        `admission_date` date DEFAULT NULL,
        `status` enum('active','inactive','graduated','transferred') DEFAULT 'active',
        `photo` varchar(255) DEFAULT NULL,
        `medical_info` text DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel students OK";

    // 3. Tabel TEACHERS
    echo "<div class='info'>Mengecek tabel teachers...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `teachers` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `teacher_id` varchar(50) DEFAULT NULL,
        `first_name` varchar(100) NOT NULL,
        `last_name` varchar(100) NOT NULL,
        `date_of_birth` date DEFAULT NULL,
        `gender` enum('male','female','other') DEFAULT NULL,
        `phone` varchar(20) DEFAULT NULL,
        `email` varchar(255) DEFAULT NULL,
        `address` text DEFAULT NULL,
        `qualification` varchar(255) DEFAULT NULL,
        `specialization` varchar(255) DEFAULT NULL,
        `hire_date` date DEFAULT NULL,
        `salary` decimal(10,2) DEFAULT NULL,
        `status` enum('active','inactive','on_leave') DEFAULT 'active',
        `photo` varchar(255) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel teachers OK";

    // 4. Tabel PARENTS
    echo "<div class='info'>Mengecek tabel parents...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `parents` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `first_name` varchar(100) NOT NULL,
        `last_name` varchar(100) NOT NULL,
        `relationship` enum('father','mother','guardian') NOT NULL,
        `phone` varchar(20) DEFAULT NULL,
        `email` varchar(255) DEFAULT NULL,
        `occupation` varchar(100) DEFAULT NULL,
        `address` text DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel parents OK";

    // 5. Tabel CLASSES
    echo "<div class='info'>Mengecek tabel classes...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `classes` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `class_name` varchar(100) NOT NULL,
        `grade_level` varchar(20) NOT NULL,
        `section` varchar(10) DEFAULT NULL,
        `class_teacher_id` int(11) DEFAULT NULL,
        `academic_year_id` int(11) DEFAULT NULL,
        `room_number` varchar(20) DEFAULT NULL,
        `capacity` int(11) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel classes OK";

    // 6. Tabel CLASS_STUDENTS
    echo "<div class='info'>Mengecek tabel class_students...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `class_students` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `class_id` int(11) NOT NULL,
        `student_id` int(11) NOT NULL,
        `roll_number` varchar(20) DEFAULT NULL,
        `enrollment_date` date NOT NULL,
        `status` enum('active','completed','dropped') DEFAULT 'active',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel class_students OK";

    // 7. Tabel SUBJECTS
    echo "<div class='info'>Mengecek tabel subjects...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `subjects` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `subject_code` varchar(20) NOT NULL,
        `subject_name` varchar(100) NOT NULL,
        `description` text DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel subjects OK";

    // 8. Tabel ATTENDANCE
    echo "<div class='info'>Mengecek tabel attendance...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `attendance` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `student_id` int(11) NOT NULL,
        `class_id` int(11) NOT NULL,
        `date` date NOT NULL,
        `status` enum('present','absent','late','half_day','excused') NOT NULL,
        `remarks` text DEFAULT NULL,
        `marked_by` int(11) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel attendance OK";

    // 9. Tabel ACADEMIC_YEARS
    echo "<div class='info'>Mengecek tabel academic_years...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `academic_years` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `year_name` varchar(50) NOT NULL,
        `start_date` date NOT NULL,
        `end_date` date NOT NULL,
        `is_active` tinyint(1) DEFAULT 0,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel academic_years OK";

    // 10. Tabel FEE_TYPES
    echo "<div class='info'>Mengecek tabel fee_types...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `fee_types` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `fee_name` varchar(100) NOT NULL,
        `description` text DEFAULT NULL,
        `amount` decimal(10,2) NOT NULL,
        `is_recurring` tinyint(1) DEFAULT 0,
        `frequency` enum('monthly','quarterly','half_yearly','yearly','one_time') DEFAULT 'monthly',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel fee_types OK";

    // 11. Tabel FEE_ASSIGNMENTS
    echo "<div class='info'>Mengecek tabel fee_assignments...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `fee_assignments` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `student_id` int(11) NOT NULL,
        `fee_type_id` int(11) NOT NULL,
        `amount` decimal(10,2) NOT NULL,
        `due_date` date NOT NULL,
        `academic_year_id` int(11) DEFAULT NULL,
        `status` enum('pending','paid','overdue','waived') DEFAULT 'pending',
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel fee_assignments OK";

    // 12. Tabel FEE_PAYMENTS
    echo "<div class='info'>Mengecek tabel fee_payments...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `fee_payments` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `fee_assignment_id` int(11) NOT NULL,
        `amount_paid` decimal(10,2) NOT NULL,
        `payment_date` date NOT NULL,
        `payment_method` enum('cash','card','bank_transfer','cheque','online') NOT NULL,
        `transaction_id` varchar(100) DEFAULT NULL,
        `receipt_number` varchar(50) NOT NULL,
        `remarks` text DEFAULT NULL,
        `collected_by` int(11) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel fee_payments OK";

    // 13. Tabel ANNOUNCEMENTS
    echo "<div class='info'>Mengecek tabel announcements...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `announcements` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `title` varchar(255) NOT NULL,
        `content` text NOT NULL,
        `announcement_type` enum('general','urgent','academic','administrative') DEFAULT 'general',
        `target_audience` enum('all','students','teachers','parents','staff') DEFAULT 'all',
        `is_active` tinyint(1) DEFAULT 1,
        `created_by` int(11) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel announcements OK";

    // 14. Tabel EVENTS
    echo "<div class='info'>Mengecek tabel events...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `events` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `title` varchar(255) NOT NULL,
        `description` text DEFAULT NULL,
        `event_date` date NOT NULL,
        `start_time` time DEFAULT NULL,
        `end_time` time DEFAULT NULL,
        `location` varchar(255) DEFAULT NULL,
        `event_type` enum('academic','cultural','sports','holiday','meeting','other') DEFAULT 'other',
        `target_audience` enum('all','students','teachers','parents','staff') DEFAULT 'all',
        `created_by` int(11) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel events OK";

    // 15. Tabel BOOKS
    echo "<div class='info'>Mengecek tabel books...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `books` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `isbn` varchar(20) DEFAULT NULL,
        `title` varchar(255) NOT NULL,
        `author` varchar(255) NOT NULL,
        `publisher` varchar(255) DEFAULT NULL,
        `category` varchar(100) DEFAULT NULL,
        `quantity` int(11) DEFAULT 1,
        `available_quantity` int(11) DEFAULT 1,
        `rack_number` varchar(20) DEFAULT NULL,
        `price` decimal(10,2) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel books OK";

    // 16. Tabel BOOK_ISSUES
    echo "<div class='info'>Mengecek tabel book_issues...</div>";
    $db->exec("CREATE TABLE IF NOT EXISTS `book_issues` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `book_id` int(11) NOT NULL,
        `student_id` int(11) DEFAULT NULL,
        `teacher_id` int(11) DEFAULT NULL,
        `issue_date` date NOT NULL,
        `due_date` date NOT NULL,
        `return_date` date DEFAULT NULL,
        `status` enum('issued','returned','overdue','lost') DEFAULT 'issued',
        `fine_amount` decimal(10,2) DEFAULT 0.00,
        `remarks` text DEFAULT NULL,
        `issued_by` int(11) DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "✅ Tabel book_issues OK";

    // Insert default admin if not exists
    echo "<div class='info'>Mengecek user admin...</div>";
    $check = $db->query("SELECT COUNT(*) as cnt FROM users WHERE email = 'admin@school.com'");
    $row = $check->fetch(PDO::FETCH_ASSOC);
    if ($row['cnt'] == 0) {
        $db->exec("INSERT INTO users (email, password, role) VALUES ('admin@school.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')");
        $success[] = "✅ User admin@school.com dibuat (password: admin123)";
    } else {
        $success[] = "✅ User admin sudah ada";
    }

    // Insert academic year if not exists
    echo "<div class='info'>Mengecek academic year...</div>";
    $check = $db->query("SELECT COUNT(*) as cnt FROM academic_years");
    $row = $check->fetch(PDO::FETCH_ASSOC);
    if ($row['cnt'] == 0) {
        $db->exec("INSERT INTO academic_years (year_name, start_date, end_date, is_active) VALUES ('2024-2025', '2024-04-01', '2025-03-31', 1)");
        $success[] = "✅ Academic year 2024-2025 dibuat";
    } else {
        $success[] = "✅ Academic year sudah ada";
    }

    // Insert sample subjects
    echo "<div class='info'>Mengecek subjects...</div>";
    $check = $db->query("SELECT COUNT(*) as cnt FROM subjects");
    $row = $check->fetch(PDO::FETCH_ASSOC);
    if ($row['cnt'] == 0) {
        $db->exec("INSERT INTO subjects (subject_code, subject_name, description) VALUES 
            ('MATH101', 'Mathematics', 'Core Mathematics'),
            ('ENG101', 'English', 'English Language'),
            ('SCI101', 'Science', 'General Science'),
            ('HIST101', 'History', 'World History')");
        $success[] = "✅ Sample subjects dibuat";
    } else {
        $success[] = "✅ Subjects sudah ada";
    }

    // Buat file penanda setup sudah selesai
    file_put_contents($setup_done_file, date('Y-m-d H:i:s'));

    echo "<h2 style='color: green;'>✅ SETUP BERHASIL!</h2>";
    foreach ($success as $msg) {
        echo "<div class='success'>$msg</div>";
    }

    echo "<div class='info'><strong>Login Credentials:</strong><br>
    Email: admin@school.com<br>
    Password: admin123</div>";

    echo "<div class='info'><a href='index.php' style='background: #4F46E5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;'>🚀 GO TO LOGIN PAGE</a></div>";

} catch (Exception $e) {
    echo "<div class='error'>❌ ERROR: " . $e->getMessage() . "</div>";
}

echo "</body></html>";
?>
