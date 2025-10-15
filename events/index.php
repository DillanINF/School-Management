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

// Handle add event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $query = "INSERT INTO events (title, description, event_date, start_time, end_time, location, event_type, target_audience, created_by)
              VALUES (:title, :description, :event_date, :start_time, :end_time, :location, :event_type, :target_audience, :created_by)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':title', $_POST['title']);
    $stmt->bindParam(':description', $_POST['description']);
    $stmt->bindParam(':event_date', $_POST['event_date']);
    $stmt->bindParam(':start_time', $_POST['start_time']);
    $stmt->bindParam(':end_time', $_POST['end_time']);
    $stmt->bindParam(':location', $_POST['location']);
    $stmt->bindParam(':event_type', $_POST['event_type']);
    $stmt->bindParam(':target_audience', $_POST['target_audience']);
    $stmt->bindParam(':created_by', $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $success = "Event created successfully!";
    } else {
        $error = "Failed to create event.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $query = "DELETE FROM events WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['delete']);
    if ($stmt->execute()) {
        $success = "Event deleted successfully!";
    }
}

// Get all events
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'upcoming';
$today = date('Y-m-d');

if ($filter == 'upcoming') {
    $query = "SELECT * FROM events WHERE event_date >= :today ORDER BY event_date ASC";
} elseif ($filter == 'past') {
    $query = "SELECT * FROM events WHERE event_date < :today ORDER BY event_date DESC";
} else {
    $query = "SELECT * FROM events ORDER BY event_date DESC";
}

$stmt = $db->prepare($query);
if ($filter != 'all') {
    $stmt->bindParam(':today', $today);
}
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Events Calendar - School Management System';
include '../includes/header.php';
?>

<div class="flex h-screen overflow-hidden">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="flex-1 overflow-x-hidden overflow-y-auto ml-64">
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Events Calendar</h2>
                    <p class="text-sm text-gray-600">Manage school events and activities</p>
                </div>
                <button onclick="openAddModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i>New Event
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

            <!-- Filter Tabs -->
            <div class="bg-white rounded-lg shadow-lg mb-6">
                <div class="flex border-b">
                    <a href="?filter=upcoming" class="px-6 py-3 <?php echo $filter == 'upcoming' ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold' : 'text-gray-600 hover:text-gray-800'; ?>">
                        <i class="fas fa-calendar-plus mr-2"></i>Upcoming Events
                    </a>
                    <a href="?filter=past" class="px-6 py-3 <?php echo $filter == 'past' ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold' : 'text-gray-600 hover:text-gray-800'; ?>">
                        <i class="fas fa-history mr-2"></i>Past Events
                    </a>
                    <a href="?filter=all" class="px-6 py-3 <?php echo $filter == 'all' ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold' : 'text-gray-600 hover:text-gray-800'; ?>">
                        <i class="fas fa-calendar mr-2"></i>All Events
                    </a>
                </div>
            </div>

            <!-- Events Timeline -->
            <div class="space-y-6">
                <?php 
                $current_month = '';
                foreach ($events as $event): 
                    $event_month = date('F Y', strtotime($event['event_date']));
                    if ($event_month != $current_month) {
                        $current_month = $event_month;
                        echo '<div class="flex items-center my-6"><div class="flex-1 border-t border-gray-300"></div><span class="px-4 text-lg font-semibold text-gray-600">' . $current_month . '</span><div class="flex-1 border-t border-gray-300"></div></div>';
                    }
                    
                    $type_icons = [
                        'academic' => 'fa-book',
                        'cultural' => 'fa-masks-theater',
                        'sports' => 'fa-basketball-ball',
                        'holiday' => 'fa-umbrella-beach',
                        'meeting' => 'fa-users',
                        'other' => 'fa-calendar'
                    ];
                    $type_colors = [
                        'academic' => 'blue',
                        'cultural' => 'purple',
                        'sports' => 'green',
                        'holiday' => 'orange',
                        'meeting' => 'red',
                        'other' => 'gray'
                    ];
                    $icon = $type_icons[$event['event_type']] ?? 'fa-calendar';
                    $color = $type_colors[$event['event_type']] ?? 'gray';
                    $is_past = strtotime($event['event_date']) < time();
                ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden <?php echo $is_past ? 'opacity-75' : ''; ?>">
                    <div class="flex">
                        <div class="w-24 bg-<?php echo $color; ?>-500 flex flex-col items-center justify-center text-white p-4">
                            <span class="text-3xl font-bold"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                            <span class="text-xs uppercase"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                        </div>
                        <div class="flex-1 p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <i class="fas <?php echo $icon; ?> text-<?php echo $color; ?>-500"></i>
                                        <h3 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($event['title']); ?></h3>
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800">
                                            <?php echo ucfirst($event['event_type']); ?>
                                        </span>
                                    </div>
                                    <?php if ($event['description']): ?>
                                    <p class="text-gray-600 mb-3"><?php echo htmlspecialchars($event['description']); ?></p>
                                    <?php endif; ?>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                                        <?php if ($event['start_time']): ?>
                                        <div>
                                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                                            <span><?php echo date('g:i A', strtotime($event['start_time'])); ?></span>
                                            <?php if ($event['end_time']): ?>
                                            <span> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($event['location']): ?>
                                        <div>
                                            <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                                            <span><?php echo htmlspecialchars($event['location']); ?></span>
                                        </div>
                                        <?php endif; ?>
                                        <div>
                                            <i class="fas fa-users mr-2 text-gray-400"></i>
                                            <span><?php echo ucfirst($event['target_audience']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <a href="?delete=<?php echo $event['id']; ?>&filter=<?php echo $filter; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this event?')"
                                       class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (count($events) == 0): ?>
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-calendar-times text-gray-400 text-6xl mb-4"></i>
                    <p class="text-gray-600">No <?php echo $filter; ?> events found.</p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Add Event Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Create New Event</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Title *</label>
                        <input type="text" name="title" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Date *</label>
                            <input type="date" name="event_date" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                            <input type="time" name="start_time"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                            <input type="time" name="end_time"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" name="location"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Type *</label>
                            <select name="event_type" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="academic">Academic</option>
                                <option value="cultural">Cultural</option>
                                <option value="sports">Sports</option>
                                <option value="holiday">Holiday</option>
                                <option value="meeting">Meeting</option>
                                <option value="other">Other</option>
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
                        <i class="fas fa-calendar-plus mr-2"></i>Create Event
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
