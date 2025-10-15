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

// Handle add announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $query = "INSERT INTO announcements (title, content, announcement_type, target_audience, created_by)
              VALUES (:title, :content, :announcement_type, :target_audience, :created_by)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':title', $_POST['title']);
    $stmt->bindParam(':content', $_POST['content']);
    $stmt->bindParam(':announcement_type', $_POST['announcement_type']);
    $stmt->bindParam(':target_audience', $_POST['target_audience']);
    $stmt->bindParam(':created_by', $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $success = "Announcement posted successfully!";
    } else {
        $error = "Failed to post announcement.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $query = "DELETE FROM announcements WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['delete']);
    if ($stmt->execute()) {
        $success = "Announcement deleted successfully!";
    }
}

// Get all announcements
$query = "SELECT a.*, u.email as created_by_email 
          FROM announcements a 
          LEFT JOIN users u ON a.created_by = u.id 
          ORDER BY a.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Announcements - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Announcements</h2>
                    <p class="text-sm text-gray-600">Manage school announcements</p>
                </div>
                <button onclick="openAddModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i>New Announcement
                </button>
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

            <!-- Announcements List -->
            <div class="space-y-4">
                <?php foreach ($announcements as $announcement): 
                    $type_colors = [
                        'general' => 'blue',
                        'urgent' => 'red',
                        'academic' => 'green',
                        'administrative' => 'purple'
                    ];
                    $color = $type_colors[$announcement['announcement_type']] ?? 'gray';
                ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="border-l-4 border-<?php echo $color; ?>-500">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-xl font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($announcement['title']); ?>
                                        </h3>
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800">
                                            <?php echo ucfirst($announcement['announcement_type']); ?>
                                        </span>
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            <?php echo ucfirst($announcement['target_audience']); ?>
                                        </span>
                                    </div>
                                    <p class="text-gray-600 whitespace-pre-line"><?php echo htmlspecialchars($announcement['content']); ?></p>
                                </div>
                                <div class="flex items-center space-x-2 ml-4">
                                    <a href="?delete=<?php echo $announcement['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this announcement?')"
                                       class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-user mr-2"></i>
                                <span class="mr-4"><?php echo htmlspecialchars($announcement['created_by_email']); ?></span>
                                <i class="fas fa-clock mr-2"></i>
                                <span><?php echo date('F j, Y \a\t g:i A', strtotime($announcement['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (count($announcements) == 0): ?>
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-bullhorn text-gray-400 text-6xl mb-4"></i>
                    <p class="text-gray-600">No announcements yet. Create your first announcement!</p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Add Announcement Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Create New Announcement</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" name="title" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                        <textarea name="content" rows="6" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                            <select name="announcement_type" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="general">General</option>
                                <option value="urgent">Urgent</option>
                                <option value="academic">Academic</option>
                                <option value="administrative">Administrative</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Target Audience *</label>
                            <select name="target_audience" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="all">All</option>
                                <option value="students">Students</option>
                                <option value="teachers">Teachers</option>
                                <option value="parents">Parents</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <i class="fas fa-paper-plane mr-2"></i>Post Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}
</script>

</body>
</html>
