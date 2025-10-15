<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!-- Sidebar - Minimalist -->
<div class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 overflow-y-auto">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-gray-200">
        <h1 class="text-black text-xl font-bold tracking-tight">
            <i class="fas fa-graduation-cap mr-2"></i>SMS Pro
        </h1>
    </div>

    <!-- Navigation -->
    <nav class="mt-6">
        <!-- Dashboard -->
        <a href="/native/dashboard.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <div class="flex items-center">
                <i class="fas fa-home w-5"></i>
                <span class="ml-3">Dashboard</span>
            </div>
            <?php if ($current_page == 'dashboard.php'): ?>
                <span class="w-2 h-2 bg-black rounded-full"></span>
            <?php endif; ?>
        </a>

        <!-- Students Management -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('students')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-user-graduate w-5"></i>
                    <span class="ml-3">Students</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="students-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'students') ? 'active' : ''; ?>">
                <a href="/native/students/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'list.php' && $current_dir == 'students') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Students</span>
                    <?php if ($current_page == 'list.php' && $current_dir == 'students'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/students/add.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'add.php' && $current_dir == 'students') ? 'font-semibold text-black' : ''; ?>">
                    <span>Add Student</span>
                    <?php if ($current_page == 'add.php' && $current_dir == 'students'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/students/admission.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'admission.php' && $current_dir == 'students') ? 'font-semibold text-black' : ''; ?>">
                    <span>Admissions</span>
                    <?php if ($current_page == 'admission.php' && $current_dir == 'students'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/students/promotion.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'promotion.php' && $current_dir == 'students') ? 'font-semibold text-black' : ''; ?>">
                    <span>Promotion</span>
                    <?php if ($current_page == 'promotion.php' && $current_dir == 'students'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Teachers Management -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('teachers')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-chalkboard-teacher w-5"></i>
                    <span class="ml-3">Teachers</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="teachers-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'teachers') ? 'active' : ''; ?>">
                <a href="/native/teachers/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'list.php' && $current_dir == 'teachers') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Teachers</span>
                    <?php if ($current_page == 'list.php' && $current_dir == 'teachers'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/teachers/add.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'add.php' && $current_dir == 'teachers') ? 'font-semibold text-black' : ''; ?>">
                    <span>Add Teacher</span>
                    <?php if ($current_page == 'add.php' && $current_dir == 'teachers'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Classes Management -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('classes')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-school w-5"></i>
                    <span class="ml-3">Classes</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="classes-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'classes') ? 'active' : ''; ?>">
                <a href="/native/classes/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'list.php' && $current_dir == 'classes') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Classes</span>
                    <?php if ($current_page == 'list.php' && $current_dir == 'classes'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/add.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'add.php' && $current_dir == 'classes') ? 'font-semibold text-black' : ''; ?>">
                    <span>Add Class</span>
                    <?php if ($current_page == 'add.php' && $current_dir == 'classes'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/subjects.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'subjects.php' && $current_dir == 'classes') ? 'font-semibold text-black' : ''; ?>">
                    <span>Subjects</span>
                    <?php if ($current_page == 'subjects.php' && $current_dir == 'classes'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/assign.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'assign.php' && $current_dir == 'classes') ? 'font-semibold text-black' : ''; ?>">
                    <span>Assign Students</span>
                    <?php if ($current_page == 'assign.php' && $current_dir == 'classes'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Attendance -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('attendance')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-clipboard-check w-5"></i>
                    <span class="ml-3">Attendance</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="attendance-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'attendance') ? 'active' : ''; ?>">
                <a href="/native/attendance/mark.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'mark.php' && $current_dir == 'attendance') ? 'font-semibold text-black' : ''; ?>">
                    <span>Mark Attendance</span>
                    <?php if ($current_page == 'mark.php' && $current_dir == 'attendance'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/attendance/view.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'view.php' && $current_dir == 'attendance') ? 'font-semibold text-black' : ''; ?>">
                    <span>View Attendance</span>
                    <?php if ($current_page == 'view.php' && $current_dir == 'attendance'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/attendance/report.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'report.php' && $current_dir == 'attendance') ? 'font-semibold text-black' : ''; ?>">
                    <span>Reports</span>
                    <?php if ($current_page == 'report.php' && $current_dir == 'attendance'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Exams & Grades -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('exams')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-file-alt w-5"></i>
                    <span class="ml-3">Exams & Grades</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="exams-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'exams') ? 'active' : ''; ?>">
                <a href="/native/exams/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'list.php' && $current_dir == 'exams') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Exams</span>
                    <?php if ($current_page == 'list.php' && $current_dir == 'exams'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/exams/schedule.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'schedule.php' && $current_dir == 'exams') ? 'font-semibold text-black' : ''; ?>">
                    <span>Schedule Exam</span>
                    <?php if ($current_page == 'schedule.php' && $current_dir == 'exams'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/exams/grades.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'grades.php' && $current_dir == 'exams') ? 'font-semibold text-black' : ''; ?>">
                    <span>Enter Grades</span>
                    <?php if ($current_page == 'grades.php' && $current_dir == 'exams'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/exams/report-cards.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'report-cards.php' && $current_dir == 'exams') ? 'font-semibold text-black' : ''; ?>">
                    <span>Report Cards</span>
                    <?php if ($current_page == 'report-cards.php' && $current_dir == 'exams'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Fee Management -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('fees')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-dollar-sign w-5"></i>
                    <span class="ml-3">Fee Management</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="fees-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'fees') ? 'active' : ''; ?>">
                <a href="/native/fees/collect.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'collect.php' && $current_dir == 'fees') ? 'font-semibold text-black' : ''; ?>">
                    <span>Collect Fee</span>
                    <?php if ($current_page == 'collect.php' && $current_dir == 'fees'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/fees/pending.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'pending.php' && $current_dir == 'fees') ? 'font-semibold text-black' : ''; ?>">
                    <span>Pending Fees</span>
                    <?php if ($current_page == 'pending.php' && $current_dir == 'fees'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/fees/history.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'history.php' && $current_dir == 'fees') ? 'font-semibold text-black' : ''; ?>">
                    <span>Payment History</span>
                    <?php if ($current_page == 'history.php' && $current_dir == 'fees'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/fees/types.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'types.php' && $current_dir == 'fees') ? 'font-semibold text-black' : ''; ?>">
                    <span>Fee Types</span>
                    <?php if ($current_page == 'types.php' && $current_dir == 'fees'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Library -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('library')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-book w-5"></i>
                    <span class="ml-3">Library</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="library-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'library') ? 'active' : ''; ?>">
                <a href="/native/library/books.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'books.php' && $current_dir == 'library') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Books</span>
                    <?php if ($current_page == 'books.php' && $current_dir == 'library'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/library/issue.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'issue.php' && $current_dir == 'library') ? 'font-semibold text-black' : ''; ?>">
                    <span>Issue Book</span>
                    <?php if ($current_page == 'issue.php' && $current_dir == 'library'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/library/return.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'return.php' && $current_dir == 'library') ? 'font-semibold text-black' : ''; ?>">
                    <span>Return Book</span>
                    <?php if ($current_page == 'return.php' && $current_dir == 'library'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/library/issued.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'issued.php' && $current_dir == 'library') ? 'font-semibold text-black' : ''; ?>">
                    <span>Issued Books</span>
                    <?php if ($current_page == 'issued.php' && $current_dir == 'library'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Homework -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('homework')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-tasks w-5"></i>
                    <span class="ml-3">Homework</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="homework-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'homework') ? 'active' : ''; ?>">
                <a href="/native/homework/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'list.php' && $current_dir == 'homework') ? 'font-semibold text-black' : ''; ?>">
                    <span>All Homework</span>
                    <?php if ($current_page == 'list.php' && $current_dir == 'homework'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/homework/assign.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'assign.php' && $current_dir == 'homework') ? 'font-semibold text-black' : ''; ?>">
                    <span>Assign Homework</span>
                    <?php if ($current_page == 'assign.php' && $current_dir == 'homework'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/homework/submissions.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'submissions.php' && $current_dir == 'homework') ? 'font-semibold text-black' : ''; ?>">
                    <span>Submissions</span>
                    <?php if ($current_page == 'submissions.php' && $current_dir == 'homework'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Timetable -->
        <a href="/native/timetable/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == 'index.php' && $current_dir == 'timetable') ? 'active' : ''; ?>">
            <div class="flex items-center">
            <i class="fas fa-calendar-alt w-5"></i>
            <span class="ml-3">Timetable</span>
        </a>

        <!-- Events -->
        <a href="/native/events/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == 'index.php' && $current_dir == 'events') ? 'active' : ''; ?>">
            <div class="flex items-center">
            <i class="fas fa-calendar-day w-5"></i>
            <span class="ml-3">Events</span>
        </a>

        <!-- Announcements -->
        <a href="/native/announcements/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == 'index.php' && $current_dir == 'announcements') ? 'active' : ''; ?>">
            <div class="flex items-center">
            <i class="fas fa-bullhorn w-5"></i>
            <span class="ml-3">Announcements</span>
        </a>

        <!-- Reports -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('reports')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span class="ml-3">Reports</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="reports-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'reports') ? 'active' : ''; ?>">
                <a href="/native/reports/students.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'students.php' && $current_dir == 'reports') ? 'font-semibold text-black' : ''; ?>">
                    <span>Student Reports</span>
                    <?php if ($current_page == 'students.php' && $current_dir == 'reports'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/reports/attendance.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'attendance.php' && $current_dir == 'reports') ? 'font-semibold text-black' : ''; ?>">
                    <span>Attendance Reports</span>
                    <?php if ($current_page == 'attendance.php' && $current_dir == 'reports'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/reports/academic.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'academic.php' && $current_dir == 'reports') ? 'font-semibold text-black' : ''; ?>">
                    <span>Academic Reports</span>
                    <?php if ($current_page == 'academic.php' && $current_dir == 'reports'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/reports/financial.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'financial.php' && $current_dir == 'reports') ? 'font-semibold text-black' : ''; ?>">
                    <span>Financial Reports</span>
                    <?php if ($current_page == 'financial.php' && $current_dir == 'reports'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Settings -->
        <div class="menu-item">
            <button onclick="toggleSubmenu('settings')" class="sidebar-link flex items-center justify-between w-full px-6 py-3 text-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-cog w-5"></i>
                    <span class="ml-3">Settings</span>
                </div>
                <i class="fas fa-chevron-down text-sm"></i>
            </button>
            <div id="settings-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == 'settings') ? 'active' : ''; ?>">
                <a href="/native/settings/general.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'general.php' && $current_dir == 'settings') ? 'font-semibold text-black' : ''; ?>">
                    <span>General Settings</span>
                    <?php if ($current_page == 'general.php' && $current_dir == 'settings'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/settings/academic-year.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'academic-year.php' && $current_dir == 'settings') ? 'font-semibold text-black' : ''; ?>">
                    <span>Academic Year</span>
                    <?php if ($current_page == 'academic-year.php' && $current_dir == 'settings'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/settings/users.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == 'users.php' && $current_dir == 'settings') ? 'font-semibold text-black' : ''; ?>">
                    <span>User Management</span>
                    <?php if ($current_page == 'users.php' && $current_dir == 'settings'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <!-- User Profile - Minimalist -->
    <div class="absolute bottom-0 w-64 border-t border-gray-200 p-4 bg-white">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-black flex items-center justify-center text-white font-semibold">
                <?php echo strtoupper(substr($_SESSION['role'], 0, 1)); ?>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-black capitalize"><?php echo $_SESSION['role']; ?></p>
                <a href="/native/auth/logout.php" class="text-xs text-gray-600 hover:text-black transition">
                    <i class="fas fa-sign-out-alt mr-1"></i>Logout
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSubmenu(menu) {
    const submenu = document.getElementById(menu + '-submenu');
    submenu.classList.toggle('active');
}
</script>
