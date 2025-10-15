<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Total students by status
$query = "SELECT status, COUNT(*) as count FROM students GROUP BY status";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['by_status'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total students by gender
$query = "SELECT gender, COUNT(*) as count FROM students WHERE status = 'active' GROUP BY gender";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['by_gender'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Students by class
$query = "SELECT c.class_name, c.grade_level, COUNT(cs.student_id) as count 
          FROM classes c 
          LEFT JOIN class_students cs ON c.id = cs.class_id AND cs.status = 'active'
          GROUP BY c.id 
          ORDER BY c.grade_level, c.class_name";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['by_class'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent admissions
$query = "SELECT * FROM students WHERE status = 'active' ORDER BY admission_date DESC LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_admissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Student Reports - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Student Reports</h2>
                    <p class="text-sm text-gray-600">Comprehensive student statistics and analytics</p>
                </div>
                <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-print mr-2"></i>Print Report
                </button>
            </div>
        </header>

        <main class="p-6">
            <!-- Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <?php
                $total = 0;
                foreach ($stats['by_status'] as $stat) {
                    if ($stat['status'] == 'active') $total = $stat['count'];
                }
                ?>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                    <p class="text-blue-100 text-sm">Total Active Students</p>
                    <p class="text-4xl font-bold mt-2"><?php echo $total; ?></p>
                </div>
                
                <?php
                $male = $female = 0;
                foreach ($stats['by_gender'] as $stat) {
                    if ($stat['gender'] == 'male') $male = $stat['count'];
                    if ($stat['gender'] == 'female') $female = $stat['count'];
                }
                ?>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                    <p class="text-green-100 text-sm">Male Students</p>
                    <p class="text-4xl font-bold mt-2"><?php echo $male; ?></p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                    <p class="text-purple-100 text-sm">Female Students</p>
                    <p class="text-4xl font-bold mt-2"><?php echo $female; ?></p>
                </div>
                
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
                    <p class="text-orange-100 text-sm">Total Classes</p>
                    <p class="text-4xl font-bold mt-2"><?php echo count($stats['by_class']); ?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Students by Status -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Students by Status</h3>
                    <div class="space-y-3">
                        <?php foreach ($stats['by_status'] as $stat): 
                            $colors = ['active' => 'green', 'inactive' => 'red', 'graduated' => 'blue', 'transferred' => 'yellow'];
                            $color = $colors[$stat['status']] ?? 'gray';
                        ?>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 capitalize"><?php echo $stat['status']; ?></span>
                            <div class="flex items-center">
                                <span class="font-semibold text-gray-800 mr-3"><?php echo $stat['count']; ?></span>
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-<?php echo $color; ?>-500 h-2 rounded-full" style="width: <?php echo ($stat['count']/$total*100); ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Gender Distribution -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Gender Distribution</h3>
                    <div class="flex items-center justify-center h-48">
                        <div class="relative w-48 h-48">
                            <svg viewBox="0 0 100 100" class="transform -rotate-90">
                                <?php
                                $total_gender = $male + $female;
                                $male_percent = $total_gender > 0 ? ($male / $total_gender) * 100 : 0;
                                $male_offset = 25; // Start from top
                                $female_offset = $male_offset + ($male_percent * 251 / 100); // 251 is circumference
                                ?>
                                <circle cx="50" cy="50" r="40" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                                <circle cx="50" cy="50" r="40" fill="none" stroke="#3B82F6" stroke-width="20" 
                                        stroke-dasharray="<?php echo $male_percent * 2.51; ?> 251" 
                                        stroke-dashoffset="<?php echo $male_offset; ?>"/>
                                <circle cx="50" cy="50" r="40" fill="none" stroke="#EC4899" stroke-width="20" 
                                        stroke-dasharray="<?php echo (100-$male_percent) * 2.51; ?> 251" 
                                        stroke-dashoffset="<?php echo $female_offset; ?>"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-800"><?php echo $total_gender; ?></p>
                                    <p class="text-xs text-gray-500">Students</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-center space-x-6 mt-4">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-blue-500 rounded mr-2"></div>
                            <span class="text-sm">Male: <?php echo $male; ?> (<?php echo round($male_percent, 1); ?>%)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-pink-500 rounded mr-2"></div>
                            <span class="text-sm">Female: <?php echo $female; ?> (<?php echo round(100-$male_percent, 1); ?>%)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Students by Class -->
            <div class="bg-white rounded-lg shadow-lg mb-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Students by Class</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Class Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grade Level</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Student Count</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Distribution</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php 
                            $max_count = max(array_column($stats['by_class'], 'count'));
                            foreach ($stats['by_class'] as $class): 
                                $percent = $max_count > 0 ? ($class['count'] / $max_count * 100) : 0;
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($class['grade_level']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-900">
                                    <?php echo $class['count']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-indigo-600 h-2 rounded-full" style="width: <?php echo $percent; ?>%"></div>
                                        </div>
                                        <span class="text-xs text-gray-500"><?php echo round($percent); ?>%</span>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Admissions -->
            <div class="bg-white rounded-lg shadow-lg">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Admissions</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admission Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($recent_admissions as $student): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($student['student_id']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">
                                    <?php echo htmlspecialchars($student['gender']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M d, Y', strtotime($student['admission_date'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
