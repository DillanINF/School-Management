<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';
$student_data = null;

// Search for student
if (isset($_GET['student_id']) && !empty($_GET['student_id'])) {
    $search_id = $_GET['student_id'];
    
    $query = "SELECT s.*, CONCAT(p.first_name, ' ', p.last_name) as parent_name
              FROM students s
              LEFT JOIN parents p ON s.parent_id = p.id
              WHERE s.student_id = :student_id OR s.id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':student_id', $search_id);
    $stmt->bindParam(':id', $search_id);
    $stmt->execute();
    $student_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($student_data) {
        // Get pending fees
        $fee_query = "SELECT fa.*, ft.fee_name, ft.description
                      FROM fee_assignments fa
                      JOIN fee_types ft ON fa.fee_type_id = ft.id
                      WHERE fa.student_id = :student_id AND fa.status IN ('pending', 'overdue')
                      ORDER BY fa.due_date";
        $stmt = $db->prepare($fee_query);
        $stmt->bindParam(':student_id', $student_data['id']);
        $stmt->execute();
        $pending_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get payment history
        $history_query = "SELECT fp.*, ft.fee_name, fa.amount as original_amount
                          FROM fee_payments fp
                          JOIN fee_assignments fa ON fp.fee_assignment_id = fa.id
                          JOIN fee_types ft ON fa.fee_type_id = ft.id
                          WHERE fa.student_id = :student_id
                          ORDER BY fp.payment_date DESC
                          LIMIT 10";
        $stmt = $db->prepare($history_query);
        $stmt->bindParam(':student_id', $student_data['id']);
        $stmt->execute();
        $payment_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Process payment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fee_assignment_id = $_POST['fee_assignment_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_method = $_POST['payment_method'];
    $payment_date = $_POST['payment_date'];
    $transaction_id = $_POST['transaction_id'] ?? null;
    
    // Generate receipt number
    $year = date('Y');
    $query = "SELECT MAX(CAST(SUBSTRING(receipt_number, -6) AS UNSIGNED)) as max_receipt 
              FROM fee_payments WHERE receipt_number LIKE 'RCP{$year}%'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $next_receipt = ($result['max_receipt'] ?? 0) + 1;
    $receipt_number = 'RCP' . $year . str_pad($next_receipt, 6, '0', STR_PAD_LEFT);
    
    try {
        $db->beginTransaction();
        
        // Insert payment
        $insert_query = "INSERT INTO fee_payments 
                        (fee_assignment_id, amount_paid, payment_date, payment_method, transaction_id, receipt_number, collected_by)
                        VALUES (:fee_assignment_id, :amount_paid, :payment_date, :payment_method, :transaction_id, :receipt_number, :collected_by)";
        $stmt = $db->prepare($insert_query);
        $stmt->bindParam(':fee_assignment_id', $fee_assignment_id);
        $stmt->bindParam(':amount_paid', $amount_paid);
        $stmt->bindParam(':payment_date', $payment_date);
        $stmt->bindParam(':payment_method', $payment_method);
        $stmt->bindParam(':transaction_id', $transaction_id);
        $stmt->bindParam(':receipt_number', $receipt_number);
        $stmt->bindParam(':collected_by', $_SESSION['user_id']);
        $stmt->execute();
        
        // Check if fee is fully paid
        $check_query = "SELECT fa.amount, 
                        COALESCE(SUM(fp.amount_paid), 0) as total_paid
                        FROM fee_assignments fa
                        LEFT JOIN fee_payments fp ON fa.id = fp.fee_assignment_id
                        WHERE fa.id = :fee_assignment_id
                        GROUP BY fa.id";
        $stmt = $db->prepare($check_query);
        $stmt->bindParam(':fee_assignment_id', $fee_assignment_id);
        $stmt->execute();
        $fee_check = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Update fee status if fully paid
        if ($fee_check['total_paid'] >= $fee_check['amount']) {
            $update_query = "UPDATE fee_assignments SET status = 'paid' WHERE id = :fee_assignment_id";
            $stmt = $db->prepare($update_query);
            $stmt->bindParam(':fee_assignment_id', $fee_assignment_id);
            $stmt->execute();
        }
        
        $db->commit();
        $success = "Payment collected successfully! Receipt Number: " . $receipt_number;
        
        // Refresh page to show updated data
        header("Location: collect.php?student_id=" . $_POST['student_id'] . "&success=" . urlencode($success));
        exit();
        
    } catch (Exception $e) {
        $db->rollBack();
        $error = "Failed to process payment: " . $e->getMessage();
    }
}

if (isset($_GET['success'])) {
    $success = $_GET['success'];
}

$page_title = 'Collect Fee - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Collect Fee</h2>
                    <p class="text-sm text-gray-600">Process student fee payments</p>
                </div>
                <div class="flex space-x-2">
                    <a href="pending.php" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Pending Fees
                    </a>
                    <a href="history.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-history mr-2"></i>Payment History
                    </a>
                </div>
            </div>
        </header>

        <main class="p-6">
            <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                    <p class="text-green-700"><?php echo htmlspecialchars($success); ?></p>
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

            <!-- Search Student -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Search Student</h3>
                <form method="GET" class="flex items-center space-x-4">
                    <div class="flex-1">
                        <input type="text" name="student_id" required
                               placeholder="Enter Student ID or Name..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </form>
            </div>

            <?php if ($student_data): ?>
            <!-- Student Info -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Student ID</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($student_data['student_id']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($student_data['first_name'] . ' ' . $student_data['last_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Parent/Guardian</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($student_data['parent_name'] ?? '-'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Pending Fees -->
            <div class="bg-white rounded-lg shadow-lg mb-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Pending Fees</h3>
                </div>
                <?php if (count($pending_fees) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fee Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($pending_fees as $fee): 
                                $is_overdue = strtotime($fee['due_date']) < time();
                            ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($fee['fee_name']); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($fee['description']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    $<?php echo number_format($fee['amount'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M d, Y', strtotime($fee['due_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo $is_overdue ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo $is_overdue ? 'Overdue' : 'Pending'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="openPaymentModal(<?php echo htmlspecialchars(json_encode($fee)); ?>, <?php echo $student_data['id']; ?>)" 
                                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                                        <i class="fas fa-dollar-sign mr-1"></i>Collect
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
                    <p class="text-gray-600">No pending fees for this student!</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Payment History -->
            <?php if (count($payment_history) > 0): ?>
            <div class="bg-white rounded-lg shadow-lg">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Payment History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Receipt No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fee Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($payment_history as $payment): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($payment['receipt_number']); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?php echo htmlspecialchars($payment['fee_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                    $<?php echo number_format($payment['amount_paid'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M d, Y', strtotime($payment['payment_date'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">Enter a student ID to view and collect fees.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Collect Fee Payment</h3>
            <form method="POST" id="paymentForm">
                <input type="hidden" name="fee_assignment_id" id="fee_assignment_id">
                <input type="hidden" name="student_id" id="modal_student_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fee Type</label>
                    <p class="text-sm text-gray-900 font-semibold" id="modal_fee_name"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                    <input type="number" name="amount_paid" id="amount_paid" step="0.01" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Date *</label>
                    <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                    <select name="payment_method" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="online">Online Payment</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID (Optional)</label>
                    <input type="text" name="transaction_id"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closePaymentModal()" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i>Collect Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openPaymentModal(fee, studentId) {
    document.getElementById('fee_assignment_id').value = fee.id;
    document.getElementById('modal_student_id').value = studentId;
    document.getElementById('modal_fee_name').textContent = fee.fee_name;
    document.getElementById('amount_paid').value = fee.amount;
    document.getElementById('paymentModal').classList.remove('hidden');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}
</script>

</body>
</html>
