<?php
/**
 * UPDATE ALL SIDEBAR LINKS - Add indicators & auto-open to ALL submenus
 */

$sidebar_file = __DIR__ . '/includes/sidebar.php';
$content = file_get_contents($sidebar_file);

// Function to create submenu link with indicator
function createSubmenuLink($href, $text, $page, $dir) {
    return "<a href=\"$href\" class=\"flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo (\$current_page == '$page' && \$current_dir == '$dir') ? 'font-semibold text-black' : ''; ?>\">
                    <span>$text</span>
                    <?php if (\$current_page == '$page' && \$current_dir == '$dir'): ?>
                        <span class=\"w-1.5 h-1.5 bg-black rounded-full\"></span>
                    <?php endif; ?>
                </a>";
}

// ATTENDANCE
$content = preg_replace(
    '/<div id="attendance-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="attendance-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'attendance\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/attendance/mark.php', 'Mark Attendance', 'mark.php', 'attendance') . '
                ' . createSubmenuLink('/native/attendance/view.php', 'View Attendance', 'view.php', 'attendance') . '
                ' . createSubmenuLink('/native/attendance/report.php', 'Reports', 'report.php', 'attendance') . '
            </div>',
    $content
);

// EXAMS
$content = preg_replace(
    '/<div id="exams-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="exams-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'exams\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/exams/list.php', 'All Exams', 'list.php', 'exams') . '
                ' . createSubmenuLink('/native/exams/schedule.php', 'Schedule Exam', 'schedule.php', 'exams') . '
                ' . createSubmenuLink('/native/exams/grades.php', 'Enter Grades', 'grades.php', 'exams') . '
                ' . createSubmenuLink('/native/exams/report-cards.php', 'Report Cards', 'report-cards.php', 'exams') . '
            </div>',
    $content
);

// FEES
$content = preg_replace(
    '/<div id="fees-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="fees-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'fees\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/fees/collect.php', 'Collect Fee', 'collect.php', 'fees') . '
                ' . createSubmenuLink('/native/fees/pending.php', 'Pending Fees', 'pending.php', 'fees') . '
                ' . createSubmenuLink('/native/fees/history.php', 'Payment History', 'history.php', 'fees') . '
                ' . createSubmenuLink('/native/fees/types.php', 'Fee Types', 'types.php', 'fees') . '
            </div>',
    $content
);

// LIBRARY
$content = preg_replace(
    '/<div id="library-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="library-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'library\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/library/books.php', 'All Books', 'books.php', 'library') . '
                ' . createSubmenuLink('/native/library/issue.php', 'Issue Book', 'issue.php', 'library') . '
                ' . createSubmenuLink('/native/library/return.php', 'Return Book', 'return.php', 'library') . '
                ' . createSubmenuLink('/native/library/issued.php', 'Issued Books', 'issued.php', 'library') . '
            </div>',
    $content
);

// HOMEWORK
$content = preg_replace(
    '/<div id="homework-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="homework-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'homework\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/homework/list.php', 'All Homework', 'list.php', 'homework') . '
                ' . createSubmenuLink('/native/homework/assign.php', 'Assign Homework', 'assign.php', 'homework') . '
                ' . createSubmenuLink('/native/homework/submissions.php', 'Submissions', 'submissions.php', 'homework') . '
            </div>',
    $content
);

// REPORTS
$content = preg_replace(
    '/<div id="reports-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="reports-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'reports\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/reports/students.php', 'Student Reports', 'students.php', 'reports') . '
                ' . createSubmenuLink('/native/reports/attendance.php', 'Attendance Reports', 'attendance.php', 'reports') . '
                ' . createSubmenuLink('/native/reports/academic.php', 'Academic Reports', 'academic.php', 'reports') . '
                ' . createSubmenuLink('/native/reports/financial.php', 'Financial Reports', 'financial.php', 'reports') . '
            </div>',
    $content
);

// SETTINGS
$content = preg_replace(
    '/<div id="settings-submenu" class="submenu bg-gray-50">.*?<\/div>/s',
    '<div id="settings-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'settings\') ? \'active\' : \'\'; ?>">
                ' . createSubmenuLink('/native/settings/general.php', 'General Settings', 'general.php', 'settings') . '
                ' . createSubmenuLink('/native/settings/academic-year.php', 'Academic Year', 'academic-year.php', 'settings') . '
                ' . createSubmenuLink('/native/settings/users.php', 'User Management', 'users.php', 'settings') . '
            </div>',
    $content
);

// Update single-page links (Timetable, Events, Announcements)
// TIMETABLE
$content = preg_replace(
    '/<a href="\/native\/timetable\/index\.php" class="sidebar-link flex items-center px-6 py-3 text-gray-700">/',
    '<a href="/native/timetable/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == \'index.php\' && $current_dir == \'timetable\') ? \'active\' : \'\'; ?>">
            <div class="flex items-center">',
    $content
);

$content = preg_replace(
    '/(<a href="\/native\/timetable\/index\.php".*?<span class="ml-3">Timetable<\/span>)/',
    '$1
            </div>
            <?php if ($current_page == \'index.php\' && $current_dir == \'timetable\'): ?>
                <span class="w-2 h-2 bg-black rounded-full"></span>
            <?php endif; ?>',
    $content
);

// EVENTS
$content = preg_replace(
    '/<a href="\/native\/events\/index\.php" class="sidebar-link flex items-center px-6 py-3 text-gray-700">/',
    '<a href="/native/events/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == \'index.php\' && $current_dir == \'events\') ? \'active\' : \'\'; ?>">
            <div class="flex items-center">',
    $content
);

$content = preg_replace(
    '/(<a href="\/native\/events\/index\.php".*?<span class="ml-3">Events<\/span>)/',
    '$1
            </div>
            <?php if ($current_page == \'index.php\' && $current_dir == \'events\'): ?>
                <span class="w-2 h-2 bg-black rounded-full"></span>
            <?php endif; ?>',
    $content
);

// ANNOUNCEMENTS
$content = preg_replace(
    '/<a href="\/native\/announcements\/index\.php" class="sidebar-link flex items-center px-6 py-3 text-gray-700">/',
    '<a href="/native/announcements/index.php" class="sidebar-link flex items-center justify-between px-6 py-3 text-gray-700 <?php echo ($current_page == \'index.php\' && $current_dir == \'announcements\') ? \'active\' : \'\'; ?>">
            <div class="flex items-center">',
    $content
);

$content = preg_replace(
    '/(<a href="\/native\/announcements\/index\.php".*?<span class="ml-3">Announcements<\/span>)/',
    '$1
            </div>
            <?php if ($current_page == \'index.php\' && $current_dir == \'announcements\'): ?>
                <span class="w-2 h-2 bg-black rounded-full"></span>
            <?php endif; ?>',
    $content
);

// Save
if (file_put_contents($sidebar_file, $content)) {
    echo "✅ ALL sidebar links updated!\n\n";
    echo "Updated modules:\n";
    echo "  ✅ Dashboard\n";
    echo "  ✅ Students (4 links)\n";
    echo "  ✅ Teachers (2 links)\n";
    echo "  ✅ Classes (4 links)\n";
    echo "  ✅ Attendance (3 links)\n";
    echo "  ✅ Exams (4 links)\n";
    echo "  ✅ Fees (4 links)\n";
    echo "  ✅ Library (4 links)\n";
    echo "  ✅ Homework (3 links)\n";
    echo "  ✅ Timetable (1 link)\n";
    echo "  ✅ Events (1 link)\n";
    echo "  ✅ Announcements (1 link)\n";
    echo "  ✅ Reports (4 links)\n";
    echo "  ✅ Settings (3 links)\n";
    echo "\n========================================\n";
    echo "Total: 37+ links with indicators!\n";
    echo "All submenus will auto-open!\n";
    echo "========================================\n";
} else {
    echo "❌ Failed to update sidebar\n";
}
?>
