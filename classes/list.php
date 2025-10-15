<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/ClassModel.php';

$database = new Database();
$db = $database->getConnection();
$class = new ClassModel($db);

$stmt = $class->getAll();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Classes List - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Classes Management</h2>
                    <p class="text-sm text-gray-600">Manage all classes and sections</p>
                </div>
                <a href="add.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i>Add New Class
                </a>
            </div>
        </header>

        <main class="p-6">
            <!-- Classes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($classes as $c): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-2xl font-bold"><?php echo htmlspecialchars($c['class_name']); ?></h3>
                            <i class="fas fa-school text-3xl opacity-50"></i>
                        </div>
                        <p class="text-blue-100">Grade <?php echo htmlspecialchars($c['grade_level']); ?></p>
                        <?php if ($c['section']): ?>
                        <p class="text-sm text-blue-100">Section: <?php echo htmlspecialchars($c['section']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Class Teacher</span>
                                <span class="text-sm font-semibold text-gray-800">
                                    <?php echo htmlspecialchars($c['teacher_name'] ?? 'Not Assigned'); ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Room Number</span>
                                <span class="text-sm font-semibold text-gray-800">
                                    <?php echo htmlspecialchars($c['room_number'] ?? '-'); ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Capacity</span>
                                <span class="text-sm font-semibold text-gray-800">
                                    <?php echo htmlspecialchars($c['capacity'] ?? '-'); ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Students Enrolled</span>
                                <span class="text-sm font-bold text-indigo-600">
                                    <?php echo $c['student_count']; ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Academic Year</span>
                                <span class="text-sm font-semibold text-gray-800">
                                    <?php echo htmlspecialchars($c['year_name'] ?? '-'); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="pt-4 border-t flex space-x-2">
                            <a href="view.php?id=<?php echo $c['id']; ?>" 
                               class="flex-1 px-4 py-2 bg-indigo-600 text-white text-center text-sm rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-eye mr-1"></i>View
                            </a>
                            <a href="students.php?class_id=<?php echo $c['id']; ?>" 
                               class="flex-1 px-4 py-2 bg-green-600 text-white text-center text-sm rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-users mr-1"></i>Students
                            </a>
                            <a href="edit.php?id=<?php echo $c['id']; ?>" 
                               class="px-4 py-2 bg-gray-200 text-gray-700 text-center text-sm rounded-lg hover:bg-gray-300 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($classes) == 0): ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-school text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">No classes found. Create your first class!</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

</body>
</html>
