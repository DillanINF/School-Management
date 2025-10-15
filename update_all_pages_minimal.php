<?php
/**
 * UPDATE ALL PAGES TO MINIMALIST DESIGN
 * Run: php update_all_pages_minimal.php
 */

$base_path = __DIR__;

// Template minimalis untuk semua halaman
function getMinimalistTemplate($title, $module, $description, $icon) {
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
    
    <div class=\"flex-1 overflow-x-hidden overflow-y-auto ml-64 bg-white\">
        <!-- Header - Minimalist -->
        <header class=\"bg-white border-b border-gray-200\">
            <div class=\"px-8 py-6\">
                <div class=\"flex items-center justify-between\">
                    <div>
                        <h1 class=\"text-3xl font-bold text-black tracking-tight\">$title</h1>
                        <p class=\"text-sm text-gray-600 mt-1\">$description</p>
                    </div>
                    <button class=\"px-6 py-2.5 bg-black text-white text-sm font-medium hover:bg-gray-800 transition\">
                        <i class=\"fas fa-plus mr-2\"></i>Add New
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content - Minimalist -->
        <main class=\"p-8\">
            <!-- Stats Cards -->
            <div class=\"grid grid-cols-1 md:grid-cols-4 gap-6 mb-8\">
                <div class=\"stat-card p-6\">
                    <div class=\"flex items-center justify-between\">
                        <div>
                            <p class=\"text-sm text-gray-600 mb-1\">Total</p>
                            <p class=\"text-3xl font-bold text-black\">0</p>
                        </div>
                        <div class=\"w-12 h-12 bg-black rounded flex items-center justify-center\">
                            <i class=\"fas $icon text-white text-xl\"></i>
                        </div>
                    </div>
                </div>
                
                <div class=\"stat-card p-6\">
                    <div class=\"flex items-center justify-between\">
                        <div>
                            <p class=\"text-sm text-gray-600 mb-1\">Active</p>
                            <p class=\"text-3xl font-bold text-black\">0</p>
                        </div>
                        <div class=\"w-12 h-12 bg-gray-100 rounded flex items-center justify-center\">
                            <i class=\"fas fa-check text-black text-xl\"></i>
                        </div>
                    </div>
                </div>
                
                <div class=\"stat-card p-6\">
                    <div class=\"flex items-center justify-between\">
                        <div>
                            <p class=\"text-sm text-gray-600 mb-1\">Pending</p>
                            <p class=\"text-3xl font-bold text-black\">0</p>
                        </div>
                        <div class=\"w-12 h-12 bg-gray-100 rounded flex items-center justify-center\">
                            <i class=\"fas fa-clock text-black text-xl\"></i>
                        </div>
                    </div>
                </div>
                
                <div class=\"stat-card p-6\">
                    <div class=\"flex items-center justify-between\">
                        <div>
                            <p class=\"text-sm text-gray-600 mb-1\">This Month</p>
                            <p class=\"text-3xl font-bold text-black\">0</p>
                        </div>
                        <div class=\"w-12 h-12 bg-gray-100 rounded flex items-center justify-center\">
                            <i class=\"fas fa-calendar text-black text-xl\"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class=\"card-minimal p-6 mb-6\">
                <div class=\"flex items-center gap-4\">
                    <div class=\"flex-1\">
                        <input type=\"text\" placeholder=\"Search...\" 
                               class=\"w-full px-4 py-2.5 input-minimal text-sm\">
                    </div>
                    <button class=\"px-6 py-2.5 bg-black text-white text-sm font-medium hover:bg-gray-800 transition\">
                        <i class=\"fas fa-search mr-2\"></i>Search
                    </button>
                    <button class=\"px-6 py-2.5 btn-white text-sm font-medium\">
                        <i class=\"fas fa-filter mr-2\"></i>Filter
                    </button>
                </div>
            </div>

            <!-- Table - Minimalist -->
            <div class=\"table-minimal overflow-hidden\">
                <table class=\"min-w-full\">
                    <thead>
                        <tr>
                            <th class=\"px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider\">ID</th>
                            <th class=\"px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider\">Name</th>
                            <th class=\"px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider\">Status</th>
                            <th class=\"px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider\">Date</th>
                            <th class=\"px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider\">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan=\"5\" class=\"px-6 py-12 text-center\">
                                <div class=\"flex flex-col items-center justify-center\">
                                    <i class=\"fas $icon text-6xl text-gray-300 mb-4\"></i>
                                    <p class=\"text-gray-600 text-sm\">No data available</p>
                                    <p class=\"text-gray-400 text-xs mt-1\">Start by adding new $module</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

</body>
</html>";
}

// Daftar halaman yang perlu diupdate dengan icon
$pages_to_update = [
    ['path' => 'students/admission.php', 'title' => 'Student Admissions', 'module' => 'admissions', 'desc' => 'Manage student admission process', 'icon' => 'fa-user-plus'],
    ['path' => 'students/promotion.php', 'title' => 'Student Promotion', 'module' => 'promotions', 'desc' => 'Promote students to next grade', 'icon' => 'fa-arrow-up'],
    ['path' => 'students/view.php', 'title' => 'View Student', 'module' => 'student', 'desc' => 'View student details', 'icon' => 'fa-user'],
    ['path' => 'students/edit.php', 'title' => 'Edit Student', 'module' => 'student', 'desc' => 'Edit student information', 'icon' => 'fa-edit'],
    ['path' => 'teachers/add.php', 'title' => 'Add Teacher', 'module' => 'teacher', 'desc' => 'Add new teacher to the system', 'icon' => 'fa-chalkboard-teacher'],
    ['path' => 'teachers/view.php', 'title' => 'View Teacher', 'module' => 'teacher', 'desc' => 'View teacher details', 'icon' => 'fa-chalkboard-teacher'],
    ['path' => 'teachers/edit.php', 'title' => 'Edit Teacher', 'module' => 'teacher', 'desc' => 'Edit teacher information', 'icon' => 'fa-edit'],
    ['path' => 'classes/add.php', 'title' => 'Add Class', 'module' => 'class', 'desc' => 'Create new class', 'icon' => 'fa-school'],
    ['path' => 'classes/subjects.php', 'title' => 'Manage Subjects', 'module' => 'subjects', 'desc' => 'Manage school subjects', 'icon' => 'fa-book'],
    ['path' => 'classes/assign.php', 'title' => 'Assign Students', 'module' => 'assignments', 'desc' => 'Assign students to classes', 'icon' => 'fa-users'],
    ['path' => 'classes/view.php', 'title' => 'View Class', 'module' => 'class', 'desc' => 'View class details', 'icon' => 'fa-school'],
    ['path' => 'attendance/view.php', 'title' => 'View Attendance', 'module' => 'attendance', 'desc' => 'View attendance records', 'icon' => 'fa-clipboard-check'],
    ['path' => 'attendance/report.php', 'title' => 'Attendance Reports', 'module' => 'reports', 'desc' => 'Generate attendance reports', 'icon' => 'fa-chart-bar'],
    ['path' => 'exams/list.php', 'title' => 'All Exams', 'module' => 'exams', 'desc' => 'View all scheduled exams', 'icon' => 'fa-file-alt'],
    ['path' => 'exams/schedule.php', 'title' => 'Schedule Exam', 'module' => 'exam', 'desc' => 'Schedule new exam', 'icon' => 'fa-calendar-plus'],
    ['path' => 'exams/grades.php', 'title' => 'Enter Grades', 'module' => 'grades', 'desc' => 'Enter student grades', 'icon' => 'fa-graduation-cap'],
    ['path' => 'exams/report-cards.php', 'title' => 'Report Cards', 'module' => 'report cards', 'desc' => 'Generate student report cards', 'icon' => 'fa-file-pdf'],
    ['path' => 'fees/history.php', 'title' => 'Payment History', 'module' => 'payments', 'desc' => 'View fee payment history', 'icon' => 'fa-history'],
    ['path' => 'fees/types.php', 'title' => 'Fee Types', 'module' => 'fee types', 'desc' => 'Manage fee types', 'icon' => 'fa-tags'],
    ['path' => 'library/issue.php', 'title' => 'Issue Book', 'module' => 'book issue', 'desc' => 'Issue books to students', 'icon' => 'fa-book-open'],
    ['path' => 'library/return.php', 'title' => 'Return Book', 'module' => 'book return', 'desc' => 'Process book returns', 'icon' => 'fa-undo'],
    ['path' => 'library/issued.php', 'title' => 'Issued Books', 'module' => 'issued books', 'desc' => 'View all issued books', 'icon' => 'fa-list'],
    ['path' => 'homework/list.php', 'title' => 'All Homework', 'module' => 'homework', 'desc' => 'View all homework assignments', 'icon' => 'fa-tasks'],
    ['path' => 'homework/assign.php', 'title' => 'Assign Homework', 'module' => 'homework', 'desc' => 'Assign homework to students', 'icon' => 'fa-plus-circle'],
    ['path' => 'homework/submissions.php', 'title' => 'Homework Submissions', 'module' => 'submissions', 'desc' => 'View homework submissions', 'icon' => 'fa-inbox'],
    ['path' => 'timetable/index.php', 'title' => 'Timetable', 'module' => 'timetable', 'desc' => 'Manage class timetables', 'icon' => 'fa-calendar-alt'],
    ['path' => 'reports/attendance.php', 'title' => 'Attendance Reports', 'module' => 'reports', 'desc' => 'Generate attendance reports', 'icon' => 'fa-chart-line'],
    ['path' => 'reports/academic.php', 'title' => 'Academic Reports', 'module' => 'reports', 'desc' => 'Generate academic reports', 'icon' => 'fa-chart-pie'],
    ['path' => 'reports/financial.php', 'title' => 'Financial Reports', 'module' => 'reports', 'desc' => 'Generate financial reports', 'icon' => 'fa-dollar-sign'],
    ['path' => 'settings/general.php', 'title' => 'General Settings', 'module' => 'settings', 'desc' => 'Configure general settings', 'icon' => 'fa-cog'],
    ['path' => 'settings/academic-year.php', 'title' => 'Academic Year', 'module' => 'academic year', 'desc' => 'Manage academic years', 'icon' => 'fa-calendar'],
    ['path' => 'settings/users.php', 'title' => 'User Management', 'module' => 'users', 'desc' => 'Manage system users', 'icon' => 'fa-users-cog'],
];

$updated = 0;
$errors = 0;

echo "Starting update...\n\n";

foreach ($pages_to_update as $page) {
    $file_path = $base_path . '/' . $page['path'];
    
    if (file_exists($file_path)) {
        $content = getMinimalistTemplate($page['title'], $page['module'], $page['desc'], $page['icon']);
        
        if (file_put_contents($file_path, $content)) {
            echo "✅ Updated: {$page['path']}\n";
            $updated++;
        } else {
            echo "❌ Failed: {$page['path']}\n";
            $errors++;
        }
    } else {
        echo "⚠️  Not found: {$page['path']}\n";
    }
}

echo "\n========================================\n";
echo "✅ Updated: $updated files\n";
echo "❌ Errors: $errors files\n";
echo "========================================\n";
echo "\nDone! All pages updated to minimalist design.\n";
?>
