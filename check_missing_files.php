<?php
/**
 * CHECK MISSING FILES - Deteksi file yang belum ada
 * Akses: http://localhost/native/check_missing_files.php
 */

echo "<html><head><title>Check Missing Files</title><style>
body { font-family: Arial; padding: 20px; background: #f5f5f5; }
.missing { color: red; padding: 5px; background: #ffe6e6; margin: 2px 0; border-left: 3px solid red; }
.exists { color: green; padding: 5px; background: #e6ffe6; margin: 2px 0; border-left: 3px solid green; }
.section { margin: 20px 0; padding: 15px; background: white; border-radius: 5px; }
h1 { color: #333; }
h2 { color: #666; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
.btn { display: inline-block; padding: 10px 20px; background: #4F46E5; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
.btn:hover { background: #4338CA; }
</style></head><body>";

echo "<h1>🔍 Missing Files Checker</h1>";

$base_path = __DIR__;
$missing_files = [];
$existing_files = [];

// Daftar semua file yang dibutuhkan dari sidebar
$required_files = [
    // Students
    'students/list.php',
    'students/add.php',
    'students/admission.php',
    'students/promotion.php',
    'students/view.php',
    'students/edit.php',
    'students/delete.php',
    
    // Teachers
    'teachers/list.php',
    'teachers/add.php',
    'teachers/view.php',
    'teachers/edit.php',
    
    // Classes
    'classes/list.php',
    'classes/add.php',
    'classes/subjects.php',
    'classes/assign.php',
    'classes/view.php',
    
    // Attendance
    'attendance/mark.php',
    'attendance/view.php',
    'attendance/report.php',
    
    // Exams
    'exams/list.php',
    'exams/schedule.php',
    'exams/grades.php',
    'exams/report-cards.php',
    
    // Fees
    'fees/collect.php',
    'fees/pending.php',
    'fees/history.php',
    'fees/types.php',
    
    // Library
    'library/books.php',
    'library/issue.php',
    'library/return.php',
    'library/issued.php',
    
    // Homework
    'homework/list.php',
    'homework/assign.php',
    'homework/submissions.php',
    
    // Others
    'timetable/index.php',
    'events/index.php',
    'announcements/index.php',
    
    // Reports
    'reports/students.php',
    'reports/attendance.php',
    'reports/academic.php',
    'reports/financial.php',
    
    // Settings
    'settings/general.php',
    'settings/academic-year.php',
    'settings/users.php',
];

// Check each file
foreach ($required_files as $file) {
    $full_path = $base_path . '/' . $file;
    if (file_exists($full_path)) {
        $existing_files[] = $file;
    } else {
        $missing_files[] = $file;
    }
}

// Display results
echo "<div class='section'>";
echo "<h2>📊 Summary</h2>";
echo "<p><strong>Total Files Checked:</strong> " . count($required_files) . "</p>";
echo "<p><strong style='color: green;'>Existing Files:</strong> " . count($existing_files) . "</p>";
echo "<p><strong style='color: red;'>Missing Files:</strong> " . count($missing_files) . "</p>";
echo "</div>";

// Missing files
if (count($missing_files) > 0) {
    echo "<div class='section'>";
    echo "<h2>❌ Missing Files (" . count($missing_files) . ")</h2>";
    foreach ($missing_files as $file) {
        echo "<div class='missing'>❌ $file</div>";
    }
    echo "<br><a href='create_missing_files.php' class='btn'>🔧 AUTO CREATE ALL MISSING FILES</a>";
    echo "</div>";
}

// Existing files
if (count($existing_files) > 0) {
    echo "<div class='section'>";
    echo "<h2>✅ Existing Files (" . count($existing_files) . ")</h2>";
    echo "<details><summary>Click to show existing files</summary>";
    foreach ($existing_files as $file) {
        echo "<div class='exists'>✅ $file</div>";
    }
    echo "</details>";
    echo "</div>";
}

echo "<div class='section'>";
echo "<a href='dashboard.php' class='btn'>🏠 Back to Dashboard</a>";
echo "<a href='setup_database.php' class='btn'>🗄️ Setup Database</a>";
echo "</div>";

echo "</body></html>";
?>
