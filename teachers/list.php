<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/Teacher.php';

$database = new Database();
$db = $database->getConnection();
$teacher = new Teacher($db);

$stmt = $teacher->getAll();
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Teachers List - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Teachers Management</h2>
                    <p class="text-sm text-gray-600">Manage teaching staff</p>
                </div>
                <a href="add.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i>Add New Teacher
                </a>
            </div>
        </header>

        <main class="p-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-user-check text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Active Teachers</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo count($teachers); ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Departments</p>
                            <p class="text-2xl font-bold text-gray-800">8</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <i class="fas fa-star text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Senior Teachers</p>
                            <p class="text-2xl font-bold text-gray-800">12</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-orange-100 rounded-full p-3">
                            <i class="fas fa-user-plus text-orange-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">New This Year</p>
                            <p class="text-2xl font-bold text-gray-800">5</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teachers Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($teachers as $t): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-24"></div>
                    <div class="relative px-6 pb-6">
                        <div class="flex justify-center -mt-12 mb-4">
                            <img class="h-24 w-24 rounded-full border-4 border-white" 
                                 src="https://ui-avatars.com/api/?name=<?php echo urlencode($t['first_name'] . ' ' . $t['last_name']); ?>&background=4F46E5&color=fff&size=200" 
                                 alt="">
                        </div>
                        <div class="text-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">
                                <?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?>
                            </h3>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($t['specialization'] ?? 'Teacher'); ?></p>
                            <span class="inline-block px-3 py-1 mt-2 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                <?php echo ucfirst($t['status']); ?>
                            </span>
                        </div>
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-id-card w-5 text-gray-400"></i>
                                <span class="ml-2"><?php echo htmlspecialchars($t['teacher_id']); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope w-5 text-gray-400"></i>
                                <span class="ml-2"><?php echo htmlspecialchars($t['email']); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone w-5 text-gray-400"></i>
                                <span class="ml-2"><?php echo htmlspecialchars($t['phone']); ?></span>
                            </div>
                            <?php if ($t['qualification']): ?>
                            <div class="flex items-center">
                                <i class="fas fa-certificate w-5 text-gray-400"></i>
                                <span class="ml-2"><?php echo htmlspecialchars($t['qualification']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex space-x-2">
                            <a href="view.php?id=<?php echo $t['id']; ?>" 
                               class="flex-1 px-4 py-2 bg-indigo-600 text-white text-center text-sm rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-eye mr-1"></i>View
                            </a>
                            <a href="edit.php?id=<?php echo $t['id']; ?>" 
                               class="flex-1 px-4 py-2 bg-green-600 text-white text-center text-sm rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($teachers) == 0): ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-chalkboard-teacher text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">No teachers found. Add your first teacher!</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

</body>
</html>
