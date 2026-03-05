<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('faculty');
$pageTitle = 'Attendance';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Attendance</h1>
        <?php require_once __DIR__ . '/../includes/attendance_component.php'; ?>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</main>
