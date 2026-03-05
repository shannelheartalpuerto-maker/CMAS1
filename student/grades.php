<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'My Grades';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Mock Data
$grades = [
    [
        'course_code' => 'CS-101',
        'course_name' => 'Introduction to Computer Science',
        'midterm' => 88,
        'final' => 92,
        'average' => 90,
        'status' => 'Passed'
    ],
    [
        'course_code' => 'IT-200',
        'course_name' => 'Networking Fundamentals',
        'midterm' => 78,
        'final' => 85,
        'average' => 81.5,
        'status' => 'Passed'
    ],
    [
        'course_code' => 'WEB-300',
        'course_name' => 'Web Development',
        'midterm' => 95,
        'final' => 98,
        'average' => 96.5,
        'status' => 'Passed'
    ]
];

function getGradeColor($grade) {
    if ($grade >= 90) return 'text-green-600 dark:text-green-400';
    if ($grade >= 80) return 'text-blue-600 dark:text-blue-400';
    if ($grade >= 75) return 'text-yellow-600 dark:text-yellow-400';
    return 'text-red-600 dark:text-red-400';
}
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Academic Record</h1>

        <!-- GPA Summary Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cumulative GPA</p>
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white">3.85</h2>
                </div>
                <div class="p-3 bg-indigo-100 dark:bg-indigo-900/30 rounded-full">
                    <i class="fas fa-chart-line text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Grades Table -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Current Semester Grades</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Course</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Midterm</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Final</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Average</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($grades as $grade): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="ml-0">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo $grade['course_code']; ?></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo $grade['course_name']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium <?php echo getGradeColor($grade['midterm']); ?>">
                                <?php echo $grade['midterm']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium <?php echo getGradeColor($grade['final']); ?>">
                                <?php echo $grade['final']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 dark:bg-gray-700 <?php echo getGradeColor($grade['average']); ?>">
                                    <?php echo $grade['average']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                    <?php echo $grade['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
