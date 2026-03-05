<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin');
$pageTitle = 'Audit Logs';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        
        <!-- Header Section -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-visible shadow-2xl bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-900 dark:to-purple-900 transition-all duration-300">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white">Audit Logs</h2>
                    <p class="text-indigo-100 text-lg">Track system activity, security events, and user actions.</p>
                </div>
                <div class="hidden md:flex items-center gap-3">
                    <div class="relative z-20">
                        <button id="adminUserMenuBtn" aria-haspopup="true" aria-expanded="false"
                                class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-indigo-400/50 bg-white/10 text-white hover:bg-white/20 backdrop-blur focus:outline-none focus:ring-2 focus:ring-indigo-500/60 shadow-sm transition-all cursor-pointer pointer-events-auto">
                            <i class="fas fa-cog text-xs opacity-90"></i>
                            <span class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-white/30 text-white font-semibold text-sm">
                                <?php echo strtoupper(substr($user['name'] ?? ($user['email'] ?? 'U'), 0, 1)); ?>
                            </span>
                            <span class="text-sm max-w-[16rem] truncate px-1"><?php echo htmlspecialchars($user['email']); ?></span>
                            <i class="fas fa-chevron-down text-xs opacity-90"></i>
                        </button>
                        <div id="adminUserMenu" class="absolute right-0 mt-2 min-w-56 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-xl py-2 hidden z-50">
                            <div class="px-4 py-3">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['name'] ?? $user['email']); ?></div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?php echo htmlspecialchars($user['role'] ?? 'user'); ?></div>
                            </div>
                            <div class="my-2 border-t border-gray-200 dark:border-gray-700"></div>
                            <a href="../api/logout.php" class="flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                    <a href="../api/logout.php" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-600/90 hover:bg-red-600 text-white shadow-sm transition-colors">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                        <span class="text-sm font-semibold">Logout</span>
                    </a>
                </div>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-history text-9xl text-white"></i>
            </div>
        </div>

        <!-- Filters & Controls -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 mb-8 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
                
                <!-- Search -->
                <div class="relative w-full md:w-96 group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 group-focus-within:text-indigo-500 transition-colors"></i>
                    </div>
                    <input type="text" id="searchInput" placeholder="Search user, IP, or details..." 
                           class="block w-full pl-10 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                           oninput="debounceSearch()">
                </div>

                <!-- Filters -->
                <div class="flex w-full md:w-auto gap-4">
                    <div class="relative w-full md:w-48">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-filter text-gray-400"></i>
                        </div>
                        <select id="actionFilter" onchange="resetAndLoad()" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 cursor-pointer">
                            <option value="">All Actions</option>
                            <option value="login">Login</option>
                            <option value="logout">Logout</option>
                            <option value="register">Register</option>
                            <option value="create">Create</option>
                            <option value="update">Update</option>
                            <option value="delete">Delete</option>
                            <option value="error">Error</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    <div class="relative w-full md:w-48">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-users text-gray-400"></i>
                        </div>
                        <select id="roleFilter" onchange="resetAndLoad()" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 cursor-pointer">
                            <option value="all">All Roles</option>
                            <option value="student">Students</option>
                            <option value="faculty">Faculty</option>
                            <option value="admin">Admins</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>

                    <button onclick="resetAndLoad()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 rounded-xl transition-colors duration-200 flex items-center justify-center min-w-[3rem]" title="Refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 transition-colors duration-300 flex flex-col">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Section</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Major Course</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Details</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">PC / IP</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody id="logsTableBody" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-spinner fa-spin text-3xl text-indigo-500 mb-4"></i>
                                    <p>Loading audit logs...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Controls -->
            <div class="bg-gray-50 dark:bg-gray-800/50 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-gray-600 dark:text-gray-400 text-center sm:text-left">
                        Showing <span class="font-bold text-indigo-600 dark:text-indigo-400" id="pageStart">0</span> to <span class="font-bold text-indigo-600 dark:text-indigo-400" id="pageEnd">0</span> of <span class="font-bold text-indigo-600 dark:text-indigo-400" id="totalItems">0</span> results
                    </div>
                    
                    <nav class="inline-flex rounded-xl shadow-sm isolate">
                        <button onclick="changePage(-1)" id="prevBtn" class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-600 transition-colors focus:z-10 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="sr-only">Previous</span>
                            <i class="fas fa-chevron-left mr-2"></i> Previous
                        </button>
                        <button onclick="changePage(1)" id="nextBtn" class="relative inline-flex items-center px-4 py-2 rounded-r-xl border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-600 transition-colors focus:z-10 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            Next <i class="fas fa-chevron-right ml-2"></i>
                            <span class="sr-only">Next</span>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    (function setupAdminUserMenu(){
        const btn = document.getElementById('adminUserMenuBtn');
        const menu = document.getElementById('adminUserMenu');
        if (!btn || !menu) return;
        function closeMenu() {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            btn.classList.remove('ring-2','ring-indigo-500/60','border-indigo-400','bg-white/20');
        }
        function toggleMenu(e) {
            e.stopPropagation();
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.classList.add('ring-2','ring-indigo-500/60','border-indigo-400','bg-white/20');
            } else {
                closeMenu();
            }
        }
        btn.addEventListener('click', toggleMenu);
        menu.addEventListener('click', (e) => e.stopPropagation());
        document.addEventListener('click', closeMenu);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
    })();
    let currentPage = 1;
    const limit = 20; // Lower limit per page for better view
    let totalPages = 1;
    let searchTimeout;

    document.addEventListener('DOMContentLoaded', loadLogs);

    function debounceSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            resetAndLoad();
        }, 500);
    }

    function resetAndLoad() {
        currentPage = 1;
        loadLogs();
    }

    function loadLogs() {
        const tbody = document.getElementById('logsTableBody');
        const search = document.getElementById('searchInput').value;
        const action = document.getElementById('actionFilter').value;
        const role = document.getElementById('roleFilter') ? document.getElementById('roleFilter').value : 'all';
        
        // Show loading state if it's taking a moment or initial load
        if(tbody.childElementCount === 0 || currentPage === 1) {
            tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400"><div class="flex flex-col items-center justify-center"><i class="fas fa-spinner fa-spin text-3xl text-indigo-500 mb-4"></i><p>Loading audit logs...</p></div></td></tr>';
        }

        const params = new URLSearchParams({
            page: currentPage,
            limit: limit,
            search: search,
            action: action,
            role: role,
            _t: new Date().getTime() // Prevent caching
        });

        fetch(`../api/logs.php?${params}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    renderLogs(data.data);
                    updatePagination(data.pagination);
                } else {
                    tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-red-500 dark:text-red-400"><i class="fas fa-exclamation-circle mr-2"></i> ${data.message || 'Error loading logs'}</td></tr>`;
                }
            })
            .catch(err => {
                console.error(err);
                tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-red-500 dark:text-red-400"><i class="fas fa-wifi mr-2"></i> Network error. Please try again.</td></tr>';
            });
    }

    function renderLogs(logs) {
        const tbody = document.getElementById('logsTableBody');
        tbody.innerHTML = '';

        if (logs.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        <div class="flex flex-col items-center justify-center opacity-60">
                            <i class="fas fa-search text-4xl mb-4 text-gray-300 dark:text-gray-600"></i>
                            <p class="text-lg font-medium">No logs found</p>
                            <p class="text-sm">Try adjusting your search or filters</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        logs.forEach(log => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150 group';
            
            // Format date
            const dateObj = new Date(log.created_at);
            const dateStr = dateObj.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
            const timeStr = dateObj.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit' });

            // User Initials
            const userName = log.user_name || 'Unknown';
            const initials = userName.charAt(0).toUpperCase();
            const role = log.user_role || 'user';
            
            // Action Badge
            const badge = getActionBadge(log.action);

            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                            ${initials}
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">${userName}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 capitalize">${role}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-900 dark:text-gray-200">${log.user_section || '-'}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-900 dark:text-gray-200">${log.user_major_course || '-'}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${badge}
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-900 dark:text-gray-200 max-w-xs truncate" title="${log.details || ''}">
                        ${log.details || '<span class="text-gray-400 italic">No details</span>'}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col">
                        ${log.actual_pc_name ? 
                            `<span class="text-sm font-bold text-indigo-600 dark:text-indigo-400 mb-0.5"><i class="fas fa-desktop mr-1"></i>${log.actual_pc_name}</span>` : 
                            ''
                        }
                        <span class="text-xs font-mono text-gray-500 dark:text-gray-400 ${log.actual_pc_name ? '' : 'text-sm bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded inline-block'}">
                            ${log.ip_address || '-'}
                        </span>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900 dark:text-white font-medium">${dateStr}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">${timeStr}</div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function getActionBadge(action) {
        action = (action || '').toLowerCase();
        let classes = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
        let icon = 'fa-circle';
        
        if (action === 'login') {
            classes = 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border border-green-200 dark:border-green-800';
            icon = 'fa-sign-in-alt';
        } else if (action === 'logout') {
            classes = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600';
            icon = 'fa-sign-out-alt';
        } else if (action === 'register') {
            classes = 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 border border-blue-200 dark:border-blue-800';
            icon = 'fa-user-plus';
        } else if (action === 'create') {
            classes = 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800';
            icon = 'fa-plus-circle';
        } else if (action === 'update' || action === 'edit') {
            classes = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 border border-yellow-200 dark:border-yellow-800';
            icon = 'fa-edit';
        } else if (action === 'delete') {
            classes = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border border-red-200 dark:border-red-800';
            icon = 'fa-trash-alt';
        } else if (action.includes('error') || action.includes('failed')) {
            classes = 'bg-red-50 text-red-600 dark:bg-red-900/20 dark:text-red-400 border border-red-100 dark:border-red-900';
            icon = 'fa-exclamation-triangle';
        }

        return `
            <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full ${classes} shadow-sm">
                <i class="fas ${icon} mr-2"></i> ${action.toUpperCase()}
            </span>
        `;
    }

    function updatePagination(pagination) {
        totalPages = pagination.total_pages;
        
        const start = pagination.total_items === 0 ? 0 : (pagination.current_page - 1) * pagination.items_per_page + 1;
        const end = Math.min(pagination.current_page * pagination.items_per_page, pagination.total_items);
        
        document.getElementById('pageStart').textContent = start;
        document.getElementById('pageEnd').textContent = end;
        document.getElementById('totalItems').textContent = pagination.total_items;

        document.getElementById('prevBtn').disabled = currentPage <= 1;
        document.getElementById('nextBtn').disabled = currentPage >= totalPages;
    }

    function changePage(delta) {
        const newPage = currentPage + delta;
        if (newPage >= 1 && newPage <= totalPages) {
            currentPage = newPage;
            loadLogs();
        }
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
