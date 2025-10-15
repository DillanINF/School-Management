<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /native/index.php");
    exit();
}

$page_title = 'Student Admissions - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64 bg-white">
        <!-- Header - Minimalist -->
        <header class="bg-white border-b border-gray-200">
            <div class="px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-black tracking-tight">Student Admissions</h1>
                        <p class="text-sm text-gray-600 mt-1">Manage student admission process</p>
                    </div>
                    <button class="px-6 py-2.5 bg-black text-white text-sm font-medium hover:bg-gray-800 transition">
                        <i class="fas fa-plus mr-2"></i>Add New
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content - Minimalist -->
        <main class="p-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="stat-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total</p>
                            <p class="text-3xl font-bold text-black">0</p>
                        </div>
                        <div class="w-12 h-12 bg-black rounded flex items-center justify-center">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Active</p>
                            <p class="text-3xl font-bold text-black">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-check text-black text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Pending</p>
                            <p class="text-3xl font-bold text-black">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-clock text-black text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">This Month</p>
                            <p class="text-3xl font-bold text-black">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-calendar text-black text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="card-minimal p-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <input type="text" placeholder="Search..." 
                               class="w-full px-4 py-2.5 input-minimal text-sm">
                    </div>
                    <button class="px-6 py-2.5 bg-black text-white text-sm font-medium hover:bg-gray-800 transition">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                    <button class="px-6 py-2.5 btn-white text-sm font-medium">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                </div>
            </div>

            <!-- Table - Minimalist -->
            <div class="table-minimal overflow-hidden">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-user-plus text-6xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-600 text-sm">No data available</p>
                                    <p class="text-gray-400 text-xs mt-1">Start by adding new admissions</p>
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
</html>