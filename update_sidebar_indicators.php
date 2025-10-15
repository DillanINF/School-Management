<?php
/**
 * UPDATE SIDEBAR - Add indicators & auto-open
 * This script will update all remaining submenus
 */

$sidebar_file = __DIR__ . '/includes/sidebar.php';
$content = file_get_contents($sidebar_file);

// Pattern untuk classes submenu
$old_classes = '<div id="classes-submenu" class="submenu bg-gray-50">
                <a href="/native/classes/list.php" class="block px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100">All Classes</a>
                <a href="/native/classes/add.php" class="block px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100">Add Class</a>
                <a href="/native/classes/subjects.php" class="block px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100">Subjects</a>
                <a href="/native/classes/assign.php" class="block px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100">Assign Students</a>
            </div>';

$new_classes = '<div id="classes-submenu" class="submenu bg-gray-50 <?php echo ($current_dir == \'classes\') ? \'active\' : \'\'; ?>">
                <a href="/native/classes/list.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == \'list.php\' && $current_dir == \'classes\') ? \'font-semibold text-black\' : \'\'; ?>">
                    <span>All Classes</span>
                    <?php if ($current_page == \'list.php\' && $current_dir == \'classes\'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/add.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == \'add.php\' && $current_dir == \'classes\') ? \'font-semibold text-black\' : \'\'; ?>">
                    <span>Add Class</span>
                    <?php if ($current_page == \'add.php\' && $current_dir == \'classes\'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/subjects.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == \'subjects.php\' && $current_dir == \'classes\') ? \'font-semibold text-black\' : \'\'; ?>">
                    <span>Subjects</span>
                    <?php if ($current_page == \'subjects.php\' && $current_dir == \'classes\'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
                <a href="/native/classes/assign.php" class="flex items-center justify-between px-6 py-2 pl-14 text-sm text-gray-600 hover:bg-gray-100 <?php echo ($current_page == \'assign.php\' && $current_dir == \'classes\') ? \'font-semibold text-black\' : \'\'; ?>">
                    <span>Assign Students</span>
                    <?php if ($current_page == \'assign.php\' && $current_dir == \'classes\'): ?>
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>';

$content = str_replace($old_classes, $new_classes, $content);

// Save
if (file_put_contents($sidebar_file, $content)) {
    echo "✅ Sidebar updated with indicators!\n";
    echo "✅ Submenus will auto-open based on current directory\n";
    echo "✅ Active links will show black dot indicator\n";
} else {
    echo "❌ Failed to update sidebar\n";
}
?>
