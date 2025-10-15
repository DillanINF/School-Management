<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get pending fees
$pending_fees = [];
try {
    $query = "SELECT fa.*, s.student_id, s.first_name, s.last_name, ft.fee_name
              FROM fee_assignments fa
              JOIN students s ON fa.student_id = s.id
              JOIN fee_types ft ON fa.fee_type_id = ft.id
              WHERE fa.status = 'pending'
              ORDER BY fa.due_date ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $pending_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $pending_fees = [];
}

$page_title = 'Pending Fees - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Pending Fees</h2>
                    <p class="text-sm text-gray-600">View all pending fee payments</p>
                </div>
                <a href="collect.php" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-dollar-sign mr-2"></i>Collect Fee
                </a>
            </div>
        </header>

        <main class="p-6">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fee Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($pending_fees) > 0): ?>
                                <?php foreach ($pending_fees as $fee): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($fee['student_id']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($fee['fee_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">$<?php echo number_format($fee['amount'], 2); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo date('M d, Y', strtotime($fee['due_date'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="collect.php?student_id=<?php echo $fee['student_id']; ?>" class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-dollar-sign mr-1"></i>Collect
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                                        <p>No pending fees!</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
