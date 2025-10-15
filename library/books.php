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

// Handle add/edit book
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $query = "INSERT INTO books (isbn, title, author, publisher, category, quantity, available_quantity, rack_number, price)
                      VALUES (:isbn, :title, :author, :publisher, :category, :quantity, :available_quantity, :rack_number, :price)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':isbn', $_POST['isbn']);
            $stmt->bindParam(':title', $_POST['title']);
            $stmt->bindParam(':author', $_POST['author']);
            $stmt->bindParam(':publisher', $_POST['publisher']);
            $stmt->bindParam(':category', $_POST['category']);
            $stmt->bindParam(':quantity', $_POST['quantity']);
            $stmt->bindParam(':available_quantity', $_POST['quantity']);
            $stmt->bindParam(':rack_number', $_POST['rack_number']);
            $stmt->bindParam(':price', $_POST['price']);
            
            if ($stmt->execute()) {
                $success = "Book added successfully!";
            } else {
                $error = "Failed to add book.";
            }
        }
    }
}

// Get all books
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
    $query = "SELECT * FROM books WHERE title LIKE :search OR author LIKE :search OR isbn LIKE :search ORDER BY title";
    $stmt = $db->prepare($query);
    $search_param = "%{$search}%";
    $stmt->bindParam(':search', $search_param);
} else {
    $query = "SELECT * FROM books ORDER BY title";
    $stmt = $db->prepare($query);
}
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Library Books - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Library Management</h2>
                    <p class="text-sm text-gray-600">Manage book inventory</p>
                </div>
                <div class="flex space-x-2">
                    <button onclick="openAddModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-plus mr-2"></i>Add Book
                    </button>
                    <a href="issue.php" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-hand-holding mr-2"></i>Issue Book
                    </a>
                </div>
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

            <!-- Search Bar -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <form method="GET" class="flex items-center space-x-4">
                    <div class="flex-1">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                               placeholder="Search by title, author, or ISBN..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                    <?php if ($search): ?>
                    <a href="books.php" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($books as $book): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 h-32 flex items-center justify-center">
                        <i class="fas fa-book text-white text-5xl"></i>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-1 line-clamp-2"><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="text-sm text-gray-600 mb-2">by <?php echo htmlspecialchars($book['author']); ?></p>
                        
                        <div class="space-y-1 text-xs text-gray-500 mb-3">
                            <?php if ($book['isbn']): ?>
                            <p><span class="font-medium">ISBN:</span> <?php echo htmlspecialchars($book['isbn']); ?></p>
                            <?php endif; ?>
                            <p><span class="font-medium">Category:</span> <?php echo htmlspecialchars($book['category']); ?></p>
                            <p><span class="font-medium">Rack:</span> <?php echo htmlspecialchars($book['rack_number']); ?></p>
                        </div>
                        
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-sm">
                                <span class="font-semibold text-gray-700">Available:</span>
                                <span class="text-green-600 font-bold"><?php echo $book['available_quantity']; ?></span>
                                <span class="text-gray-500">/ <?php echo $book['quantity']; ?></span>
                            </div>
                            <?php if ($book['price']): ?>
                            <span class="text-sm font-semibold text-gray-700">$<?php echo number_format($book['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex space-x-2">
                            <button class="flex-1 px-3 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                                <i class="fas fa-eye mr-1"></i>View
                            </button>
                            <button class="flex-1 px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($books) == 0): ?>
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-book-open text-gray-400 text-6xl mb-4"></i>
                <p class="text-gray-600">No books found in the library.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Add Book Modal -->
<div id="addBookModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Book</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" name="title" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Author *</label>
                        <input type="text" name="author" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ISBN</label>
                        <input type="text" name="isbn"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Publisher</label>
                        <input type="text" name="publisher"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <input type="text" name="category"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                        <input type="number" name="quantity" min="1" value="1" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rack Number</label>
                        <input type="text" name="rack_number"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
                        <input type="number" name="price" step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <i class="fas fa-save mr-2"></i>Add Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addBookModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addBookModal').classList.add('hidden');
}
</script>

</body>
</html>
