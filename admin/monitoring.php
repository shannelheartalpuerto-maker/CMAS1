<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin'); // Only admins for now
$pageTitle = 'Real-time Monitoring';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-900 dark:to-teal-900 transition-all duration-300">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white">Lab Monitoring Console</h2>
                    <div class="flex items-center mt-2 space-x-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white border border-white/30 backdrop-blur-sm">
                            <span class="relative flex h-2 w-2 mr-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
                            </span>
                            Live Updates Active
                        </span>
                    </div>
                </div>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-desktop text-9xl text-white"></i>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Online Computers -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-xl transition">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Online Computers</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-online-admin">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-desktop text-5xl text-blue-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-blue-400 to-blue-600"></div>
            </div>
            <!-- Active Students -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-xl transition">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active Students</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-students-admin">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-user-graduate text-5xl text-green-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-green-400 to-green-600"></div>
            </div>
            <!-- Idle Machines -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-xl transition">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Idle Machines</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="stat-idle-admin">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-moon text-5xl text-yellow-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-yellow-400 to-yellow-600"></div>
            </div>
            <!-- Violations -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-xl transition">
                <div class="relative z-10">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Violations</p>
                    <p class="mt-2 text-3xl font-bold text-red-600" id="stat-violations-admin">0</p>
                </div>
                <div class="absolute right-0 top-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity duration-300">
                    <i class="fas fa-exclamation-triangle text-5xl text-red-500"></i>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-red-400 to-red-600"></div>
            </div>
        </div>

        <!-- Alerts Section -->
        <div id="alerts-container" class="mb-8 hidden">
            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm leading-5 font-medium text-red-800 dark:text-red-300">Security Alerts Detected</h3>
                        <div class="mt-2 text-sm leading-5 text-red-700 dark:text-red-400" id="alerts-list">
                            <!-- Alerts injected here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Managed Labs</h3>
            <div id="managed-labs-bar" class="flex gap-3 overflow-x-auto pb-2">
            </div>
        </div>

        <!-- Room Selection -->
        <div id="room-selection" class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                <i class="fas fa-cubes mr-2 text-emerald-500"></i> Select Computer Lab
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="room-list-container">
                <!-- Dynamic Rooms Injected Here -->
                <div class="col-span-2 text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600"></div>
                    <p class="mt-2 text-gray-500">Loading labs...</p>
                </div>
            </div>
        </div>

        <!-- Computer Grid (Hidden by default) -->
        <div id="room-view" class="mb-8 hidden">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white flex items-center" id="current-room-title">Room Details</h3>
                    <div id="current-room-schedule" class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        <!-- Schedule Info -->
                    </div>
                </div>
                <button onclick="hideRoom()" class="group bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:text-emerald-600 dark:hover:text-emerald-400 px-5 py-2.5 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-all flex items-center font-medium">
                    <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Back to Rooms
                </button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" id="computers-grid">
                <!-- Computer Cards injected here -->
            </div>
        </div>

        <!-- Website Restrictions Management -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center">
                        <i class="fas fa-globe mr-2 text-indigo-500"></i> Website Access Restrictions
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Manage allowed and blocked websites for labs.</p>
                </div>
                <button onclick="openAddRuleModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                    <i class="fas fa-plus mr-2"></i> Add Rule
                </button>
            </div>
            
            <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">URL Pattern</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="rules-table-body">
                        <!-- Rules injected here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Computer Details Modal -->
<div id="computerDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" onclick="closeComputerDetails()">
            <div class="absolute inset-0 bg-gray-500 opacity-75 backdrop-blur-sm"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-200 dark:border-gray-700">
            <div class="bg-white dark:bg-gray-800 px-6 pt-6 pb-6">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white" id="modal-computer-name">
                                PC Details
                            </h3>
                            <span id="modal-computer-status" class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                Active
                            </span>
                        </div>

                        <!-- Current Session Info -->
                        <div class="mb-8">
                            <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Current Session</h4>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 border border-gray-100 dark:border-gray-600" id="modal-current-session">
                                <p class="text-gray-500 italic">No active session</p>
                            </div>
                        </div>

                        <!-- Recent History -->
                        <div class="mb-8">
                            <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Recent Users</h4>
                            <div class="overflow-hidden shadow-sm ring-1 ring-black ring-opacity-5 rounded-xl">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th scope="col" class="py-3 px-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase">User</th>
                                            <th scope="col" class="py-3 px-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase">Time In</th>
                                            <th scope="col" class="py-3 px-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase">Time Out</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-600 bg-white dark:bg-gray-800" id="modal-history-list">
                                        <!-- History items -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Issues Section -->
                        <div class="mb-6">
                            <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Reported Issues</h4>
                            <div class="space-y-3 mb-4" id="modal-issues-list">
                                <!-- Issues injected here -->
                            </div>
                            
                            <!-- Report Issue Form -->
                            <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                                <h5 class="text-sm font-bold text-gray-900 dark:text-white mb-3">Report New Issue</h5>
                                <div class="grid grid-cols-1 gap-4">
                                    <select id="issue-type" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm p-2.5">
                                        <option value="hardware">Hardware (Mouse, Keyboard, Monitor)</option>
                                        <option value="software">Software (OS, Apps, freezing)</option>
                                        <option value="network">Network/Internet</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <textarea id="issue-desc" rows="2" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm p-3" placeholder="Describe the problem..."></textarea>
                                    <button onclick="submitIssue()" class="w-full inline-flex justify-center py-2.5 px-4 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                        Report Issue
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 sm:flex sm:flex-row-reverse">
                <button type="button" onclick="closeComputerDetails()" class="w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Rule Modal -->
<div id="addRuleModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75 backdrop-blur-sm"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
            <div class="bg-white dark:bg-gray-800 px-6 pt-6 pb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4" id="modal-title">Add Access Rule</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL Pattern</label>
                        <input type="text" id="rule_url" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5" placeholder="e.g. facebook.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                        <select id="rule_category" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            <option value="social_media">Social Media</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="gaming">Gaming</option>
                            <option value="academic">Academic</option>
                            <option value="educational_tool">Educational Tool</option>
                            <option value="reference">Reference</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Restriction Type</label>
                        <select id="rule_type" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            <option value="blocked">Blocked</option>
                            <option value="allowed">Allowed</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 sm:flex sm:flex-row-reverse gap-3">
                <button type="button" onclick="saveRule()" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:w-auto sm:text-sm transition-colors">
                    Save Rule
                </button>
                <button type="button" onclick="closeAddRuleModal()" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentRoom = null;
    let allLabs = [];
    let pollHandle = null;
    let controller = null;
    let prevLabsSig = '';
    let prevSessionsSig = '';
    let prevAlertsSig = '';
    let prevIssuesSig = '';
    let rules = [];

    function showLabsError(message) {
        const container = document.getElementById('room-list-container');
        if (!container) return;
        container.innerHTML = `
            <div class="col-span-2">
                <div class="max-w-xl mx-auto bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 rounded-2xl p-6 text-center">
                    <div class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-300 mb-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <p class="text-rose-700 dark:text-rose-300 font-semibold">Unable to load labs.</p>
                    <p class="text-sm text-rose-600/80 dark:text-rose-300/80 mt-1">${message}</p>
                    <div class="mt-4 flex justify-center gap-3">
                        <button onclick="fetchLabs()" class="px-4 py-2 rounded-xl bg-primary text-white hover:bg-indigo-700">Retry</button>
                        <a href="settings.php" class="px-4 py-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Settings</a>
                    </div>
                </div>
            </div>
        `;
    }

    function fetchMonitorData() {
        if (controller) controller.abort();
        controller = new AbortController();
        const url = currentRoom ? `../api/monitor_data.php?scope=room&lab=${encodeURIComponent(currentRoom)}` : '../api/monitor_data.php';
        fetch(url, { signal: controller.signal, headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                if(!data || !data.success) return;
                const labs = data.labs || [];
                const sessions = data.sessions || [];
                const alerts = data.alerts || [];
                const issues = data.issues || [];
                // Update stat cards
                try {
                    const now = Date.now();
                    const online = sessions.filter(s => (now - new Date(s.last_heartbeat).getTime()) < 300000); // 5 min
                    const activeStudents = online.filter(s => s.current_user_id).length;
                    const idle = Math.max(online.length - activeStudents, 0);
                    const violations = (alerts || []).length;
                    const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
                    setText('stat-online-admin', online.length);
                    setText('stat-students-admin', activeStudents);
                    setText('stat-idle-admin', idle);
                    setText('stat-violations-admin', violations);
                } catch (e) {}
                const labsSig = JSON.stringify(labs);
                const sessionsSig = JSON.stringify(sessions);
                const alertsSig = JSON.stringify(alerts);
                const issuesSig = JSON.stringify(issues);
                allLabs = labs;
                if (!currentRoom) {
                    if (labsSig !== prevLabsSig) {
                        renderLabs(labs);
                        prevLabsSig = labsSig;
                    }
                    if (alertsSig !== prevAlertsSig) {
                        renderAlerts(alerts);
                        prevAlertsSig = alertsSig;
                    }
                } else {
                    if (sessionsSig !== prevSessionsSig || issuesSig !== prevIssuesSig) {
                        renderComputers(sessions, issues);
                        prevSessionsSig = sessionsSig;
                        prevIssuesSig = issuesSig;
                    }
                    const lab = allLabs.find(l => l.name === currentRoom);
                    if (lab) updateRoomHeader(lab);
                    if (alertsSig !== prevAlertsSig) {
                        renderAlerts(alerts);
                        prevAlertsSig = alertsSig;
                    }
                }
            }).catch(()=>{
                // Show a friendly error in labs container if initial load fails
                if (!currentRoom) {
                    showLabsError('Please check your login (Admin/Faculty) or server connection.');
                }
            });
    }

    function showRoom(roomName) {
        currentRoom = roomName;
        document.getElementById('room-selection').classList.add('hidden');
        document.getElementById('room-view').classList.remove('hidden');
        document.getElementById('current-room-title').textContent = roomName;
        
        // Find lab info immediately if available
        const lab = allLabs.find(l => l.name === roomName);
        if (lab) updateRoomHeader(lab);

        prevSessionsSig = '';
        prevIssuesSig = '';
        renderComputers([], []);
        fetchMonitorData();
    }

    function hideRoom() {
        currentRoom = null;
        document.getElementById('room-view').classList.add('hidden');
        document.getElementById('room-selection').classList.remove('hidden');
        prevLabsSig = '';
        fetchMonitorData();
    }

    function renderLabs(labs) {
        const container = document.getElementById('room-list-container');
        if (!container) return;
        
        if (labs.length === 0) {
            container.innerHTML = `
                <div class="col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 p-6 flex justify-center items-center">
                            <i class="fas fa-network-wired text-white text-4xl"></i>
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-gray-500 dark:text-gray-400">No labs found. Please contact admin.</p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        // Deduplicate and limit to 3 for both the bar and grid
        const uniq = [];
        const byName = new Set();
        labs.forEach(l => {
            const key = String(l.name || '').trim().toLowerCase();
            if (!byName.has(key)) {
                byName.add(key);
                uniq.push(l);
            }
        });
        const limited = uniq.slice(0,3);
        renderManagedLabs(limited);

        let html = '';
        limited.forEach(lab => {
            // gradient header card for admin selection too
            const icon = 'fa-network-wired';
            const headerGradient = 'bg-gradient-to-r from-indigo-500 to-purple-500';
            const labCount = lab.stations_count ?? 0;

            html += `
                <div onclick="showRoom('${lab.name}')" class="cursor-pointer bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-transform transform hover:-translate-y-1">
                    <div class="${headerGradient} p-6 flex justify-center items-center">
                        <i class="fas ${icon} text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 dark:text-white">${lab.name}</h4>
                        <p class="text-gray-500 dark:text-gray-400 mt-1">${labCount}</p>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    function renderManagedLabs(labs) {
        const bar = document.getElementById('managed-labs-bar');
        if (!bar) return;
        if (!labs || labs.length === 0) {
            bar.innerHTML = '<div class="text-gray-500 dark:text-gray-400">No labs assigned</div>';
            return;
        }
        // Deduplicate by name then limit to 3
        const uniq = [];
        const byName = new Set();
        labs.forEach(l => {
            const key = String(l.name || '').trim().toLowerCase();
            if (!byName.has(key)) {
                byName.add(key);
                uniq.push(l);
            }
        });
        const limited = uniq.slice(0,3);
        bar.innerHTML = limited.map(l => `
            <button class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md hover:bg-gray-50 dark:hover:bg-gray-700 transition-all"
                    onclick="showRoom('${l.name}')">
                <span class="h-9 w-9 rounded-lg bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                    <i class="fas fa-network-wired"></i>
                </span>
                <div class="text-left">
                    <div class="text-sm font-bold text-gray-800 dark:text-white">${l.name}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">${Math.max(Number(l.stations_count ?? 0), 30)} computers</div>
                </div>
            </button>
        `).join('');
    }

    function updateRoomHeader(lab) {
        const scheduleDiv = document.getElementById('current-room-schedule');
        if (!scheduleDiv) return;
        
        if (lab.course_name) {
            scheduleDiv.innerHTML = `
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mr-2 border border-emerald-200">
                    Ongoing
                </span>
                <span class="font-medium text-gray-900 dark:text-white">${lab.course_name}</span> 
                <span class="mx-2 text-gray-400">•</span> 
                <i class="fas fa-chalkboard-teacher mr-1 text-gray-500"></i> ${lab.faculty_name}
            `;
        } else {
            scheduleDiv.innerHTML = `<span class="italic text-gray-400">Free Time / Open Lab Usage</span>`;
        }
    }

    function renderComputers(sessions, issues) {
        const grid = document.getElementById('computers-grid');
        const labSessions = sessions.filter(s => !currentRoom || s.lab_name === currentRoom);
        const namesSet = new Set();
        for (let i = 1; i <= 30; i++) {
            const idStr = String(i).padStart(2, '0');
            namesSet.add(`PC-${idStr}`);
        }
        labSessions.forEach(s => { if (s.computer_name) namesSet.add(s.computer_name); });
        const names = Array.from(namesSet).sort((a,b)=> a.localeCompare(b, undefined, {numeric:true}));
        let html = '';
        const now = Date.now();
        names.forEach(name => {
            const session = labSessions.find(s => s.computer_name === name);
            const computerName = name;
            const displayId = name;

            // Check for issues
            // Heuristic match for issues too
            const issue = issues && issues.find(is => is.computer_name && (is.computer_name === computerName));

            if (session) {
                const isOnline = (now - new Date(session.last_heartbeat).getTime()) < 300000;
                const borderClass = issue ? "border-red-500" : (isOnline ? "border-emerald-500" : "border-gray-300 dark:border-gray-600");
                const statusDot = issue ? "bg-red-500" : (isOnline ? "bg-emerald-500" : "bg-gray-300 dark:bg-gray-600");
                const usageText = session.active_window ? session.active_window : (session.current_url ? new URL(session.current_url).hostname : 'Desktop');
                const errorBadge = issue ? `<span class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">Issue</span>` : '';
                
                html += `
                    <div onclick="openComputerDetails('${computerName}')" class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4 border-l-4 ${borderClass} relative transition-all hover:scale-105 cursor-pointer border-t border-r border-b border-gray-100 dark:border-gray-700 hover:shadow-lg">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-gray-800 dark:text-white">${displayId} ${errorBadge}</h4>
                            <span class="h-2.5 w-2.5 rounded-full ${statusDot} ${issue ? 'animate-pulse' : ''}"></span>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center text-xs text-gray-600 dark:text-gray-300">
                                <i class="fas fa-user w-4 text-gray-400"></i>
                                <span class="truncate font-medium">${session.user_name || 'Unknown'}</span>
                            </div>
                            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-id-card w-4 text-gray-400"></i>
                                <span class="truncate">${session.user_identifier || 'No ID'}</span>
                            </div>
                            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-chart-area w-4 text-gray-400"></i>
                                <span class="truncate" title="${usageText}">Usage: ${usageText}</span>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                 const borderClass = issue ? "border-red-500" : "border-gray-300 dark:border-gray-600";
                 const statusDot = issue ? "bg-red-500" : "bg-gray-300 dark:bg-gray-600";
                 const errorBadge = issue ? `<span class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">Issue</span>` : '';
                 
                 html += `
                    <div onclick="openComputerDetails('${computerName}')" class="bg-gray-50 dark:bg-gray-800/50 rounded-xl shadow-sm p-4 border-l-4 ${borderClass} relative transition-all hover:bg-white dark:hover:bg-gray-800 cursor-pointer border-t border-r border-b border-gray-100 dark:border-gray-700 group">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-gray-500 dark:text-gray-400 group-hover:text-gray-800 dark:group-hover:text-white">${displayId} ${errorBadge}</h4>
                            <span class="h-2.5 w-2.5 rounded-full ${statusDot} ${issue ? 'animate-pulse' : ''}"></span>
                        </div>
                        <div class="flex items-center justify-between">
                             <span class="text-xs text-gray-400 italic">Offline</span>
                             <span class="text-[10px] text-gray-500">Usage: N/A</span>
                        </div>
                    </div>
                 `;
            }
        });
        grid.innerHTML = html;
    }
    
    // ... rest of scripts
    
    function openComputerDetails(computerName) {
        document.getElementById('computerDetailsModal').classList.remove('hidden');
        document.getElementById('modal-computer-name').textContent = computerName;
        
        // Reset/Loading State
        document.getElementById('modal-current-session').innerHTML = '<p class="text-gray-500 italic dark:text-gray-400">Loading...</p>';
        document.getElementById('modal-history-list').innerHTML = '';
        document.getElementById('modal-issues-list').innerHTML = '<p class="text-gray-500 italic dark:text-gray-400">Loading...</p>';
        
        // Fetch details
        fetch(`../api/computer_details.php?name=${encodeURIComponent(computerName)}`)
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    // Update Session
                    const session = data.session;
                    if(session) {
                        document.getElementById('modal-current-session').innerHTML = `
                            <div class="flex justify-between">
                                <span class="font-bold text-gray-800 dark:text-white">${session.user_name}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">${session.start_time}</span>
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                                ID: ${session.user_identifier}
                            </div>
                        `;
                    } else {
                        document.getElementById('modal-current-session').innerHTML = '<p class="text-gray-500 italic dark:text-gray-400">No active session</p>';
                    }

                    // Update History
                    const history = data.history || [];
                    let historyHtml = '';
                    history.forEach(h => {
                        historyHtml += `
                            <tr>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">${h.user_name}</td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${h.start_time}</td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">${h.end_time || '-'}</td>
                            </tr>
                        `;
                    });
                    document.getElementById('modal-history-list').innerHTML = historyHtml;

                    // Update Issues
                    const issues = data.issues || [];
                    let issuesHtml = '';
                    if(issues.length > 0) {
                        issues.forEach(is => {
                            issuesHtml += `
                                <div class="bg-red-50 dark:bg-red-900/20 p-3 rounded-lg border border-red-100 dark:border-red-800">
                                    <div class="flex justify-between">
                                        <span class="font-bold text-red-800 dark:text-red-300 text-sm uppercase">${is.type}</span>
                                        <span class="text-xs text-red-600 dark:text-red-400">${is.timestamp}</span>
                                    </div>
                                    <p class="text-sm text-red-700 dark:text-red-300 mt-1">${is.description}</p>
                                    <div class="mt-2 text-right">
                                        <button onclick="resolveIssue(${is.id})" class="text-xs text-red-600 dark:text-red-400 hover:text-red-800 underline">Mark Resolved</button>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        issuesHtml = '<p class="text-gray-500 italic dark:text-gray-400 text-sm">No reported issues.</p>';
                    }
                    document.getElementById('modal-issues-list').innerHTML = issuesHtml;
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('modal-current-session').innerHTML = '<p class="text-red-500">Error loading data</p>';
            });
    }

    function closeComputerDetails() {
        document.getElementById('computerDetailsModal').classList.add('hidden');
    }

    function openAddRuleModal() {
        document.getElementById('addRuleModal').classList.remove('hidden');
        document.getElementById('rule_url').focus();
    }

    function closeAddRuleModal() {
        document.getElementById('addRuleModal').classList.add('hidden');
        document.getElementById('rule_url').value = '';
    }

    function saveRule() {
        const url = document.getElementById('rule_url').value;
        const category = document.getElementById('rule_category').value;
        const type = document.getElementById('rule_type').value;

        if(!url) return alert('Please enter a URL pattern');

        const btns = document.querySelectorAll('#addRuleModal button');
        btns.forEach(b => b.disabled = true);
        fetch('../api/policies.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ url_pattern: url.trim(), category, restriction_type: type })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                closeAddRuleModal();
                loadRules();
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => btns.forEach(b => b.disabled = false));
    }

    function loadRules() {
        fetch('../api/policies.php')
            .then(r => r.json())
            .then(d => {
                if (!d || !d.success) return;
                rules = d.rules || [];
                renderRules();
            }).catch(()=>{});
    }

    function renderRules() {
        const tbody = document.getElementById('rules-table-body');
        if (!tbody) return;
        if (!rules || rules.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No rules yet</td></tr>`;
            return;
        }
        tbody.innerHTML = rules.map(r => `
            <tr>
                <td class="px-6 py-4 text-sm text-gray-800 dark:text-white">${r.url_pattern}</td>
                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">${r.category}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold ${r.restriction_type === 'blocked' ? 'bg-red-100 text-red-800 border border-red-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200'}">
                        ${r.restriction_type}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <button data-id="${r.id}" class="text-xs font-bold text-red-600 hover:text-red-800 underline" onclick="deleteRule(event)">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    function deleteRule(e) {
        const id = e.currentTarget.getAttribute('data-id');
        if (!id) return;
        fetch(`../api/policies.php?id=${encodeURIComponent(id)}`, { method: 'DELETE' })
            .then(r => r.json())
            .then(d => {
                if (d && d.success) {
                    rules = rules.filter(x => String(x.id) !== String(id));
                    renderRules();
                }
            }).catch(()=>{});
    }
    function submitIssue() {
        const computerName = document.getElementById('modal-computer-name').textContent;
        const type = document.getElementById('issue-type').value;
        const desc = document.getElementById('issue-desc').value;

        if(!desc) return alert('Please describe the issue');

        fetch('../api/issues.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'report', computer: computerName, type, description: desc })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Issue reported successfully');
                document.getElementById('issue-desc').value = '';
                openComputerDetails(computerName); 
            } else {
                alert('Error: ' + data.message);
            }
        });
    }

    function resolveIssue(id) {
         fetch('../api/issues.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'resolve', id })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const computerName = document.getElementById('modal-computer-name').textContent;
                openComputerDetails(computerName);
            }
        });
    }

    function renderAlerts(alerts) {
        const container = document.getElementById('alerts-container');
        const list = document.getElementById('alerts-list');
        
        if(!alerts || alerts.length === 0) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');
        list.innerHTML = alerts.map(a => `<div class="mb-1">• ${a.message} <span class="text-xs opacity-75">(${a.time})</span></div>`).join('');
    }

    function startPolling() {
        if (pollHandle) clearInterval(pollHandle);
        pollHandle = setInterval(fetchMonitorData, 5000);
    }

    function fetchLabs() {
        try {
            const cache = localStorage.getItem('labsCache');
            if (cache) {
                const labs = JSON.parse(cache);
                if (Array.isArray(labs) && labs.length) {
                    renderLabs(labs);
                    prevLabsSig = JSON.stringify(labs);
                    allLabs = labs;
                }
            }
        } catch {}
        (async () => {
            const url = '../api/monitor_data.php?scope=labs';
            try {
                const r = await fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                const status = r.status;
                const text = await r.text();
                let d = null;
                try { d = JSON.parse(text); } catch {}
                if (!r.ok || !d || d.success !== true) {
                    showLabsError('Please make sure you are logged in as Admin/Faculty.');
                    return;
                }
                const labs = d.labs || [];
                allLabs = labs;
                const sig = JSON.stringify(labs);
                if (sig !== prevLabsSig) {
                    renderLabs(labs);
                    prevLabsSig = sig;
                    try { localStorage.setItem('labsCache', JSON.stringify(labs)); } catch {}
                }
            } catch (err) {
                showLabsError('Could not connect to the server. Please try again.');
                console.error('fetchLabs error:', err);
            }
        })();
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (pollHandle) clearInterval(pollHandle);
            if (controller) controller.abort();
        } else {
            fetchMonitorData();
            startPolling();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        fetchLabs();
        fetchMonitorData();
        startPolling();
        loadRules();
    });
</script>
