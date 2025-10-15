<?php
/**
 * AUTO CREATE MISSING FILES
 * Akses: http://localhost/native/create_missing_files.php
 */

echo "<html><head><title>Create Missing Files</title><style>
body { font-family: Arial; padding: 20px; background: #f5f5f5; }
.success { color: green; padding: 5px; background: #e6ffe6; margin: 2px 0; }
.error { color: red; padding: 5px; background: #ffe6e6; margin: 2px 0; }
.info { color: blue; padding: 5px; background: #e6f3ff; margin: 2px 0; }
h1 { color: #333; }
.btn { display: inline-block; padding: 10px 20px; background: #4F46E5; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
</style></head><body>";

echo "<h1>🔧 Auto Create Missing Files</h1>";

$base_path = __DIR__;
$created = [];
$errors = [];

// Template untuk halaman umum
function getPageTemplate($title, $module, $description) {
    return "<?php
session_start();
if (!isset(\$_SESSION['user_id'])) {
    header(\"Location: /native/index.php\");
    exit();
}

\$page_title = '$title - School Management System';
include '../includes/header.php';
?>

<div class=\"flex h-screen overflow-hidden\">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class=\"flex-1 overflow-x-hidden overflow-y-auto ml-64\">
        <header class=\"bg-white shadow-sm\">
            <div class=\"flex items-center justify-between px-6 py-4\">
                <div>
                    <h2 class=\"text-2xl font-bold text-gray-800\">$title</h2>
                    <p class=\"text-sm text-gray-600\">$description</p>
                </div>
            </div>
        </header>

        <main class=\"p-6\">
            <div class=\"bg-white rounded-lg shadow-lg p-6\">
                <div class=\"text-center py-12\">
                    <i class=\"fas fa-tools text-6xl text-gray-400 mb-4\"></i>
                    <h3 class=\"text-xl font-semibold text-gray-700 mb-2\">Page Under Construction</h3>
                    <p class=\"text-gray-600\">This $module page is being developed.</p>
                    <a href=\"/native/dashboard.php\" class=\"inline-block mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700\">
                        <i class=\"fas fa-home mr-2\"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>";
}

// Daftar file yang perlu dibuat dengan metadata
$files_to_create = [
    // Students
    ['path' => 'students/admission.php', 'title' => 'Student Admissions', 'module' => 'admissions', 'desc' => 'Manage student admission process'],
    ['path' => 'students/promotion.php', 'title' => 'Student Promotion', 'module' => 'promotion', 'desc' => 'Promote students to next grade'],
    ['path' => 'students/view.php', 'title' => 'View Student', 'module' => 'student details', 'desc' => 'View student information'],
    ['path' => 'students/edit.php', 'title' => 'Edit Student', 'module' => 'student edit', 'desc' => 'Edit student information'],
    ['path' => 'students/delete.php', 'title' => 'Delete Student', 'module' => 'student delete', 'desc' => 'Delete student record'],
    
    // Teachers
    ['path' => 'teachers/add.php', 'title' => 'Add Teacher', 'module' => 'teacher', 'desc' => 'Add new teacher to the system'],
    ['path' => 'teachers/view.php', 'title' => 'View Teacher', 'module' => 'teacher details', 'desc' => 'View teacher information'],
    ['path' => 'teachers/edit.php', 'title' => 'Edit Teacher', 'module' => 'teacher edit', 'desc' => 'Edit teacher information'],
    
    // Classes
    ['path' => 'classes/add.php', 'title' => 'Add Class', 'module' => 'class', 'desc' => 'Create new class'],
    ['path' => 'classes/subjects.php', 'title' => 'Manage Subjects', 'module' => 'subjects', 'desc' => 'Manage school subjects'],
    ['path' => 'classes/assign.php', 'title' => 'Assign Students', 'module' => 'student assignment', 'desc' => 'Assign students to classes'],
    ['path' => 'classes/view.php', 'title' => 'View Class', 'module' => 'class details', 'desc' => 'View class information'],
    
    // Attendance
    ['path' => 'attendance/view.php', 'title' => 'View Attendance', 'module' => 'attendance', 'desc' => 'View attendance records'],
    ['path' => 'attendance/report.php', 'title' => 'Attendance Reports', 'module' => 'attendance reports', 'desc' => 'Generate attendance reports'],
    
    // Exams
    ['path' => 'exams/list.php', 'title' => 'All Exams', 'module' => 'exams', 'desc' => 'View all scheduled exams'],
    ['path' => 'exams/schedule.php', 'title' => 'Schedule Exam', 'module' => 'exam scheduling', 'desc' => 'Schedule new exam'],
    ['path' => 'exams/grades.php', 'title' => 'Enter Grades', 'module' => 'grades', 'desc' => 'Enter student grades'],
    ['path' => 'exams/report-cards.php', 'title' => 'Report Cards', 'module' => 'report cards', 'desc' => 'Generate student report cards'],
    
    // Fees
    ['path' => 'fees/history.php', 'title' => 'Payment History', 'module' => 'payment history', 'desc' => 'View fee payment history'],
    ['path' => 'fees/types.php', 'title' => 'Fee Types', 'module' => 'fee types', 'desc' => 'Manage fee types'],
    
    // Library
    ['path' => 'library/issue.php', 'title' => 'Issue Book', 'module' => 'book issue', 'desc' => 'Issue books to students'],
    ['path' => 'library/return.php', 'title' => 'Return Book', 'module' => 'book return', 'desc' => 'Process book returns'],
    ['path' => 'library/issued.php', 'title' => 'Issued Books', 'module' => 'issued books', 'desc' => 'View all issued books'],
    
    // Homework
    ['path' => 'homework/list.php', 'title' => 'All Homework', 'module' => 'homework', 'desc' => 'View all homework assignments'],
    ['path' => 'homework/assign.php', 'title' => 'Assign Homework', 'module' => 'homework assignment', 'desc' => 'Assign homework to students'],
    ['path' => 'homework/submissions.php', 'title' => 'Homework Submissions', 'module' => 'submissions', 'desc' => 'View homework submissions'],
    
    // Timetable
    ['path' => 'timetable/index.php', 'title' => 'Timetable', 'module' => 'timetable', 'desc' => 'Manage class timetables'],
    
    // Reports
    ['path' => 'reports/attendance.php', 'title' => 'Attendance Reports', 'module' => 'attendance reports', 'desc' => 'Generate attendance reports'],
    ['path' => 'reports/academic.php', 'title' => 'Academic Reports', 'module' => 'academic reports', 'desc' => 'Generate academic reports'],
    ['path' => 'reports/financial.php', 'title' => 'Financial Reports', 'module' => 'financial reports', 'desc' => 'Generate financial reports'],
    
    // Settings
    ['path' => 'settings/general.php', 'title' => 'General Settings', 'module' => 'settings', 'desc' => 'Configure general settings'],
    ['path' => 'settings/academic-year.php', 'title' => 'Academic Year', 'module' => 'academic year', 'desc' => 'Manage academic years'],
    ['path' => 'settings/users.php', 'title' => 'User Management', 'module' => 'users', 'desc' => 'Manage system users'],
];

// Create directories if not exist
$directories = ['students', 'teachers', 'classes', 'attendance', 'exams', 'fees', 'library', 'homework', 'timetable', 'reports', 'settings'];
foreach ($directories as $dir) {
    $dir_path = $base_path . '/' . $dir;
    if (!is_dir($dir_path)) {
        mkdir($dir_path, 0755, true);
        echo "<div class='info'>📁 Created directory: $dir</div>";
    }
}

// Create files
foreach ($files_to_create as $file_info) {
    $file_path = $base_path . '/' . $file_info['path'];
    
    if (!file_exists($file_path)) {
        $content = getPageTemplate($file_info['title'], $file_info['module'], $file_info['desc']);
        
        if (file_put_contents($file_path, $content)) {
            $created[] = $file_info['path'];
            echo "<div class='success'>✅ Created: {$file_info['path']}</div>";
        } else {
            $errors[] = $file_info['path'];
            echo "<div class='error'>❌ Failed: {$file_info['path']}</div>";
        }
    } else {
        echo "<div class='info'>ℹ️ Already exists: {$file_info['path']}</div>";
    }
}

echo "<br><hr><br>";
echo "<h2>📊 Summary</h2>";
echo "<p><strong style='color: green;'>Files Created:</strong> " . count($created) . "</p>";
echo "<p><strong style='color: red;'>Errors:</strong> " . count($errors) . "</p>";

echo "<br>";
echo "<a href='check_missing_files.php' class='btn'>🔍 Check Again</a>";
echo "<a href='dashboard.php' class='btn'>🏠 Go to Dashboard</a>";

echo "</body></html>";
?>
