<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/Attendance.php';

$database = new Database();
$db = $database->getConnection();
$attendance = new Attendance($db);

$success = '';
$error = '';

// Get classes
$class_query = "SELECT c.*, CONCAT(t.first_name, ' ', t.last_name) as teacher_name 
                FROM classes c 
                LEFT JOIN teachers t ON c.class_teacher_id = t.id 
                ORDER BY c.grade_level, c.class_name";
$class_stmt = $db->prepare($class_query);
$class_stmt->execute();
$classes = $class_stmt->fetchAll(PDO::FETCH_ASSOC);

$selected_class = isset($_GET['class_id']) ? $_GET['class_id'] : '';
$attendance_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$students = [];

if ($selected_class) {
    // Get students in selected class
    $student_query = "SELECT s.*, cs.roll_number 
                      FROM class_students cs
                      JOIN students s ON cs.student_id = s.id
                      WHERE cs.class_id = :class_id AND cs.status = 'active'
                      ORDER BY cs.roll_number, s.first_name";
    $stmt = $db->prepare($student_query);
    $stmt->bindParam(':class_id', $selected_class);
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check if attendance already marked
    $check_query = "SELECT * FROM attendance 
                    WHERE class_id = :class_id AND date = :date";
    $stmt = $db->prepare($check_query);
    $stmt->bindParam(':class_id', $selected_class);
    $stmt->bindParam(':date', $attendance_date);
    $stmt->execute();
    $existing_attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Create a map for existing attendance
    $attendance_map = [];
    foreach ($existing_attendance as $att) {
        $attendance_map[$att['student_id']] = $att;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = $_POST['class_id'];
    $date = $_POST['date'];
    $attendance_data = [];

    foreach ($_POST['attendance'] as $student_id => $status) {
        $attendance_data[] = [
            ':student_id' => $student_id,
            ':class_id' => $class_id,
            ':date' => $date,
            ':status' => $status,
            ':remarks' => $_POST['remarks'][$student_id] ?? null,
            ':marked_by' => $_SESSION['user_id']
        ];
    }

    if ($attendance->markAttendance($attendance_data)) {
        $success = "Attendance marked successfully!";
        // Refresh the page
        header("Location: mark.php?class_id={$class_id}&date={$date}&success=1");
        exit();
    } else {
        $error = "Failed to mark attendance. Please try again.";
    }
}

if (isset($_GET['success'])) {
    $success = "Attendance marked successfully!";
}

$page_title = 'Mark Attendance - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Mark Attendance</h2>
                    <p class="text-sm text-gray-600">Record student attendance</p>
                </div>
                <a href="view.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-list mr-2"></i>View Attendance
                </a>
            </div>
        </header>

        <main class="p-6">
            <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                    <p class="text-green-700"><?php echo $success; ?></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                    <p class="text-red-700"><?php echo $error; ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Filter Form -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Class *</label>
                        <select name="class_id" required onchange="this.form.submit()"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Choose a class</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>" <?php echo $selected_class == $class['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class['class_name'] . ' - ' . $class['grade_level']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" name="date" value="<?php echo $attendance_date; ?>" required
                               onchange="this.form.submit()"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-filter mr-2"></i>Load Students
                        </button>
                    </div>
                </form>
            </div>

            <?php if ($selected_class && count($students) > 0): ?>
            <!-- Attendance Form -->
            <form method="POST" class="bg-white rounded-lg shadow-lg overflow-hidden">
                <input type="hidden" name="class_id" value="<?php echo $selected_class; ?>">
                <input type="hidden" name="date" value="<?php echo $attendance_date; ?>">

                <!-- Quick Actions -->
                <div class="bg-gray-50 px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Student Attendance (<?php echo count($students); ?> students)
                    </h3>
                    <div class="flex space-x-2">
                        <button type="button" onclick="markAll('present')" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition text-sm">
                            <i class="fas fa-check mr-1"></i>All Present
                        </button>
                        <button type="button" onclick="markAll('absent')" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm">
                            <i class="fas fa-times mr-1"></i>All Absent
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Roll No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student Name</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Present</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Absent</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Late</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Half Day</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($students as $student): 
                                $existing = $attendance_map[$student['id']] ?? null;
                                $current_status = $existing ? $existing['status'] : 'present';
                                $current_remarks = $existing ? $existing['remarks'] : '';
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($student['roll_number']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img class="h-8 w-8 rounded-full" 
                                             src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['first_name'] . ' ' . $student['last_name']); ?>&background=4F46E5&color=fff" 
                                             alt="">
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <?php echo htmlspecialchars($student['student_id']); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="present" 
                                           <?php echo $current_status == 'present' ? 'checked' : ''; ?>
                                           class="h-4 w-4 text-green-600 focus:ring-green-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="absent" 
                                           <?php echo $current_status == 'absent' ? 'checked' : ''; ?>
                                           class="h-4 w-4 text-red-600 focus:ring-red-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="late" 
                                           <?php echo $current_status == 'late' ? 'checked' : ''; ?>
                                           class="h-4 w-4 text-yellow-600 focus:ring-yellow-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="half_day" 
                                           <?php echo $current_status == 'half_day' ? 'checked' : ''; ?>
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-4">
                                    <input type="text" name="remarks[<?php echo $student['id']; ?>]" 
                                           value="<?php echo htmlspecialchars($current_remarks); ?>"
                                           placeholder="Optional remarks"
                                           class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-indigo-500">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t flex justify-end">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Save Attendance
                    </button>
                </div>
            </form>
            <?php elseif ($selected_class): ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-users text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">No students found in this class.</p>
            </div>
            <?php else: ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-clipboard-check text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">Please select a class and date to mark attendance.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
function markAll(status) {
    const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
    radios.forEach(radio => radio.checked = true);
}
</script>

</body>
</html>
