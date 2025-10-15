<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /native/index.php");
    exit();
}

$page_title = 'Delete Student - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Delete Student</h2>
                    <p class="text-sm text-gray-600">Delete student record</p>
                </div>
            </div>
        </header>

        <main class="p-6">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="text-center py-12">
                    <i class="fas fa-tools text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Page Under Construction</h3>
                    <p class="text-gray-600">This student delete page is being developed.</p>
                    <a href="/native/dashboard.php" class="inline-block mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <i class="fas fa-home mr-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>