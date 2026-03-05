<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('faculty');
$pageTitle = 'Faculty Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$today = date('l, F d, Y');
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        
        <!-- Header Section -->
        <div class="relative rounded-3xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-sky-600 to-indigo-700 dark:from-sky-900 dark:to-indigo-900 transition-all duration-300">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold mb-2 text-white">Welcome, <?php echo htmlspecialchars($user['name'] ?? 'Faculty'); ?>! <span class="inline-block">👋</span></h1>
                    <p class="text-indigo-100">You have 0 classes scheduled for today.</p>
                    <div class="flex items-center mt-4 space-x-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/30 backdrop-blur-sm">
                            <i class="fas fa-calendar-alt mr-2"></i> <?php echo htmlspecialchars($today); ?>
                        </span>
                        <span id="connection-status" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-400/20 text-yellow-100 border border-yellow-400/30 backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-yellow-400 mr-2 animate-pulse"></span>
                            Connecting...
                        </span>
                        <span id="active-class-indicator" class="hidden inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-400/20 text-green-100 border border-green-400/30 backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-green-400 mr-2"></span>
                            Class in Progress
                        </span>
                    </div>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Class Controls -->
                    <div id="class-controls">
                        <button onclick="openStartClassModal()" id="btn-start-class" class="hidden bg-white text-indigo-600 hover:bg-indigo-50 px-6 py-3 rounded-xl font-bold transition-all duration-200 shadow-lg transform hover:-translate-y-1">
                            <i class="fas fa-chalkboard-teacher mr-2"></i> Start Class
                        </button>
                        <button onclick="endClass()" id="btn-end-class" class="hidden bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-bold transition-all duration-200 shadow-lg transform hover:-translate-y-1 border border-red-400/50">
                            <i class="fas fa-stop-circle mr-2"></i> End Class
                        </button>
                    </div>

                    <!-- Tools -->
                    <div class="flex space-x-2">
                        <button onclick="openBlockSiteModal()" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-xl backdrop-blur-sm transition-all duration-200 border border-white/10 shadow-lg" title="Block Websites">
                            <i class="fas fa-ban text-xl"></i>
                        </button>
                        <a href="attendance.php" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-xl backdrop-blur-sm transition-all duration-200 border border-white/10 shadow-lg" title="Attendance Reports">
                            <i class="fas fa-clipboard-list text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-chalkboard text-9xl text-white"></i>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Today's Classes (mapped to Online Computers count for now) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 relative overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Today's Classes</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-online">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-calendar-check text-5xl text-blue-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-blue-400 to-blue-600"></div>
            </div>

            <!-- Pending Tasks (mapped to Idle Machines as placeholder) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 relative overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pending Tasks</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-idle">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-tasks text-5xl text-yellow-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-yellow-400 to-yellow-600"></div>
            </div>

            <!-- Total Students -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 relative overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Students</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-students">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-user-graduate text-5xl text-emerald-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-400 to-emerald-600"></div>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="mb-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-800/50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Today’s Schedule</h3>
                <a href="schedule.php" class="text-sm font-semibold text-primary hover:text-indigo-700">View All</a>
            </div>
            <div class="p-8 text-center">
                <div class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300 mb-3">
                    <i class="far fa-calendar"></i>
                </div>
                <p class="text-gray-500 dark:text-gray-400">No appointments scheduled for today.</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mb-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-800/50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Activity</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">Live</span>
            </div>
            <div class="p-6">
                <ul id="fac-activity-list" class="space-y-3"></ul>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Managed Labs</h3>
            <div id="fac-managed-labs" class="flex gap-3 overflow-x-auto pb-2"></div>
        </div>

        <div id="fac-room-selection" class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                <i class="fas fa-cubes mr-2 text-emerald-500"></i> Select Computer Lab
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="fac-room-list-container">
                <div class="col-span-2 text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600"></div>
                    <p class="mt-2 text-gray-500">Loading labs...</p>
                </div>
            </div>
        </div>

        <!-- Labs Grid -->
        <div id="labs-container" class="space-y-8">
            <!-- Labs will be rendered here -->
            <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
                <div class="inline-block p-4 rounded-full bg-indigo-50 dark:bg-indigo-900/30 mb-4">
                    <i class="fas fa-circle-notch fa-spin text-4xl text-indigo-500"></i>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-lg">Connecting to Lab Monitor...</p>
            </div>
        </div>

        <!-- Website Access Restrictions (Session) -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center">
                        <i class="fas fa-globe mr-2 text-indigo-500"></i> Website Access Restrictions
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Manage blocked websites for your active class session.</p>
                </div>
                <button onclick="openBlockSiteModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                    <i class="fas fa-plus mr-2"></i> Add Rule
                </button>
            </div>
            <div id="restrictions-empty" class="hidden text-center text-gray-500 dark:text-gray-400 py-6">Start a class session to manage restrictions.</div>
            <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-700" id="restrictions-table-wrap">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">URL Pattern</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Added</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="fac-rules-table-body">
                        <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No rules yet</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<!-- Start Class Modal -->
<div id="start-class-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeModal('start-class-modal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <h3 class="text-lg leading-6 font-bold text-white flex items-center" id="modal-title">
                    <i class="fas fa-chalkboard-teacher mr-2"></i> Start New Class Session
                </h3>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Lab</label>
                    <select id="start-class-lab" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white py-2.5">
                        <!-- Populated via JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Course Name / Code</label>
                    <input type="text" id="start-class-name" placeholder="e.g., CS101 - Intro to Programming" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white py-2.5">
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 flex flex-row-reverse gap-3">
                <button type="button" onclick="startClass()" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:w-auto sm:text-sm transition-colors duration-200">
                    Start Session
                </button>
                <button type="button" onclick="closeModal('start-class-modal')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none sm:w-auto sm:text-sm transition-colors duration-200">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Block Site Modal -->
<div id="block-site-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" onclick="closeModal('block-site-modal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
            <div class="bg-gradient-to-r from-red-600 to-pink-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white flex items-center">
                    <i class="fas fa-ban mr-2"></i> Block Website
                </h3>
                <p class="text-red-100 text-sm mt-1">This will block the website for all students in the active session.</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Website URL / Pattern</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-globe text-gray-400"></i>
                        </div>
                        <input type="text" id="block-url" placeholder="e.g., facebook.com" class="w-full rounded-xl border-gray-300 pl-10 shadow-sm focus:border-red-500 focus:ring-red-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white py-2.5">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Common Categories</label>
                    <div class="flex flex-wrap gap-2">
                        <button onclick="fillUrl('facebook.com')" class="px-3 py-1.5 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <i class="fab fa-facebook mr-1"></i> Facebook
                        </button>
                        <button onclick="fillUrl('youtube.com')" class="px-3 py-1.5 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <i class="fab fa-youtube mr-1"></i> YouTube
                        </button>
                        <button onclick="fillUrl('twitter.com')" class="px-3 py-1.5 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <i class="fab fa-twitter mr-1"></i> Twitter
                        </button>
                    </div>
                </div>
                
                <div id="active-blocks-list" class="mt-6 border-t border-gray-100 dark:border-gray-700 pt-4">
                    <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Currently Blocked</h4>
                    <ul id="blocked-sites-ul" class="space-y-2">
                        <!-- Populated via JS -->
                    </ul>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 flex flex-row-reverse gap-3">
                <button onclick="blockSite()" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-white hover:bg-red-700 sm:w-auto sm:text-sm transition-colors duration-200 font-medium">
                    Block Website
                </button>
                <button onclick="closeModal('block-site-modal')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 sm:w-auto sm:text-sm transition-colors duration-200 font-medium">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let evtSource;
    let labsData = [];
    let currentSessionId = null;
    let currentLabId = null;

    // Initialize SSE
    function initMonitor() {
        const statusEl = document.getElementById('connection-status');
        
        evtSource = new EventSource('../api/sse_monitor.php');
        
        evtSource.onopen = function() {
            statusEl.innerHTML = '<span class="w-2 h-2 rounded-full bg-green-400 mr-2"></span>Live';
            statusEl.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-400/20 text-green-100 border border-green-400/30 backdrop-blur-sm';
        };
        
        evtSource.onmessage = function(e) {
            const data = JSON.parse(e.data);
            if(data.error) {
                console.error(data.error);
                return;
            }
            updateDashboard(data);
        };
        
        evtSource.onerror = function() {
            statusEl.innerHTML = '<span class="w-2 h-2 rounded-full bg-yellow-400 mr-2 animate-pulse"></span>Reconnecting...';
            statusEl.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-400/20 text-yellow-100 border border-yellow-400/30 backdrop-blur-sm';
        };
    }

    function updateDashboard(data) {
        labsData = data.labs;
        const container = document.getElementById('labs-container');
        
        renderManagedLabsBar(labsData);
        renderFacLabSelection(labsData);

        // Update Stats
        const now = new Date();
        const activeComputers = data.sessions.filter(s => (now.getTime() / 1000 - new Date(s.last_heartbeat).getTime() / 1000) < 300); // 5 min
        document.getElementById('stat-online').textContent = activeComputers.length;
        document.getElementById('stat-students').textContent = activeComputers.filter(s => s.current_user_id).length;
        document.getElementById('stat-idle').textContent = data.sessions.length - activeComputers.length;

        // Render Labs
        container.innerHTML = '';
        
        data.labs.forEach(lab => {
            const labSessions = data.sessions.filter(s => s.lab_id == lab.id);
            const activeClass = data.active_classes ? data.active_classes[lab.id] : null;
            
            // Update Global State
            if (activeClass) {
                currentSessionId = activeClass.id;
                currentLabId = lab.id;
                document.getElementById('active-class-indicator').classList.remove('hidden');
                document.getElementById('active-class-indicator').innerHTML = `<span class="w-2 h-2 rounded-full bg-green-400 mr-2"></span>Class: ${activeClass.course_name}`;
                document.getElementById('btn-start-class').classList.add('hidden');
                document.getElementById('btn-end-class').classList.remove('hidden');
            } else {
                currentSessionId = null;
                document.getElementById('active-class-indicator').classList.add('hidden');
                document.getElementById('btn-start-class').classList.remove('hidden');
                document.getElementById('btn-end-class').classList.add('hidden');
                clearRestrictionsPanel();
            }

            const labDiv = document.createElement('div');
            labDiv.className = 'bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-300 hover:shadow-xl';
            labDiv.setAttribute('data-lab-name', lab.name);
            
            labDiv.innerHTML = `
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-600 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center mr-3 text-indigo-600 dark:text-indigo-400">
                            <i class="fas fa-network-wired"></i>
                        </span>
                        ${lab.name}
                    </h3>
                    <span class="text-sm font-medium px-3 py-1 rounded-full bg-white dark:bg-gray-600 text-gray-600 dark:text-gray-300 shadow-sm border border-gray-100 dark:border-gray-500">
                        ${labSessions.length} Stations
                    </span>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    ${labSessions.map(session => renderComputerCard(session)).join('')}
                </div>
            `;
            container.appendChild(labDiv);
        });

        // Update Lab Select for Modal
        const select = document.getElementById('start-class-lab');
        if (select.options.length === 0) {
            data.labs.forEach(lab => {
                const opt = document.createElement('option');
                opt.value = lab.id;
                opt.textContent = lab.name;
                select.appendChild(opt);
            });
        }
        // Load session restrictions if session is active
        if (currentSessionId) {
            loadSessionRulesPanel();
        }
    }

    function renderManagedLabsBar(labs) {
        const bar = document.getElementById('fac-managed-labs');
        if (!bar) return;
        if (!labs || labs.length === 0) {
            bar.innerHTML = '<div class="text-gray-500 dark:text-gray-400">No labs assigned</div>';
            return;
        }
        const uniq = [];
        const seen = new Set();
        labs.forEach(l => {
            const k = String(l.name || '').trim().toLowerCase();
            if (!seen.has(k)) { seen.add(k); uniq.push(l); }
        });
        const limited = uniq.slice(0,3);
        bar.innerHTML = limited.map(l => `
            <button class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md hover:bg-gray-50 dark:hover:bg-gray-700 transition-all"
                    onclick="focusLab('${l.name.replace(/'/g, "\\'")}')">
                <span class="h-9 w-9 rounded-lg bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                    <i class="fas fa-network-wired"></i>
                </span>
                <div class="text-left">
                    <div class="text-sm font-bold text-gray-800 dark:text-white">${l.name}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">${(l.stations_count ?? 0)} computers</div>
                </div>
            </button>
        `).join('');
    }

    function focusLab(name) {
        const el = document.querySelector(`#labs-container [data-lab-name="${CSS.escape(name)}"]`);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            el.classList.add('ring-2','ring-indigo-500');
            setTimeout(()=> el.classList.remove('ring-2','ring-indigo-500'), 1200);
        }
    }

    function renderFacLabSelection(labs) {
        const container = document.getElementById('fac-room-list-container');
        if (!container) return;
        if (!labs || labs.length === 0) {
            // show a placeholder card when no labs are available
            container.innerHTML = `
                <div class="col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 p-6 flex justify-center items-center">
                            <i class="fas fa-network-wired text-white text-4xl"></i>
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-gray-500 dark:text-gray-400">No labs found.</p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }
        const uniq = [];
        const byName = new Set();
        labs.forEach(l => {
            const key = String(l.name || '').trim().toLowerCase();
            if (!byName.has(key)) {
                byName.add(key);
                uniq.push(l);
            }
        });
        const limited = uniq.slice(0,1);
        let html = '';
        limited.forEach(lab => {
            // new card design with gradient header and manage link
            const icon = 'fa-network-wired';
            const headerGradient = 'bg-gradient-to-r from-indigo-500 to-purple-500';
            const labId = lab.id || lab.name;
            const courseCode = lab.course_code || '';
            const courseName = lab.course_name || lab.name;
            const labCount = lab.stations_count ?? 0;

            html += `
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="${headerGradient} p-6 flex justify-center items-center">
                        <i class="fas ${icon} text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        ${courseCode ? `<div class="text-xs text-gray-500 uppercase font-bold">${courseCode}</div>` : ''}
                        <h4 class="text-xl font-bold text-gray-800 dark:text-white mt-1">${courseName}</h4>
                        <p class="text-gray-500 dark:text-gray-400 mt-1">${labCount}</p>
                        <a href="manage_lab.php?lab=${encodeURIComponent(labId)}" class="mt-4 inline-block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-semibold">Manage</a>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    function renderComputerCard(session) {
        const lastHeartbeat = new Date(session.last_heartbeat);
        const isOnline = (new Date() - lastHeartbeat) < 60000; // 1 minute threshold for "Online"
        const isUserActive = !!session.current_user_id;
        
        let statusColor = isOnline ? (isUserActive ? 'border-green-500 shadow-green-100 dark:shadow-green-900/20' : 'border-yellow-500 shadow-yellow-100 dark:shadow-yellow-900/20') : 'border-gray-300 dark:border-gray-600';
        let statusBg = isOnline ? (isUserActive ? 'bg-green-50 dark:bg-green-900/10' : 'bg-yellow-50 dark:bg-yellow-900/10') : 'bg-gray-50 dark:bg-gray-800';
        let statusText = isOnline ? (isUserActive ? 'Active' : 'Idle') : 'Offline';
        let statusBadge = isOnline ? (isUserActive ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200') : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400';
        
        // Duration Calculation
        let durationStr = '--:--';
        if (session.login_time && isUserActive) {
            const login = new Date(session.login_time);
            const diff = Math.floor((new Date() - login) / 1000); // seconds
            const mins = Math.floor(diff / 60);
            const hrs = Math.floor(mins / 60);
            durationStr = `${hrs > 0 ? hrs + 'h ' : ''}${mins % 60}m`;
        }

        return `
            <div class="group relative rounded-xl p-4 border-l-4 ${statusColor} ${statusBg} shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-lg ${isOnline ? 'bg-white dark:bg-gray-700' : 'bg-gray-200 dark:bg-gray-700'} flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas fa-desktop ${isOnline ? (isUserActive ? 'text-green-500' : 'text-yellow-500') : 'text-gray-400'}"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-sm truncate w-24" title="${session.computer_name}">
                                ${session.computer_name}
                            </h4>
                            <span class="text-[10px] text-gray-500 dark:text-gray-400 font-mono">ID: ${session.id}</span>
                        </div>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider ${statusBadge}">
                        ${statusText}
                    </span>
                </div>
                
                <div class="space-y-2 pt-2 border-t border-gray-200/50 dark:border-gray-700/50">
                    <div class="flex items-center text-sm text-gray-700 dark:text-gray-300">
                        <i class="fas fa-user mr-2 w-4 text-center text-gray-400"></i>
                        <span class="truncate font-medium">${session.user_name || 'No User'}</span>
                    </div>
                    
                    ${isUserActive ? `
                    <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                        <i class="fas fa-clock mr-2 w-4 text-center text-gray-400"></i>
                        <span>${durationStr}</span>
                    </div>
                    <div class="flex items-center text-xs text-indigo-600 dark:text-indigo-400 truncate" title="${session.current_url || ''}">
                        <i class="fas fa-globe mr-2 w-4 text-center"></i>
                        <span class="truncate w-full hover:underline cursor-help">${session.current_url ? new URL(session.current_url).hostname : 'Desktop'}</span>
                    </div>
                    ` : ''}
                </div>
                
                ${isOnline && isUserActive ? `
                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button onclick="captureScreen(${session.id})" class="text-gray-400 hover:text-indigo-500" title="Capture Screen">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>
                ` : ''}
            </div>
        `;
    }

    // Modal Functions
    function openStartClassModal() {
        document.getElementById('start-class-modal').classList.remove('hidden');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function startClass() {
        const labId = document.getElementById('start-class-lab').value;
        const name = document.getElementById('start-class-name').value;
        
        if (!name) return alert('Please enter a course name');
        
        fetch('../api/class_session.php', {
            method: 'POST',
            body: JSON.stringify({ action: 'start', lab_id: labId, course_name: name })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                closeModal('start-class-modal');
                // Optional: Show success toast
            } else {
                alert(data.message);
            }
        });
    }

    function endClass() {
        if(!currentSessionId) return;
        if(!confirm('End current class session?')) return;
        
        fetch('../api/class_session.php', {
            method: 'POST',
            body: JSON.stringify({ action: 'end', session_id: currentSessionId })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                location.reload(); // Refresh to clear state
            }
        });
    }

    // Block Site Logic
    function openBlockSiteModal() {
        if (!currentSessionId) {
            alert('Please start a class session first.');
            return;
        }
        loadBlockedSites();
        document.getElementById('block-site-modal').classList.remove('hidden');
    }

    function fillUrl(url) {
        document.getElementById('block-url').value = url;
    }

    function loadBlockedSites() {
        fetch(`../api/block_site.php?session_id=${currentSessionId}`)
            .then(res => res.json())
            .then(data => {
                const list = document.getElementById('blocked-sites-ul');
                list.innerHTML = '';
                if(data.success && data.rules) {
                    if (data.rules.length === 0) {
                        list.innerHTML = '<li class="text-center text-gray-500 dark:text-gray-400 text-sm py-2">No blocked sites</li>';
                    }
                    data.rules.forEach(rule => {
                        list.innerHTML += `
                            <li class="flex justify-between items-center bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg border border-gray-100 dark:border-gray-600">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><i class="fas fa-globe text-gray-400 mr-2"></i>${rule.url_pattern}</span>
                                <button onclick="unblockSite(${rule.id})" class="text-red-500 hover:text-red-700 dark:hover:text-red-400 text-xs font-bold px-2 py-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    UNBLOCK
                                </button>
                            </li>
                        `;
                    });
                }
            });
    }

    function loadSessionRulesPanel() {
        const empty = document.getElementById('restrictions-empty');
        const wrap = document.getElementById('restrictions-table-wrap');
        const tbody = document.getElementById('fac-rules-table-body');
        if (!currentSessionId) {
            empty.classList.remove('hidden');
            wrap.classList.add('hidden');
            return;
        }
        empty.classList.add('hidden');
        wrap.classList.remove('hidden');
        fetch(`../api/block_site.php?session_id=${currentSessionId}`)
            .then(res => res.json())
            .then(data => {
                if (!data || !data.success) {
                    tbody.innerHTML = `<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">Failed to load rules</td></tr>`;
                    return;
                }
                const rules = data.rules || [];
                if (rules.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No rules yet</td></tr>`;
                    return;
                }
                tbody.innerHTML = rules.map(r => `
                    <tr>
                        <td class="px-6 py-3 text-sm text-gray-800 dark:text-white">${r.url_pattern}</td>
                        <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-300">${r.created_at || ''}</td>
                        <td class="px-6 py-3">
                            <button onclick="unblockSite(${r.id})" class="text-xs font-bold text-red-600 hover:text-red-800 underline">Remove</button>
                        </td>
                    </tr>
                `).join('');
            })
            .catch(() => {
                tbody.innerHTML = `<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">Network error</td></tr>`;
            });
    }

    function clearRestrictionsPanel() {
        const empty = document.getElementById('restrictions-empty');
        const wrap = document.getElementById('restrictions-table-wrap');
        const tbody = document.getElementById('fac-rules-table-body');
        empty.classList.remove('hidden');
        wrap.classList.add('hidden');
        tbody.innerHTML = `<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No rules yet</td></tr>`;
    }


    function blockSite() {
        const url = document.getElementById('block-url').value;
        if(!url) return;
        
        fetch('../api/block_site.php', {
            method: 'POST',
            body: JSON.stringify({ action: 'block', session_id: currentSessionId, url: url })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                document.getElementById('block-url').value = '';
                loadBlockedSites();
            } else {
                alert(data.message || 'Failed to block site');
            }
        });
    }

    function unblockSite(id) {
        fetch('../api/block_site.php', {
            method: 'POST',
            body: JSON.stringify({ action: 'unblock', rule_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                loadBlockedSites();
            }
        });
    }

    function loadFacultyFeed() {
        fetch('../api/activity_feed.php?limit=8')
        .then(r => r.json())
        .then(d => {
            const list = document.getElementById('fac-activity-list');
            if (!list || !d || !d.success) return;
            list.innerHTML = (d.data || []).map(e => {
                const icon = e.action === 'ATTENDANCE_IN' ? 'fa-sign-in-alt' : (e.action === 'ATTENDANCE_OUT' ? 'fa-sign-out-alt' : 'fa-info');
                return `<li class="flex items-start p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                    <span class="h-8 w-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 mr-3">
                        <i class="fas ${icon}"></i>
                    </span>
                    <div class="flex-1">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-800 dark:text-gray-200">${e.message || e.action}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-2 whitespace-nowrap">${new Date(e.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">${e.name} • ${e.role.toUpperCase()}</div>
                    </div>
                </li>`;
            }).join('');
        }).catch(()=>{});
    }
    setInterval(loadFacultyFeed, 15000);
    loadFacultyFeed();
    // Start Monitor
    initMonitor();
</script>
