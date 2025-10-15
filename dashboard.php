<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'config/database.php';
require_once 'models/Student.php';
require_once 'models/Teacher.php';
require_once 'models/ClassModel.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$student = new Student($db);
$teacher = new Teacher($db);
$class = new ClassModel($db);

// Get statistics (safe defaults)
$total_students = 0;
$total_teachers = 0;
$total_classes = 0;
try { $total_students = $student->count(); } catch (Exception $e) { $total_students = 0; }
try { $total_teachers = $teacher->count(); } catch (Exception $e) { $total_teachers = 0; }
try { $total_classes = $class->count(); } catch (Exception $e) { $total_classes = 0; }

// Get today's attendance percentage (safe if table/column missing)
$today = date('Y-m-d');
$attendance_data = ['present_count' => 0, 'total_students' => $total_students];
$attendance_percentage = 0;
try {
    $attendance_query = "SELECT 
        COUNT(DISTINCT student_id) as present_count,
        (SELECT COUNT(*) FROM students WHERE status = 'active') as total_students
        FROM attendance WHERE date = :today AND status = 'present'";
    $stmt = $db->prepare($attendance_query);
    $stmt->bindParam(':today', $today);
    $stmt->execute();
    $attendance_data = $stmt->fetch(PDO::FETCH_ASSOC) ?: $attendance_data;
    $attendance_percentage = ($attendance_data['total_students'] ?? 0) > 0 
        ? round(($attendance_data['present_count'] / $attendance_data['total_students']) * 100, 2) 
        : 0;
} catch (Exception $e) {
    // Fallback if status column doesn't exist
    try {
        $fallback_query = "SELECT 
            COUNT(DISTINCT student_id) as present_count,
            (SELECT COUNT(*) FROM students) as total_students
            FROM attendance WHERE date = :today AND status = 'present'";
        $stmt = $db->prepare($fallback_query);
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        $attendance_data = $stmt->fetch(PDO::FETCH_ASSOC) ?: $attendance_data;
        $attendance_percentage = ($attendance_data['total_students'] ?? 0) > 0 
            ? round(($attendance_data['present_count'] / $attendance_data['total_students']) * 100, 2) 
            : 0;
    } catch (Exception $e2) {
        $attendance_data = ['present_count' => 0, 'total_students' => $total_students];
        $attendance_percentage = 0;
    }
}

// Get pending fees count (safe default)
$pending_fees = 0;
try {
    $fee_query = "SELECT COUNT(*) as pending_count FROM fee_assignments WHERE status = 'pending'";
    $stmt = $db->prepare($fee_query);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $pending_fees = $row ? (int)$row['pending_count'] : 0;
} catch (Exception $e) {
    $pending_fees = 0;
}

// Get recent announcements (safe fallback)
$announcements = [];
try {
    $announcements_query = "SELECT a.*, CONCAT(u.email) as created_by_name 
        FROM announcements a 
        LEFT JOIN users u ON a.created_by = u.id 
        WHERE a.is_active = 1 
        ORDER BY a.created_at DESC LIMIT 5";
    $stmt = $db->prepare($announcements_query);
    $stmt->execute();
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    $announcements = [];
}

// Get upcoming events (safe fallback)
$upcoming_events = [];
try {
    $events_query = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5";
    $stmt = $db->prepare($events_query);
    $stmt->execute();
    $upcoming_events = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    $upcoming_events = [];
}

$page_title = 'Dashboard - School Management System';
include 'includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                    <p class="text-sm text-gray-600">Welcome back! Here's what's happening today.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-full">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full"></span>
                    </button>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-700"><?php echo date('l, F j, Y'); ?></p>
                        <p class="text-xs text-gray-500" id="current-time"></p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Total Students -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Students</p>
                            <p class="text-3xl font-bold mt-2"><?php echo number_format($total_students); ?></p>
                            <p class="text-blue-100 text-xs mt-2">Active students</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-user-graduate text-3xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Teachers -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Total Teachers</p>
                            <p class="text-3xl font-bold mt-2"><?php echo number_format($total_teachers); ?></p>
                            <p class="text-green-100 text-xs mt-2">Active faculty</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-chalkboard-teacher text-3xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Classes -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Total Classes</p>
                            <p class="text-3xl font-bold mt-2"><?php echo number_format($total_classes); ?></p>
                            <p class="text-purple-100 text-xs mt-2">Active classes</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-school text-3xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Attendance Today -->
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-sm font-medium">Attendance Today</p>
                            <p class="text-3xl font-bold mt-2"><?php echo $attendance_percentage; ?>%</p>
                            <p class="text-orange-100 text-xs mt-2"><?php echo $attendance_data['present_count']; ?> students present</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-4">
                            <i class="fas fa-clipboard-check text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Stats Row -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="/native/students/add.php" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                            <i class="fas fa-user-plus text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Add New Student</span>
                        </a>
                        <a href="/native/attendance/mark.php" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Mark Attendance</span>
                        </a>
                        <a href="/native/fees/collect.php" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                            <i class="fas fa-dollar-sign text-purple-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Collect Fee</span>
                        </a>
                        <a href="/native/exams/schedule.php" class="flex items-center p-3 bg-orange-50 hover:bg-orange-100 rounded-lg transition">
                            <i class="fas fa-calendar-plus text-orange-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Schedule Exam</span>
                        </a>
                    </div>
                </div>

                <!-- Pending Fees -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>Fee Status
                    </h3>
                    <div class="text-center py-6">
                        <p class="text-4xl font-bold text-red-600"><?php echo number_format($pending_fees); ?></p>
                        <p class="text-sm text-gray-600 mt-2">Pending Fee Payments</p>
                        <a href="/native/fees/pending.php" class="inline-block mt-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                            View Details
                        </a>
                    </div>
                </div>

                <!-- Academic Progress -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-chart-line text-indigo-500 mr-2"></i>Academic Year
                    </h3>
                    <div class="space-y-3">
                        <?php
                        try {
                            $ay_query = "SELECT * FROM academic_years WHERE is_active = 1 LIMIT 1";
                            $stmt = $db->prepare($ay_query);
                            $stmt->execute();
                            $academic_year = $stmt->fetch(PDO::FETCH_ASSOC);
                        } catch (Exception $e) {
                            $academic_year = false;
                        }
                        
                        if ($academic_year) {
                            $start = new DateTime($academic_year['start_date']);
                            $end = new DateTime($academic_year['end_date']);
                            $now = new DateTime();
                            $total_days = $start->diff($end)->days;
                            $elapsed_days = $start->diff($now)->days;
                            $progress = min(100, round(($elapsed_days / $total_days) * 100));
                        ?>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-medium"><?php echo $academic_year['year_name']; ?></span>
                                <span class="text-gray-600"><?php echo $progress; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: <?php echo $progress; ?>%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                <?php echo $start->format('M d, Y'); ?> - <?php echo $end->format('M d, Y'); ?>
                            </p>
                        </div>
                        <?php } else { ?>
                        <p class="text-sm text-gray-500">No active academic year</p>
                        <?php } ?>
                        <a href="/native/settings/academic-year.php" class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm mt-4">
                            Manage Academic Year
                        </a>
                    </div>
                </div>
            </div>

            <!-- Announcements & Events -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Announcements -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-bullhorn text-blue-500 mr-2"></i>Recent Announcements
                        </h3>
                        <a href="/native/announcements/index.php" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                    </div>
                    <div class="space-y-3">
                        <?php if (count($announcements) > 0): ?>
                            <?php foreach ($announcements as $announcement): ?>
                            <div class="border-l-4 border-blue-500 bg-blue-50 p-3 rounded">
                                <h4 class="font-medium text-gray-800 text-sm"><?php echo htmlspecialchars($announcement['title']); ?></h4>
                                <p class="text-xs text-gray-600 mt-1"><?php echo substr(htmlspecialchars($announcement['content']), 0, 100); ?>...</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    <?php echo date('M d, Y', strtotime($announcement['created_at'])); ?>
                                </p>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">No announcements yet</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-calendar-day text-green-500 mr-2"></i>Upcoming Events
                        </h3>
                        <a href="/native/events/index.php" class="text-sm text-green-600 hover:text-green-800">View All</a>
                    </div>
                    <div class="space-y-3">
                        <?php if (count($upcoming_events) > 0): ?>
                            <?php foreach ($upcoming_events as $event): ?>
                            <div class="border-l-4 border-green-500 bg-green-50 p-3 rounded">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-800 text-sm"><?php echo htmlspecialchars($event['title']); ?></h4>
                                        <p class="text-xs text-gray-600 mt-1"><?php echo htmlspecialchars($event['location']); ?></p>
                                    </div>
                                    <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded"><?php echo $event['event_type']; ?></span>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-calendar mr-1"></i>
                                    <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                                    <?php if ($event['start_time']): ?>
                                        <i class="fas fa-clock ml-2 mr-1"></i>
                                        <?php echo date('g:i A', strtotime($event['start_time'])); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">No upcoming events</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Update current time
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString();
    document.getElementById('current-time').textContent = timeString;
}
updateTime();
setInterval(updateTime, 1000);
</script>

</body>
</html>