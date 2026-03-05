<?php
// Define menu items based on role
$role = $user['role'] ?? 'guest';
$menuItems = [];

switch ($role) {
    case 'student':
        // student menu with logical sections to mimic admin layout
        $menuItems = [
            ['label' => 'Dashboard', 'url' => '../student/dashboard.php', 'icon' => 'fa-home', 'section' => 'MENU'],
            ['label' => 'My Usage', 'url' => '../student/usage.php', 'icon' => 'fa-chart-bar', 'section' => 'LEARNING'],
            ['label' => 'My Courses', 'url' => '../student/courses.php', 'icon' => 'fa-book', 'section' => 'LEARNING'],
            ['label' => 'Student Report', 'url' => '../student/report.php', 'icon' => 'fa-file-alt', 'section' => 'REPORTS'],
            ['label' => 'Assignments', 'url' => '../student/assignments.php', 'icon' => 'fa-tasks', 'section' => 'ACTIVITIES'],
            ['label' => 'Announcements', 'url' => '../student/announcements.php', 'icon' => 'fa-bullhorn', 'section' => 'ACTIVITIES'],
        ];
        break;
    case 'faculty':
    case 'instructor': // Handle both just in case
        $menuItems = [
            ['id' => 'dashboard', 'label' => 'Dashboard', 'url' => '../faculty/dashboard.php', 'icon' => 'fa-chalkboard-teacher', 'section' => 'MENU'],
            ['id' => 'monitor', 'label' => 'Classroom Monitor', 'url' => '../faculty/dashboard.php', 'icon' => 'fa-desktop', 'section' => 'MANAGEMENT'],
            ['id' => 'attendance', 'label' => 'Attendance', 'url' => '../faculty/attendance.php', 'icon' => 'fa-clipboard-check', 'section' => 'MANAGEMENT'],
            ['id' => 'courses', 'label' => 'My Classes', 'url' => '../faculty/courses.php', 'icon' => 'fa-users', 'badge' => true, 'section' => 'MANAGEMENT'],
            ['id' => 'schedule', 'label' => 'Schedule', 'url' => '../faculty/schedule.php', 'icon' => 'fa-calendar-alt', 'badge' => true, 'section' => 'MANAGEMENT'],
        ];
        break;
    case 'admin':
        $menuItems = [
            ['label' => 'Dashboard', 'url' => '../admin/dashboard.php', 'icon' => 'fa-tachometer-alt', 'section' => 'MENU'],
            ['label' => 'Real-time Monitoring', 'url' => '../admin/monitoring.php', 'icon' => 'fa-desktop', 'section' => 'MANAGEMENT'],
            ['label' => 'Attendance Scanner', 'url' => '../admin/attendance.php', 'icon' => 'fa-qrcode', 'section' => 'MANAGEMENT'],
            ['label' => 'User Management', 'url' => '../admin/users.php', 'icon' => 'fa-users-cog', 'section' => 'MANAGEMENT'],
            ['label' => 'Reports', 'url' => '../admin/reports.php', 'icon' => 'fa-file-alt', 'section' => 'MANAGEMENT'],
            ['label' => 'Audit Logs', 'url' => '../admin/logs.php', 'icon' => 'fa-history', 'section' => 'LOGS'],
            ['label' => 'System Config', 'url' => '../admin/settings.php', 'icon' => 'fa-cogs', 'section' => 'SETTINGS'],
        ];
        break;
}

$currentPage = $_SERVER['REQUEST_URI'];

// Build sections
$sections = [];
// treat any user who may define section keys the same way, including students
if (in_array($role, ['admin','faculty','instructor','student'])) {
    foreach ($menuItems as $mi) {
        $sec = $mi['section'] ?? 'MENU';
        if (!isset($sections[$sec])) $sections[$sec] = [];
        $sections[$sec][] = $mi;
    }
} else {
    $sections = ['MENU' => $menuItems];
}
?>

<!-- Sidebar -->
<aside class="sidebar bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col h-full hidden md:flex">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
            <i class="fas fa-network-wired mr-2"></i> CLMAS
        </span>
    </div>

    <!-- User Profile Summary -->
    <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
        <div class="flex items-center space-x-3">
            <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-300 font-bold">
                <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?php echo htmlspecialchars($role); ?></p>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-4">
        <?php foreach ($sections as $sectionLabel => $items): ?>
            <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-400"><?php echo $sectionLabel; ?></div>
            <ul class="space-y-1 px-2">
                <?php foreach ($items as $item): ?>
                    <?php 
                    $isActive = strpos($currentPage, $item['url']) !== false && $item['url'] !== '#';
                    $activeClass = $isActive 
                        ? 'bg-sky-100 text-sky-700 border border-sky-200 shadow-md dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-800 dark:shadow-sky-900/20' 
                        : 'text-gray-200 hover:text-white hover:bg-white/10 backdrop-blur hover:shadow-lg hover:translate-x-1 dark:text-gray-300';
                    ?>
                    <li>
                        <a href="<?php echo $item['url']; ?>" 
                           id="nav-<?php echo $item['id'] ?? uniqid(); ?>"
                           aria-current="<?php echo $isActive ? 'page' : 'false'; ?>"
                           class="group flex items-center justify-between px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out focus:outline-none <?php echo $activeClass; ?>">
                            <div class="flex items-center">
                                <i class="fas <?php echo $item['icon']; ?> mr-3 w-5 text-center transition-transform group-hover:scale-110"></i>
                                <span><?php echo $item['label']; ?></span>
                            </div>
                            <?php if (isset($item['badge']) && $item['badge']): ?>
                                <span class="nav-badge ml-auto inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full opacity-0 transition-opacity duration-300" data-target="<?php echo $item['id']; ?>">
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </nav>

    <?php if (in_array(($role ?? ''), ['admin','faculty','instructor','student'])): ?>
    <div class="mt-auto p-4 border-t border-gray-200 dark:border-gray-700">
        <a href="../api/logout.php" class="flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700 rounded-md dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
            <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
            Logout
        </a>
    </div>
    <?php endif; ?>
</aside>

<script></script>

<!-- Mobile Header (Hamburger) -->
<div class="fixed top-0 left-0 right-0 h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between px-4 md:hidden z-30">
    <div class="flex items-center">
        <button id="open-sidebar" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 focus:outline-none p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700" aria-label="Open sidebar">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <span class="ml-4 text-xl font-bold text-indigo-600 dark:text-indigo-400">CLMAS</span>
    </div>
    <div class="flex items-center">
        <!-- Optional: Mobile Profile/Actions -->
        <div class="h-8 w-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-300 font-bold text-xs">
            <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-75 z-40 hidden md:hidden transition-opacity duration-300 ease-in-out opacity-0" aria-hidden="true"></div>

<!-- Mobile Sidebar Drawer -->
<div id="mobile-sidebar" class="fixed inset-y-0 left-0 flex flex-col w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform -translate-x-full transition-transform duration-300 ease-in-out z-50 md:hidden shadow-xl">
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
            <i class="fas fa-network-wired mr-2"></i> CLMAS
        </span>
        <button id="close-sidebar" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 focus:outline-none p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
    
    <!-- Mobile User Info -->
    <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
        <div class="flex items-center space-x-3">
            <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-300 font-bold">
                <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?php echo htmlspecialchars($role); ?></p>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-4">
        <?php foreach ($sections as $sectionLabel => $items): ?>
            <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-400"><?php echo $sectionLabel; ?></div>
            <ul class="space-y-1 px-2">
                <?php foreach ($items as $item): ?>
                    <?php 
                    $isActive = strpos($currentPage, $item['url']) !== false && $item['url'] !== '#';
                    $activeClass = $isActive 
                        ? 'bg-sky-100 text-sky-700 border border-sky-200 shadow-md dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-800 dark:shadow-sky-900/20' 
                        : 'text-gray-200 hover:text-white hover:bg-white/10 backdrop-blur hover:shadow-lg hover:translate-x-1 dark:text-gray-300';
                    ?>
                    <li>
                        <a href="<?php echo $item['url']; ?>" 
                           aria-current="<?php echo $isActive ? 'page' : 'false'; ?>"
                           class="group flex items-center justify-between px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out <?php echo $activeClass; ?>">
                            <div class="flex items-center">
                                <i class="fas <?php echo $item['icon']; ?> mr-3 w-5 text-center transition-transform group-hover:scale-110"></i>
                                <span><?php echo $item['label']; ?></span>
                            </div>
                            <?php if (isset($item['badge']) && $item['badge']): ?>
                                <span class="nav-badge ml-auto inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full opacity-0 transition-opacity duration-300" data-target="<?php echo $item['id']; ?>">
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </nav>
    
    <?php if (in_array(($role ?? ''), ['admin','faculty','instructor','student'])): ?>
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <a href="../api/logout.php" class="flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700 rounded-md dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
            <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
            Logout
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-30 md:hidden transition-opacity duration-300"></div>

<!-- Mobile Sidebar Overlay & Menu -->
<div id="mobile-sidebar" class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white dark:bg-gray-800 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden border-r border-gray-200 dark:border-gray-700 flex flex-col shadow-xl">
    <!-- Copy of Sidebar Content for Mobile -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">CLMAS</span>
        <button id="close-sidebar" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 focus:outline-none p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700" aria-label="Close sidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-4">
        <?php foreach ($sections as $sectionLabel => $items): ?>
            <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-400"><?php echo $sectionLabel; ?></div>
            <ul class="space-y-1 px-2">
                <?php foreach ($items as $item): ?>
                    <?php 
                    $isActive = strpos($currentPage, $item['url']) !== false && $item['url'] !== '#';
                    $activeClass = $isActive 
                        ? 'bg-sky-100 text-sky-700 border border-sky-200 shadow-md dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-800 dark:shadow-sky-900/20' 
                        : 'text-gray-200 hover:text-white hover:bg-white/10 backdrop-blur hover:shadow-lg hover:translate-x-1 dark:text-gray-300';
                    ?>
                    <li>
                        <a href="<?php echo $item['url']; ?>" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out <?php echo $activeClass; ?>" <?php echo $isActive ? 'aria-current="page"' : ''; ?>>
                            <i class="fas <?php echo $item['icon']; ?> mr-3 w-5 text-center"></i>
                            <?php echo $item['label']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </nav>

    <?php if (in_array(($role ?? ''), ['admin','faculty','instructor','student'])): ?>
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <a href="../api/logout.php" class="flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700 rounded-md dark:text-red-400 dark:hover:bg-red-900/20 transition-colors">
            <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
            Logout
        </a>
    </div>
    <?php endif; ?>
</div>

<script src="../js/sidebar.js"></script>
