<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('faculty');
$pageTitle = 'My Classes';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <!-- Top Header -->
    <div class="hidden md:flex justify-between items-center py-4 px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">My Classes</h2>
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
        <!-- Action Bar -->
        <div class="flex justify-end mb-6">
            <button onclick="document.getElementById('course-modal').classList.remove('hidden')" class="flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                <i class="fas fa-plus mr-2"></i> Create Course
            </button>
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="courses-grid">
            <!-- Loading State -->
            <div class="col-span-full flex justify-center items-center py-12">
                <i class="fas fa-circle-notch fa-spin text-3xl text-indigo-500"></i>
                <span class="ml-3 text-gray-500 dark:text-gray-400">Loading courses...</span>
            </div>
        </div>
    </div>
</main>

<!-- Create Course Modal -->
<div id="course-modal" class="hidden fixed z-50 inset-0 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="document.getElementById('course-modal').classList.add('hidden')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="create-course-form" class="p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Create New Course</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Course Code</label>
                        <input type="text" name="code" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="IT-101">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Course Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Intro to Programming">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></textarea>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:col-start-2 sm:text-sm">
                        Create
                    </button>
                    <button type="button" onclick="document.getElementById('course-modal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-700 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Course Modal -->
<div id="edit-course-modal" class="hidden fixed z-50 inset-0 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="document.getElementById('edit-course-modal').classList.add('hidden')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="edit-course-form" class="p-6">
                <input type="hidden" name="id" id="edit-id">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Edit Course</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Course Code</label>
                        <input type="text" id="edit-code" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Course Name</label>
                        <input type="text" id="edit-name" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea id="edit-description" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Schedule</label>
                            <input type="text" id="edit-schedule" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Mon/Wed 10-12">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Room</label>
                            <input type="text" id="edit-room" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Lab 101">
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-3 sm:gap-3 sm:grid-flow-row-dense">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:col-start-3 sm:text-sm">
                        Update
                    </button>
                    <button type="button" id="delete-course-btn" class="w-full inline-flex justify-center rounded-md border border-red-300 dark:border-red-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-700 text-base font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-600 focus:outline-none sm:col-start-2 sm:text-sm">
                        Delete
                    </button>
                    <button type="button" onclick="document.getElementById('edit-course-modal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-700 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
>
<script>
    function loadCourses() {
        fetch('../api/courses.php')
            .then(res => res.json())
            .then(data => {
                const grid = document.getElementById('courses-grid');
                grid.innerHTML = '';
                
                if (data.status === 'success' && data.data.length > 0) {
                    data.data.forEach(course => {
                        const div = document.createElement('div');
                        div.className = 'bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden dashboard-card group';
                        div.innerHTML = `
                            <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-book text-4xl text-white opacity-80 group-hover:scale-110 transition-transform"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wide">${course.code}</span>
                                        <h3 class="mt-1 text-lg font-bold text-gray-900 dark:text-white">${course.name}</h3>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">${course.description || 'No description provided.'}</p>
                                <div class="mt-6 flex space-x-3">
                                    <button class="manage-btn flex-1 px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                                        Manage
                                    </button>
                                </div>
                            </div>
                        `;
                        grid.appendChild(div);
                        const manageBtn = div.querySelector('.manage-btn');
                        manageBtn._course = course;
                        manageBtn.addEventListener('click', () => openEdit(manageBtn._course));
                    });
                } else {
                    grid.innerHTML = `
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-folder-open text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                            <p class="text-gray-500 dark:text-gray-400">No courses found. Create one to get started.</p>
                        </div>
                    `;
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('courses-grid').innerHTML = `
                    <div class="col-span-full text-center text-red-500">Error loading courses. Please try again.</div>
                `;
            });
    }

    document.getElementById('create-course-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        fetch('../api/courses.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('course-modal').classList.add('hidden');
                this.reset();
                loadCourses();
            } else {
                const msg = data.message || 'Unknown error';
                alert('Error creating course: ' + msg);
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred');
        });
    });

    function openEdit(course) {
        document.getElementById('edit-id').value = course.id;
        document.getElementById('edit-code').value = course.code || '';
        document.getElementById('edit-name').value = course.name || '';
        document.getElementById('edit-description').value = course.description || '';
        document.getElementById('edit-schedule').value = course.schedule || '';
        document.getElementById('edit-room').value = course.room || '';
        document.getElementById('edit-course-modal').classList.remove('hidden');
    }

    document.getElementById('edit-course-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const payload = {
            action: 'update',
            id: document.getElementById('edit-id').value,
            code: document.getElementById('edit-code').value,
            name: document.getElementById('edit-name').value,
            description: document.getElementById('edit-description').value,
            schedule: document.getElementById('edit-schedule').value,
            room: document.getElementById('edit-room').value
        };
        fetch('../api/courses.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).then(res => res.json()).then(data => {
            if (data.status === 'success') {
                document.getElementById('edit-course-modal').classList.add('hidden');
                loadCourses();
            } else {
                alert('Error updating course: ' + (data.message || 'Unknown error'));
            }
        }).catch(() => alert('Network error'));
    });

    document.getElementById('delete-course-btn').addEventListener('click', function() {
        const id = document.getElementById('edit-id').value;
        if (!id) return;
        if (!confirm('Delete this course? This cannot be undone.')) return;
        fetch('../api/courses.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id })
        }).then(res => res.json()).then(data => {
            if (data.status === 'success') {
                document.getElementById('edit-course-modal').classList.add('hidden');
                loadCourses();
            } else {
                alert('Error deleting course: ' + (data.message || 'Unknown error'));
            }
        }).catch(() => alert('Network error'));
    });

    // Load courses on page load
    loadCourses();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
