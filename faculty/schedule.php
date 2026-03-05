<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('faculty');
$pageTitle = 'My Schedule';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <div class="hidden md:flex justify-between items-center py-4 px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Class Schedule</h2>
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
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Today's Schedule</h3>
            <div id="schedule-list" class="space-y-4">
                 <!-- Loading State -->
                <div class="flex justify-center items-center py-12">
                    <i class="fas fa-circle-notch fa-spin text-3xl text-indigo-500"></i>
                    <span class="ml-3 text-gray-500 dark:text-gray-400">Loading schedule...</span>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('/api/faculty_stats.php')
            .then(res => res.json())
            .then(result => {
                const list = document.getElementById('schedule-list');
                list.innerHTML = '';
                
                if (result.status === 'success' && result.data.schedule && result.data.schedule.length > 0) {
                    result.data.schedule.forEach(cls => {
                        const div = document.createElement('div');
                        div.className = 'flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-l-4 border-indigo-500';
                        div.innerHTML = `
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white">${cls.code} - ${cls.name}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-map-marker-alt mr-1"></i> ${cls.room}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-indigo-600 dark:text-indigo-400">${cls.schedule}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">${cls.student_count} Students</p>
                            </div>
                        `;
                        list.appendChild(div);
                    });
                } else {
                    list.innerHTML = `
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            No classes scheduled for today.
                        </div>
                    `;
                }
            })
            .catch(err => {
                document.getElementById('schedule-list').innerHTML = `
                    <div class="text-center text-red-500">Error loading schedule</div>
                `;
            });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
