<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'My Classes';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Mock Data
$courses = [
    [
        'code' => 'CS-101',
        'name' => 'Introduction to Computer Science',
        'instructor' => 'Dr. Smith',
        'progress' => 75,
        'image' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMjggMTI4Ij48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iIzRGNDZFNSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmaWxsPSIjZmZmIiBmb250LXNpemU9"NDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5DUzwvdGV4dD48L3N2Zz4='
    ],
    [
        'code' => 'IT-200',
        'name' => 'Networking Fundamentals',
        'instructor' => 'Prof. Johnson',
        'progress' => 45,
        'image' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMjggMTI4Ij48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iIzEwQjk4MSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmaWxsPSIjZmZmIiBmb250LXNpemU9"NDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JVDwvdGV4dD48L3N2Zz4='
    ],
    [
        'code' => 'WEB-300',
        'name' => 'Web Development',
        'instructor' => 'Ms. Davis',
        'progress' => 90,
        'image' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMjggMTI4Ij48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iI0Y1OUUwQiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmaWxsPSIjZmZmIiBmb250LXNpemU9"NDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5XRDwvdGV4dD48L3N2Zz4='
    ],
    [
        'code' => 'DB-400',
        'name' => 'Database Systems',
        'instructor' => 'Mr. Wilson',
        'progress' => 30,
        'image' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMjggMTI4Ij48cmVjdCB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgZmlsbD0iI0VGNDQ0NCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmaWxsPSIjZmZmIiBmb250LXNpemU9"NDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5EQjwvdGV4dD48L3N2Zz4='
    ]
];
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-dark pt-16 md:pt-0 transition-colors duration-300">
    <div class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">My Classes</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($courses as $course): ?>
            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700 dashboard-card group">
                <div class="h-36 bg-indigo-50 dark:bg-indigo-900/20 relative group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/30 transition-colors">
                    <div class="absolute -bottom-6 left-6">
                         <div class="h-20 w-20 rounded-2xl bg-white dark:bg-surface p-2 shadow-lg ring-4 ring-white dark:ring-surface transition-all">
                            <img src="<?php echo $course['image']; ?>" alt="Course Icon" class="h-full w-full rounded-xl object-cover">
                         </div>
                    </div>
                </div>
                <div class="p-6 pt-10">
                    <div class="mb-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary dark:bg-primary/20 dark:text-indigo-300">
                            <?php echo $course['code']; ?>
                        </span>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-3 mb-1"><?php echo $course['name']; ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                            <i class="fas fa-chalkboard-teacher mr-2"></i> <?php echo $course['instructor']; ?>
                        </p>
                    </div>
                    
                    <div class="mb-6">
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <span class="font-medium">Progress</span>
                            <span class="font-bold text-primary"><?php echo $course['progress']; ?>%</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-primary h-2.5 rounded-full transition-all duration-1000 ease-out" style="width: <?php echo $course['progress']; ?>%"></div>
                        </div>
                    </div>

                    <button class="w-full bg-primary hover:bg-indigo-700 text-white py-3 px-4 rounded-xl text-sm font-medium transition-all transform hover:translate-y-px shadow-lg hover:shadow-indigo-500/30 flex justify-center items-center">
                        <span>View Course</span>
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
