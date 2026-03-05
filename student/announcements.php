<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'Announcements';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Mock Data
$announcements = [
    [
        'id' => 1,
        'title' => 'Campus Maintenance Scheduled',
        'author' => 'System Admin',
        'date' => '2026-01-22',
        'content' => 'The campus network will be undergoing maintenance on Saturday, Jan 25th from 10:00 PM to 2:00 AM. Please save your work.',
        'priority' => 'High',
        'category' => 'System'
    ],
    [
        'id' => 2,
        'title' => 'Welcome to the New Semester!',
        'author' => 'Dean of Students',
        'date' => '2026-01-15',
        'content' => 'We are excited to welcome everyone back! Please make sure to check your course schedules and updated lab hours.',
        'priority' => 'Normal',
        'category' => 'General'
    ],
    [
        'id' => 3,
        'title' => 'CS-101 Lecture Cancelled',
        'author' => 'Dr. Smith',
        'date' => '2026-01-24',
        'content' => 'Due to unforeseen circumstances, today\'s CS-101 lecture is cancelled. Please review Chapter 4 in the textbook.',
        'priority' => 'Urgent',
        'category' => 'Course'
    ]
];

function getPriorityBadge($priority) {
    switch ($priority) {
        case 'Urgent':
        case 'High':
            return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
        case 'Normal':
            return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300';
        default:
            return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    }
}
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Announcements</h1>

        <div class="space-y-6">
            <?php foreach ($announcements as $announcement): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm hover:shadow-md transition-shadow p-6 border-l-4 <?php echo $announcement['priority'] === 'Urgent' || $announcement['priority'] === 'High' ? 'border-red-500' : 'border-blue-500'; ?>">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <?php echo $announcement['category']; ?>
                            </span>
                            <span class="text-xs font-semibold px-2 py-1 rounded <?php echo getPriorityBadge($announcement['priority']); ?>">
                                <?php echo $announcement['priority']; ?>
                            </span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white"><?php echo $announcement['title']; ?></h2>
                    </div>
                    <span class="text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                        <?php echo date('M d, Y', strtotime($announcement['date'])); ?>
                    </span>
                </div>
                
                <p class="text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                    <?php echo $announcement['content']; ?>
                </p>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex items-center space-x-2">
                        <div class="h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 text-xs font-bold">
                            <?php echo substr($announcement['author'], 0, 1); ?>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo $announcement['author']; ?></span>
                    </div>
                    <button class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 text-sm font-medium">
                        Read More
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
