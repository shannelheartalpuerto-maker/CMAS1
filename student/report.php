<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'Student Report';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
  <div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Student Report</h1>
    <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
          <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
            <i class="fas fa-file-alt"></i>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">Overview</h3>
        </div>
      </div>
      <p class="text-gray-600 dark:text-gray-300">No report content yet. This page is ready for your student report details.</p>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
