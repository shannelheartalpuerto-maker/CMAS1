<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin');
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$today = date('l, F d, Y');
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <!-- Top Header -->
    <div class="hidden md:flex justify-between items-center py-4 px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">System Overview</h2>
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
        <div class="relative rounded-3xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-sky-600 to-indigo-700 dark:from-sky-900 dark:to-indigo-900">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white">Welcome back, Admin! <span class="inline-block">👋</span></h1>
                    <p class="text-indigo-100 mt-2">Here’s what’s happening in your lab today.</p>
                    <span class="inline-flex items-center mt-4 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/30 backdrop-blur-sm">
                        <i class="fas fa-calendar-alt mr-2"></i> <?php echo htmlspecialchars($today); ?>
                    </span>
                </div>
                <div class="hidden lg:flex items-center gap-6">
                    <div class="h-20 w-20 rounded-full bg-white/10 border border-white/30 backdrop-blur-sm flex items-center justify-center text-white">
                        <i class="fas fa-network-wired text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
        </div>
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card group">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 mr-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Users</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white" id="total-users">Loading...</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card group">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 mr-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-user-check text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Sessions</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white" id="active-sessions">Loading...</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card group">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 mr-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-server text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">System Status</p>
                        <p class="text-lg font-bold text-green-600 dark:text-green-400" id="system-status">Operational</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card group">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 mr-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Security Alerts</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white" id="security-alerts">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Attendance Chart -->
            <div class="lg:col-span-2 bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 dashboard-card">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Weekly Attendance Trend</h3>
                    <select class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white outline-none">
                        <option>This Week</option>
                        <option>Last Week</option>
                    </select>
                </div>
                <div class="relative h-80">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>

            <!-- Quick Actions & Resource Allocation -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 dashboard-card">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-6">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="users.php" class="flex items-center justify-center w-full px-4 py-3 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-users mr-2"></i> Manage Users
                        </a>
                        <a href="reports.php" class="flex items-center justify-center w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl shadow-sm text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-file-alt mr-2"></i> Generate Reports
                        </a>
                        <a href="settings.php" class="flex items-center justify-center w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl shadow-sm text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog mr-2"></i> System Settings
                        </a>
                    </div>
                </div>

                <!-- Resource Allocation (Placeholder) -->
                <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 dashboard-card">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-6">Lab Resources</h3>
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-bold text-gray-700 dark:text-gray-300">Lab 1 (CS)</span>
                                <span class="text-sm font-bold text-green-600 dark:text-green-400">80% Usage</span>
                            </div>
                            <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-3">
                                <div class="bg-gradient-to-r from-green-500 to-green-400 h-3 rounded-full shadow-md" style="width: 80%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-bold text-gray-700 dark:text-gray-300">Lab 2 (IT)</span>
                                <span class="text-sm font-bold text-blue-600 dark:text-blue-400">45% Usage</span>
                            </div>
                            <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-3">
                                <div class="bg-gradient-to-r from-blue-500 to-blue-400 h-3 rounded-full shadow-md" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
            <div class="lg:col-span-2 bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Upcoming Sessions</h3>
                    <a href="reports.php" class="text-sm font-semibold text-primary hover:text-indigo-700">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Session</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Lab</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Date & Time</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Status</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-100 dark:divide-gray-800">
                            <tr>
                                <td class="px-4 py-2 text-gray-800 dark:text-gray-200">Intro to Programming</td>
                                <td class="px-4 py-2 text-gray-600 dark:text-gray-300">Lab A</td>
                                <td class="px-4 py-2 text-gray-600 dark:text-gray-300">Today 2:00 PM</td>
                                <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">Scheduled</span></td>
                                <td class="px-4 py-2"><a href="monitoring.php" class="text-primary hover:text-indigo-700 font-semibold">Open</a></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2 text-gray-800 dark:text-gray-200">Database Basics</td>
                                <td class="px-4 py-2 text-gray-600 dark:text-gray-300">Lab B</td>
                                <td class="px-4 py-2 text-gray-600 dark:text-gray-300">Tomorrow 10:00 AM</td>
                                <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">Pending</span></td>
                                <td class="px-4 py-2"><a href="monitoring.php" class="text-primary hover:text-indigo-700 font-semibold">Open</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Calendar</h3>
                    <div class="flex items-center gap-2">
                        <button class="px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200"><i class="fas fa-chevron-left"></i></button>
                        <button class="px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-300">February 2026</div>
                <div class="grid grid-cols-7 gap-2 mt-3">
                    <div class="text-xs text-gray-400">Sun</div>
                    <div class="text-xs text-gray-400">Mon</div>
                    <div class="text-xs text-gray-400">Tue</div>
                    <div class="text-xs text-gray-400">Wed</div>
                    <div class="text-xs text-gray-400">Thu</div>
                    <div class="text-xs text-gray-400">Fri</div>
                    <div class="text-xs text-gray-400">Sat</div>
                    <?php for ($i=1; $i<=28; $i++): ?>
                    <div class="h-10 rounded-lg flex items-center justify-center bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-200"><?php echo $i; ?></div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8 bg-white dark:bg-surface rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700 dashboard-card">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-800/50">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Activity</h3>
            </div>
            <div class="p-6">
                <ul id="admin-activity-list" class="space-y-4"></ul>
                <div class="mt-6 text-right">
                    <a href="logs.php" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 hover:underline transition-all">
                        View All Logs <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    let statsController = null;
    function loadStats() {
        if (statsController) statsController.abort();
        statsController = new AbortController();
        fetch('../api/stats.php', { signal: statsController.signal })
        .then(response => response.json())
        .then(data => {
            document.getElementById('total-users').textContent = data.total_users ?? 0;
            document.getElementById('active-sessions').textContent = data.active_sessions ?? 0;
            document.getElementById('security-alerts').textContent = data.security_alerts ?? 0;
            const statusEl = document.getElementById('system-status');
            statusEl.textContent = data.system_status || 'Operational';
            statusEl.className = 'text-lg font-bold ' + (data.system_status === 'Operational' ? 'text-green-600 dark:text-green-400' : 'text-yellow-600 dark:text-yellow-400');

            // Render Chart
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            const labels = data.attendance_trend.map(item => item.date);
            const counts = data.attendance_trend.map(item => item.count);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Daily Attendance',
                        data: counts,
                        borderColor: 'rgb(79, 70, 229)', // Indigo 600
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        })
        .catch(()=>{});
    }
    loadStats();
    setInterval(loadStats, 30000);
</script>

<script>
    function loadAdminFeed() {
        fetch('../api/activity_feed.php?limit=10')
        .then(r => r.json())
        .then(d => {
            if (!d || !d.success) return;
            const list = document.getElementById('admin-activity-list');
            if (!list) return;
            const items = d.data.map(e => {
                const icon = e.action === 'ATTENDANCE_IN' ? 'fa-sign-in-alt' : (e.action === 'ATTENDANCE_OUT' ? 'fa-sign-out-alt' : 'fa-info');
                return `<li class="flex items-start p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                    <div class="flex-shrink-0">
                        <span class="h-10 w-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 shadow-sm">
                            <i class="fas ${icon}"></i>
                        </span>
                    </div>
                    <div class="ml-4 flex-1">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">${e.message || e.action}</p>
                            <span class="text-xs text-gray-400 whitespace-nowrap ml-2">${new Date(e.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">${e.name} • ${e.role.toUpperCase()}</p>
                    </div>
                </li>`;
            }).join('');
            list.innerHTML = items || '<li class="text-sm text-gray-500 dark:text-gray-400">No recent activity</li>';
        }).catch(()=>{});
    }
    loadAdminFeed();
    setInterval(loadAdminFeed, 15000);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
