<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('faculty');
$pageTitle = 'Grade Submission';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <!-- Header -->
    <div class="hidden md:flex justify-between items-center py-4 px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Grade Submission</h2>
        <!-- User Menu (Same as other pages) -->
        <div class="flex items-center space-x-4">
            <button onclick="toggleTheme()" class="p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-moon dark:hidden"></i>
                <i class="fas fa-sun hidden dark:inline"></i>
            </button>
            <div class="relative">
                <button class="flex items-center space-x-2 text-gray-700 dark:text-gray-200 focus:outline-none">
                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 text-center">
            <div class="mb-4">
                <i class="fas fa-marker text-indigo-500 text-5xl"></i>
            </div>
            <h3 class="text-xl font-medium text-gray-900 dark:text-white mb-2">Grade Submission Module</h3>
            <p class="text-gray-500 dark:text-gray-400">Select a course to manage grades.</p>
            
            <div class="mt-8">
                <a href="courses.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                    View Courses
                </a>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
