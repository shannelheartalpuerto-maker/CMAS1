<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'Assignments';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Mock Data
$assignments = [
    [
        'id' => 1,
        'course' => 'CS-101',
        'title' => 'Database Schema Design',
        'due_date' => '2026-01-28',
        'status' => 'Pending',
        'description' => 'Create a normalized database schema for a library management system.'
    ],
    [
        'id' => 2,
        'course' => 'IT-200',
        'title' => 'Network Packet Analysis',
        'due_date' => '2026-02-05',
        'status' => 'In Progress',
        'description' => 'Capture and analyze network packets using Wireshark.'
    ],
    [
        'id' => 3,
        'course' => 'WEB-300',
        'title' => 'Portfolio Website',
        'due_date' => '2026-01-20',
        'status' => 'Submitted',
        'description' => 'Build a responsive personal portfolio website using HTML, CSS, and JS.'
    ]
];

function getStatusColor($status) {
    switch ($status) {
        case 'Pending': return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300';
        case 'In Progress': return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300';
        case 'Submitted': return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300';
        case 'Overdue': return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
        default: return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    }
}
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Assignments</h1>

        <div class="grid gap-6">
            <?php foreach ($assignments as $assignment): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 <?php echo $assignment['status'] === 'Submitted' ? 'border-green-500' : ($assignment['status'] === 'Overdue' ? 'border-red-500' : 'border-indigo-500'); ?>">
                <div class="flex flex-col md:flex-row justify-between md:items-start">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="text-xs font-semibold px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <?php echo $assignment['course']; ?>
                            </span>
                            <span class="text-xs font-semibold px-2 py-1 rounded <?php echo getStatusColor($assignment['status']); ?>">
                                <?php echo $assignment['status']; ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?php echo $assignment['title']; ?></h3>
                        <p class="text-gray-600 dark:text-gray-300 mt-2 text-sm"><?php echo $assignment['description']; ?></p>
                    </div>
                    <div class="flex flex-col items-end min-w-[140px]">
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            Due: <span class="font-medium <?php echo strtotime($assignment['due_date']) < time() && $assignment['status'] !== 'Submitted' ? 'text-red-600' : 'text-gray-800 dark:text-white'; ?>">
                                <?php echo date('M d, Y', strtotime($assignment['due_date'])); ?>
                            </span>
                        </div>
                        <?php if ($assignment['status'] !== 'Submitted'): ?>
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-md text-sm font-medium transition-colors w-full md:w-auto">
                                <i class="fas fa-upload mr-2"></i> Submit
                            </button>
                        <?php else: ?>
                            <button class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white py-2 px-4 rounded-md text-sm font-medium transition-colors w-full md:w-auto">
                                <i class="fas fa-eye mr-2"></i> View Submission
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
