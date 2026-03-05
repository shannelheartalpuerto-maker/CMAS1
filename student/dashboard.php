<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$today = date('l, F d, Y');
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
    <!-- Top Header (Desktop) -->
    <div class="hidden md:flex justify-between items-center py-4 px-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Overview</h2>
        <div class="flex items-center space-x-4">
            <button onclick="toggleTheme()" class="p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-moon dark:hidden"></i>
                <i class="fas fa-sun hidden dark:inline"></i>
            </button>
            <div class="relative">
                <button id="userMenuBtn" aria-haspopup="true" aria-expanded="false"
                        class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-white/60 dark:bg-gray-800/60 backdrop-blur hover:bg-white dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-700 dark:text-gray-200 shadow-sm">
                    <span class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 font-semibold text-sm">
                        <?php echo strtoupper(substr($user['name'] ?? ($user['email'] ?? 'U'), 0, 1)); ?>
                    </span>
                    <span class="text-sm max-w-[14rem] truncate"><?php echo htmlspecialchars($user['email']); ?></span>
                    <i class="fas fa-chevron-down text-xs opacity-70"></i>
                </button>
                <div id="userMenu" class="absolute right-0 mt-2 min-w-44 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-xl py-2 hidden">
                    <a href="../api/logout.php" class="flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-8">
        <div class="relative rounded-3xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-sky-600 to-indigo-700 dark:from-sky-900 dark:to-indigo-900 transition-all duration-300">
            <div class="relative z-10">
                <h1 class="text-2xl md:text-3xl font-bold mb-2 text-white">Welcome, <?php echo htmlspecialchars($user['name'] ?? 'Student'); ?>! <span class="inline-block">👋</span></h1>
                <p class="text-indigo-100">You have 0 classes scheduled for today.</p>
                <span class="inline-flex items-center mt-4 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/30 backdrop-blur-sm">
                    <i class="fas fa-calendar-alt mr-2"></i> <?php echo htmlspecialchars($today); ?>
                </span>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-graduation-cap text-9xl text-white"></i>
            </div>
        </div>

        <div class="mb-6 bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="far fa-calendar text-primary"></i>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Today’s Schedule</h3>
                </div>
                <a href="../student/courses.php" class="text-sm font-semibold text-primary hover:text-indigo-700">View All</a>
            </div>
            <div class="p-8 text-center">
                <div class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300 mb-3">
                    <i class="far fa-calendar"></i>
                </div>
                <p class="text-gray-500 dark:text-gray-400">No classes scheduled for today.</p>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 items-stretch content-start">
            <!-- QR Scanner Card -->
            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card group h-full flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                        Scan Attendance
                    </h3>
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                         <i class="fas fa-qrcode"></i>
                    </div>
                </div>
                <div class="space-y-4 flex-1">
                    <div class="flex items-center space-x-3">
                        <button id="stuStartBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Start Camera</button>
                        <button id="stuStopBtn" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 hidden">Stop</button>
                    </div>
                    <div class="relative w-full rounded-2xl overflow-hidden shadow-inner border-2 border-dashed border-gray-300 dark:border-gray-600 bg-black">
                        <div id="studentReader" class="w-full" style="min-height: 280px;"></div>
                    </div>
                    <div id="stuStatus" class="text-sm text-gray-600 dark:text-gray-300"></div>
                    <div class="pt-4 mt-2 border-t border-gray-200 dark:border-gray-700">
                        <label for="manualStudentId" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Manual Log In</label>
                        <div class="mt-2 flex items-center gap-2">
                            <div class="relative flex-1">
                                <i class="fas fa-id-card absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input id="manualStudentId" type="text" placeholder="YYYY-XXXXX" inputmode="numeric" maxlength="10" pattern="\\d{4}-\\d{5}" autocomplete="off" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 pl-10 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <span id="manualValidIcon" class="absolute right-3 top-1/2 -translate-y-1/2 hidden text-emerald-500"><i class="fas fa-check-circle"></i></span>
                                <span id="manualInvalidIcon" class="absolute right-3 top-1/2 -translate-y-1/2 hidden text-rose-500"><i class="fas fa-exclamation-circle"></i></span>
                            </div>
                            <button id="manualLoginBtn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed" disabled>Log In</button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Use format YYYY-XXXXX (e.g., 2023-12345). Only digits are allowed.</p>
                        <div id="stuMeta" class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                            <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 px-3 py-2 flex items-center gap-2">
                                <span class="text-emerald-700 dark:text-emerald-300 font-semibold">Status</span>
                                <span id="stuMetaStatus" class="px-2 py-0.5 rounded-full text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-900/40">—</span>
                            </div>
                            <div class="rounded-lg bg-sky-50 dark:bg-sky-900/30 px-3 py-2">
                                <div class="text-sky-700 dark:text-sky-300 font-semibold">Last Log In</div>
                                <div id="stuMetaIn" class="text-sky-800 dark:text-sky-200 mt-0.5">—</div>
                            </div>
                            <div class="rounded-lg bg-fuchsia-50 dark:bg-fuchsia-900/30 px-3 py-2">
                                <div class="text-fuchsia-700 dark:text-fuchsia-300 font-semibold">Last Log Out</div>
                                <div id="stuMetaOut" class="text-fuchsia-800 dark:text-fuchsia-200 mt-0.5">—</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card h-full flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                        My Attendance
                    </h3>
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                         <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
                <?php require_once __DIR__ . '/../includes/attendance_component.php'; ?>
            </div>
            <!-- Recent Activity (moved beside My Attendance) -->
            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card h-full flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">My Recent Activity</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 text-xs rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">Live</span>
                        <span id="recentCount" class="text-sm text-gray-500 dark:text-gray-400">0 scans</span>
                    </div>
                </div>
                <div id="recentEmpty" class="flex-1 flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                    <i class="fas fa-clipboard-list text-3xl mb-2 opacity-40"></i>
                    <div class="text-sm">No scans yet today.</div>
                </div>
                <ul id="recentList" class="hidden divide-y divide-gray-200 dark:divide-gray-700"></ul>
            </div>
            
        </div>

        <!-- Announcements -->
        <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 items-stretch content-start">

            <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card h-full flex flex-col">
                 <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="p-2 bg-orange-50 dark:bg-orange-900/30 rounded-lg text-orange-600 dark:text-orange-400">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Announcements</h3>
                    </div>
                    <a href="../student/announcements.php" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium bg-indigo-600 text-white hover:bg-indigo-700">
                        View all
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
                <ul class="space-y-3 flex-1" id="dashAnnouncements">
                    <li class="p-4 bg-orange-50 dark:bg-orange-900/20 rounded-xl border border-orange-200 dark:border-orange-800 hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-3">
                                <div class="h-9 w-9 rounded-lg bg-white dark:bg-orange-950 flex items-center justify-center text-orange-600 dark:text-orange-300 border border-orange-200 dark:border-orange-800">
                                    <i class="fas fa-exclamation-circle"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 border border-orange-200">Maintenance</span>
                                    </div>
                                    <p class="mt-1 text-sm font-semibold text-orange-800 dark:text-orange-200">Lab Maintenance</p>
                                    <p class="text-xs text-orange-700 dark:text-orange-300 mt-1 leading-relaxed">Computer Lab 3 will be closed for maintenance this Friday from 2 PM to 5 PM.</p>
                                </div>
                            </div>
                            <span class="text-xs text-orange-700/70 dark:text-orange-300/70 whitespace-nowrap">Fri 2:00–5:00 PM</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Onboarding Modal -->
    <?php if (!empty($isFirstLogin)): ?>
    <div id="onboarding-modal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 dark:bg-indigo-900 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-rocket text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                Welcome to the Lab System!
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-300">
                                    We're glad to have you here. Here are a few things you can do:
                                </p>
                                <ul class="list-disc list-inside mt-2 text-sm text-gray-500 dark:text-gray-300 space-y-1">
                                    <li>View your enrolled courses and upcoming deadlines.</li>
                                    <li>Check your attendance records.</li>
                                    <li>Use your QR code for easy lab access.</li>
                                    <li>Update your profile settings.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" id="acknowledge-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Get Started
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('acknowledge-btn').addEventListener('click', async function() {
            try {
                const response = await fetch('../api/acknowledge_onboarding.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                const result = await response.json();
                if (result.success) {
                    document.getElementById('onboarding-modal').classList.add('hidden');
                } else {
                    console.error('Failed to acknowledge onboarding:', result.message);
                    // Hide anyway to not block user
                    document.getElementById('onboarding-modal').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error acknowledging onboarding:', error);
                document.getElementById('onboarding-modal').classList.add('hidden');
            }
        });
    </script>
    <?php endif; ?>
</main>

<script src="../assets/vendor/html5-qrcode.min.js"></script>
<script>
    let studentScanner = null;
    let scanSource = 'qr';
    function startStudentScanner() {
        if (!studentScanner) studentScanner = new Html5Qrcode("studentReader");
        const config = { fps: 10, qrbox: { width: 220, height: 220 } };
        scanSource = 'qr';
        Html5Qrcode.getCameras().then(devices => {
            const cam = devices && devices.length ? (devices.find(d => /back|rear|environment/i.test(d.label)) || devices[0]) : null;
            const constraints = cam ? { deviceId: { exact: cam.id } } : { facingMode: "environment" };
            return studentScanner.start(constraints, config, onStuScan);
        }).then(() => {
            document.getElementById('stuStartBtn').classList.add('hidden');
            document.getElementById('stuStopBtn').classList.remove('hidden');
            setStatus("Camera started");
        }).catch(() => {
            studentScanner.start({ facingMode: "user" }, config, onStuScan)
                .then(() => {
                    document.getElementById('stuStartBtn').classList.add('hidden');
                    document.getElementById('stuStopBtn').classList.remove('hidden');
                    setStatus("Camera started");
                })
                .catch(() => setStatus("Unable to start camera"));
        });
    }
    function stopStudentScanner() {
        if (studentScanner) {
            studentScanner.stop().then(() => {
                document.getElementById('stuStartBtn').classList.remove('hidden');
                document.getElementById('stuStopBtn').classList.add('hidden');
                setStatus("Camera stopped");
            });
        }
    }
    function onStuScan(text) {
        fetch('../api/attendance_scan.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ user_id: text, source: scanSource })
        }).then(r => r.json()).then(d => {
            if (d && d.success) {
                const time = d.time || new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                const type = d.type === 'in' ? 'IN' : 'OUT';
                const dur = d.duration ? ` • ${d.duration}` : '';
                setStatusHtml(`<span class="px-2 py-0.5 rounded-full ${d.type==='in'?'bg-emerald-100 text-emerald-700':'bg-rose-100 text-rose-700'}">${type}</span> at <strong>${time}</strong>${dur}`);
                const statusChip = document.getElementById('stuMetaStatus');
                const lastIn = document.getElementById('stuMetaIn');
                const lastOut = document.getElementById('stuMetaOut');
                if (d.type === 'in') {
                    if (statusChip) { statusChip.textContent = 'IN'; statusChip.className = 'px-2 py-0.5 rounded-full text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-900/40'; }
                    if (lastIn) lastIn.textContent = time;
                    localStorage.setItem('stu_last_in', time);
                } else {
                    if (statusChip) { statusChip.textContent = 'OUT'; statusChip.className = 'px-2 py-0.5 rounded-full text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-900/40'; }
                    if (lastOut) lastOut.textContent = time;
                    localStorage.setItem('stu_last_out', time);
                }
                addRecent(d.type, time, scanSource);
            } else {
                setStatus(d.message || 'Failed');
            }
        }).catch(()=> setStatus('Network error'));
    }
    function setStatus(msg) {
        document.getElementById('stuStatus').textContent = msg;
    }
    function setStatusHtml(html) {
        document.getElementById('stuStatus').innerHTML = html;
    }
    document.getElementById('stuStartBtn').addEventListener('click', startStudentScanner);
    document.getElementById('stuStopBtn').addEventListener('click', stopStudentScanner);
    (function setupUserMenu(){
        const btn = document.getElementById('userMenuBtn');
        const menu = document.getElementById('userMenu');
        if (!btn || !menu) return;
        function closeMenu() {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
        function openToggle(e) {
            e.stopPropagation();
            const willShow = menu.classList.contains('hidden');
            if (willShow) {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                closeMenu();
            }
        }
        btn.addEventListener('click', openToggle);
        document.addEventListener('click', closeMenu);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
    })();
    function manualLogin() {
        const input = document.getElementById('manualStudentId');
        if (!input) return;
        const id = input.value.replace(/\D/g, '');
        if (id.length !== 9) { 
            setStatus('Enter a valid ID (YYYY-XXXXX)'); 
            input.classList.add('ring-2','ring-rose-500');
            setTimeout(()=>input.classList.remove('ring-rose-500','ring-2'),700);
            return; 
        }
        const formatted = id.slice(0,4) + '-' + id.slice(4);
        setStatus('Submitting...');
        scanSource = 'manual';
        onStuScan(formatted);
        input.value = '';
        updateManualUi('');
    }
    const manualBtn = document.getElementById('manualLoginBtn');
    if (manualBtn) manualBtn.addEventListener('click', manualLogin);
    const manualInput = document.getElementById('manualStudentId');
    // Auto-format Student ID to YYYY-XXXXX and validate UI
    const validIcon = document.getElementById('manualValidIcon');
    const invalidIcon = document.getElementById('manualInvalidIcon');
    function updateManualUi(rawDigits) {
        const btn = document.getElementById('manualLoginBtn');
        const isValid = rawDigits.length === 9;
        if (btn) btn.disabled = !isValid;
        if (validIcon && invalidIcon) {
            validIcon.classList.toggle('hidden', !isValid);
            invalidIcon.classList.toggle('hidden', isValid || rawDigits.length === 0);
        }
    }
    function formatStudentId(el) {
        if (!el) return;
        let digits = el.value.replace(/\D/g, '').slice(0, 9);
        let display = digits.slice(0, 4);
        if (digits.length > 4) {
            display += '-' + digits.slice(4);
        }
        el.value = display;
        updateManualUi(digits);
    }
    if (manualInput) manualInput.addEventListener('input', () => formatStudentId(manualInput));
    if (manualInput) manualInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            manualLogin();
        }
    });

    let recentData = [];
    function addRecent(type, time, source='qr') {
        const ts = Date.now();
        recentData.unshift({ type, time, ts, source });
        if (recentData.length > 10) recentData.pop();
        renderRecent();
    }
    function renderRecent() {
        const list = document.getElementById('recentList');
        const empty = document.getElementById('recentEmpty');
        const cnt = document.getElementById('recentCount');
        if (!list || !empty || !cnt) return;
        cnt.textContent = `${recentData.length} ${recentData.length === 1 ? 'scan' : 'scans'}`;
        if (recentData.length === 0) {
            list.classList.add('hidden');
            empty.classList.remove('hidden');
            list.innerHTML = '';
            return;
        }
        empty.classList.add('hidden');
        list.classList.remove('hidden');
        list.innerHTML = recentData.map(e => {
            const cls = e.type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700';
            const label = e.type === 'in' ? 'IN' : 'OUT';
            const srcIcon = e.source === 'manual' ? '<i class="fas fa-keyboard text-gray-400 ml-2"></i>' : '<i class="fas fa-qrcode text-gray-400 ml-2"></i>';
            return `<li class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-full text-xs ${cls}">${label}</span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">${e.time}</span>${srcIcon}
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">${new Date(e.ts).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span>
                    </li>`;
        }).join('');
    }
    async function loadRecent() {
        const today = new Date().toISOString().slice(0,10);
        const params = new URLSearchParams({ start_date: today, end_date: today, limit: 100 });
        const r = await fetch(`/api/attendance_center.php?${params}`);
        const d = await r.json();
        if (!d || !d.success) return;
        const events = [];
        (d.data || []).forEach(x => {
            if (x.time_in) events.push({ type: 'in', t: x.time_in });
            if (x.time_out) events.push({ type: 'out', t: x.time_out });
        });
        events.sort((a,b) => new Date(b.t) - new Date(a.t));
        recentData = events.slice(0, 10).map(ev => ({
            type: ev.type,
            time: new Date(ev.t).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}),
            ts: new Date(ev.t).getTime()
        }));
        renderRecent();
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lastIn = localStorage.getItem('stu_last_in');
        const lastOut = localStorage.getItem('stu_last_out');
        if (lastIn) {
            const el = document.getElementById('stuMetaIn');
            if (el) el.textContent = lastIn;
        }
        if (lastOut) {
            const el = document.getElementById('stuMetaOut');
            if (el) el.textContent = lastOut;
        }
        loadRecent();
        setInterval(loadRecent, 15000);
    });
</script>

<!-- usage chart moved to student/usage.php -->

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
