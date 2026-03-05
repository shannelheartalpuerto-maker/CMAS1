<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? 'student';
?>
<?php if (in_array($role, ['admin','faculty'])): ?>
<div id="attendance-component" class="bg-white dark:bg-gray-800/70 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
    <!-- main header row -->
    <div class="px-6 py-5 flex justify-between items-center bg-gray-50/80 dark:bg-gray-800/60 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Attendance</h2>
        <div class="flex items-center gap-2">
            <!-- simple export toggle placeholder -->
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" value="" class="sr-only peer" id="exportToggle">
                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-600 rounded-full peer dark:bg-gray-700 peer-checked:bg-indigo-600 transition-colors"></div>
                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300">Export</span>
            </label>
        </div>
    </div>

    <!-- student attendance header -->
    <div class="px-6 py-5 border-b border-gray-700 flex justify-between items-center bg-gray-900/40">
        <div class="flex items-center space-x-3">
            <span class="w-10 h-10 rounded-xl bg-indigo-700 text-white flex items-center justify-center"><i class="fas fa-list-check"></i></span>
            <div>
                <h3 class="text-lg font-bold text-white">Student Attendance</h3>
                <div class="text-xs text-gray-300">Simple guided attendance</div>
            </div>
            <span id="activeBadge" class="hidden ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-indigo-600 text-white">Active</span>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-white text-sm flex items-center space-x-2">
                <span id="headerTotal">0</span>
                <span>/</span>
                <span id="headerTimer">00:00</span>
            </div>
            <button id="exportCsvBtnLite" class="hidden bg-indigo-600 text-white px-3 py-2 rounded-lg hover:bg-indigo-700 shadow-sm hover:shadow transition"><i class="fas fa-file-export mr-1"></i> Export</button>
        </div>
    </div>

    <div class="p-6 space-y-6">
        <!-- move summaryBar up so counts appear near top -->
        <div id="summaryBar" class="hidden rounded-xl border border-gray-100 dark:border-gray-700 bg-white/60 dark:bg-gray-800/60 p-3 grid grid-cols-3 gap-3 text-center">
            <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 py-2">
                <div class="text-xs text-emerald-600 dark:text-emerald-300">Present</div>
                <div id="countPresent" class="text-lg font-bold text-emerald-700 dark:text-emerald-300">0</div>
            </div>
            <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 py-2">
                <div class="text-xs text-amber-600 dark:text-amber-300">Late</div>
                <div id="countLate" class="text-lg font-bold text-amber-700 dark:text-amber-300">0</div>
            </div>
            <div class="rounded-lg bg-rose-50 dark:bg-rose-900/30 py-2">
                <div class="text-xs text-rose-600 dark:text-rose-300">Absent</div>
                <div id="countAbsent" class="text-lg font-bold text-rose-700 dark:text-rose-300">0</div>
            </div>
        </div>

        <div id="todayCard" class="rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50/80 dark:bg-gray-800/60 p-4 flex items-center justify-between">
            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Today’s Session</div>
                <div class="mt-1 text-lg font-bold text-gray-900 dark:text-white" id="todayCourse">—</div>
                <div class="text-sm text-gray-600 dark:text-gray-300" id="todayMeta">—</div>
                <div id="todayStats" class="mt-2 flex items-center gap-4 text-sm text-gray-700 dark:text-gray-300">
                    <div class="flex items-center gap-1"><i class="fas fa-check-circle text-emerald-500"></i> <span id="todayPresent">0</span></div>
                    <div class="flex items-center gap-1"><i class="fas fa-clock text-amber-500"></i> <span id="todayLate">0</span></div>
                    <div class="flex items-center gap-1"><i class="fas fa-times-circle text-rose-500"></i> <span id="todayAbsent">0</span></div>
                </div>
            </div>
            <div class="text-right flex items-center gap-4">
                <div class="flex flex-col items-end">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Total Students</div>
                    <div class="relative">
                        <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white flex items-center justify-center font-extrabold shadow-md"><span id="todayTotal">0</span></div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <button id="startBtn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-sm hover:shadow transition inline-flex items-center justify-center gap-2"><i class="fas fa-play text-xs"></i><span>Start Sync</span></button>
                    <button id="finishBtn" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 shadow-sm hover:shadow transition hidden inline-flex items-center justify-center gap-2"><i class="fas fa-save text-xs"></i><span>Finish & Save</span></button>
                </div>
            </div>
        </div>
        <div id="checklist" class="hidden rounded-xl border border-gray-100 dark:border-gray-700 bg-white/60 dark:bg-gray-800/60">
            <div class="overflow-x-auto rounded-xl">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Section</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody id="rosterBody" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700"></tbody>
                </table>
            </div>
        </div>
        <div id="quickAdd" class="hidden grid grid-cols-1 md:grid-cols-3 gap-2">
            <input id="quickAddName" type="text" class="md:col-span-1 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Student name">
            <input id="quickAddSection" type="text" class="md:col-span-1 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Section">
            <button id="quickAddBtn" class="md:col-span-1 px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">+ Add Student</button>
        </div>
        <div>
            <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-2">Past Sessions</div>
            <ul id="historyList" class="space-y-2"></ul>
        </div>
    </div>
</div>
<script>
(() => {
    const today = new Date().toISOString().slice(0,10);
    const state = { sessionId: null, theDate: today, roster: [], started: false };
    const by = (id) => document.getElementById(id);
    const todayCourse = by('todayCourse');
    const todayMeta = by('todayMeta');
    const todayTotal = by('todayTotal');
    const startBtn = by('startBtn');
    const finishBtn = by('finishBtn');
    const summaryBar = by('summaryBar');
    const checklist = by('checklist');
    const historyList = by('historyList');
    const quickAdd = by('quickAdd');
    const quickAddName = by('quickAddName');
    const quickAddSection = by('quickAddSection');
    const countPresent = by('countPresent');
    const countLate = by('countLate');
    const countAbsent = by('countAbsent');
    const headerTotal = by('headerTotal');
    const headerTimer = by('headerTimer');
    let timerInterval = null;

    function startTimer() {
        let seconds = 0;
        headerTimer.textContent = '00:00';
        timerInterval = setInterval(() => {
            seconds++;
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            headerTimer.textContent = `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        }, 1000);
    }
    function stopTimer() {
        if (timerInterval) clearInterval(timerInterval);
    }

    function cycle(status) {
        if (status === 'present') return 'late';
        if (status === 'late') return 'absent';
        return 'present';
    }
    function statusBadge(s) {
        const map = {
            present: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
            late: 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
            absent: 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300'
        };
        const label = s.charAt(0).toUpperCase() + s.slice(1);
        return `<span class="px-2 py-1 text-xs rounded-full ${map[s]}">${label}</span>`;
    }
    function updateCounters() {
        const p = state.roster.filter(r => r.status === 'present').length;
        const l = state.roster.filter(r => r.status === 'late').length;
        const a = state.roster.filter(r => r.status === 'absent').length;
        countPresent.textContent = p;
        countLate.textContent = l;
        countAbsent.textContent = a;
        if (headerTotal) headerTotal.textContent = state.roster.length;
        // update today header stats if present
        const tp = document.getElementById('todayPresent');
        const tl = document.getElementById('todayLate');
        const ta = document.getElementById('todayAbsent');
        if (tp) tp.textContent = p;
        if (tl) tl.textContent = l;
        if (ta) ta.textContent = a;
    }
    function renderChecklist() {
        const bodyEl = document.getElementById('rosterBody');
        if (!bodyEl) return;
        bodyEl.innerHTML = '';
        state.roster.forEach((st, idx) => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors';
            tr.innerHTML = `
                <td class="px-6 py-3 text-sm text-gray-500 dark:text-gray-400">${idx + 1}</td>
                <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">${st.name}</td>
                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">${st.section || '—'}</td>
                <td class="px-6 py-3">${statusBadge(st.status)}</td>
                <td class="px-6 py-3 text-right">
                    <button class="px-2 py-1 rounded bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs hover:bg-gray-300 dark:hover:bg-gray-600" data-action="cycle" data-id="${st.user_id}">Change</button>
                </td>
            `;
            bodyEl.appendChild(tr);
        });
        // attach listeners
        bodyEl.querySelectorAll('button[data-action="cycle"]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                const item = state.roster.find(r => r.user_id == id);
                if (!item) return;
                item.status = cycle(item.status);
                renderChecklist();
                updateCounters();
            });
        });
        updateCounters();
    }
    function chooseLatestSession(rows) {
        if (!rows || rows.length === 0) return null;
        rows.sort((a,b) => (new Date(b.start_time||b.the_date)) - (new Date(a.start_time||a.the_date)));
        const sid = rows[0].session_id || null;
        return sid;
    }
    async function loadToday() {
        const params = new URLSearchParams({ start_date: today, end_date: today, limit: 500 });
        const res = await fetch(`/api/attendance_center.php?${params}`);
        const data = await res.json();
        if (!data || !data.success) return;
        const rows = data.data || [];
        const sessionId = chooseLatestSession(rows);
        state.sessionId = sessionId;
        const roster = [];
        rows.filter(r => (sessionId ? r.session_id == sessionId : true)).forEach(r => {
            roster.push({
                user_id: r.student_id,
                name: r.student_name || 'Student',
                section: r.course_name || '—',
                status: r.status || 'absent'
            });
        });
        // de-dup by user_id
        const map = new Map();
        roster.forEach(r => { if (!map.has(r.user_id)) map.set(r.user_id, r); });
        state.roster = Array.from(map.values());
        todayCourse.textContent = (rows[0] && rows[0].course_name) ? rows[0].course_name : 'No Session';
        todayMeta.textContent = (rows[0] && rows[0].start_time) ? new Date(rows[0].start_time).toLocaleString() : today;
        todayTotal.textContent = state.roster.length;
        if (headerTotal) headerTotal.textContent = state.roster.length;
    }
    async function loadHistory() {
        const end = new Date(); const start = new Date(); start.setDate(end.getDate()-7);
        const params = new URLSearchParams({ start_date: start.toISOString().slice(0,10), end_date: end.toISOString().slice(0,10), limit: 100 });
        const res = await fetch(`/api/attendance_center.php?${params}`);
        const data = await res.json();
        if (!data || !data.success) return;
        const groups = {};
        (data.data || []).forEach(r => {
            const date = r.the_date || (r.start_time||'').slice(0,10);
            const course = r.course_name || 'Unknown';
            const sid = r.session_id || 'none';
            const key = `${date}|${course}|${sid}`;
            if (!groups[key]) {
                groups[key] = { date, course, session: sid, present:0, late:0, absent:0, total:0, start: r.start_time, end: r.end_time };
            }
            groups[key].total++;
            if (r.status === 'present') groups[key].present++;
            else if (r.status === 'late') groups[key].late++;
            else if (r.status === 'absent') groups[key].absent++;
        });
        historyList.innerHTML = Object.values(groups).slice(0,5).map(g => {
            const timeRange = g.start ? `${new Date(g.start).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'})}` : '';
            return `<li class="flex flex-col sm:flex-row sm:items-center sm:justify-between rounded-lg border border-gray-100 dark:border-gray-700 bg-white/60 dark:bg-gray-800/60 px-4 py-3">
                        <div class="mb-1 sm:mb-0 text-sm">
                            <span class="font-medium">${g.date}</span>
                            ${timeRange ? `<span class="text-gray-500 dark:text-gray-400">(${timeRange})</span>` : ''}
                            — ${g.course}
                        </div>
                        <div class="flex items-center space-x-3 text-xs">
                            <span class="text-emerald-500">${g.present}/${g.total}</span>
                            <span class="text-amber-500">${g.late}</span>
                            <span class="text-rose-500">${g.absent}</span>
                        </div>
                    </li>`;
        }).join('');
    }
    startBtn.addEventListener('click', () => {
        state.started = true;
        startBtn.classList.add('hidden');
        finishBtn.classList.remove('hidden');
        summaryBar.classList.remove('hidden');
        checklist.classList.remove('hidden');
        quickAdd.classList.remove('hidden');
        document.getElementById('activeBadge').classList.remove('hidden');
        document.getElementById('todayCard').classList.add('ring-2','ring-indigo-400/60');
        renderChecklist();
        startTimer();
    });
    finishBtn.addEventListener('click', async () => {
        finishBtn.disabled = true;
        finishBtn.classList.add('opacity-70','cursor-not-allowed');
        const icon = finishBtn.querySelector('i');
        const label = finishBtn.querySelector('span');
        if (icon && label) { icon.className = 'fas fa-circle-notch fa-spin text-xs'; label.textContent = 'Saving...'; }
        const payload = {
            action: 'save_checklist',
            session_id: state.sessionId,
            the_date: state.theDate,
            items: state.roster.map(r => ({ user_id: r.user_id, status: r.status }))
        };
        const res = await fetch('/api/attendance_center.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const d = await res.json();
        if (d && d.success) {
            if (icon && label) { icon.className = 'fas fa-check text-xs'; label.textContent = 'Session Saved'; }
            finishBtn.classList.remove('opacity-70','cursor-not-allowed');
            finishBtn.disabled = false;
            document.getElementById('exportCsvBtnLite').classList.remove('hidden');
            document.getElementById('printBtnLite').classList.remove('hidden');
            document.getElementById('activeBadge').classList.add('hidden');
            document.getElementById('todayCard').classList.remove('ring-2','ring-indigo-400/60');
            stopTimer();
        } else {
            if (icon && label) { icon.className = 'fas fa-save text-xs'; label.textContent = 'Finish & Save'; }
            finishBtn.classList.remove('opacity-70','cursor-not-allowed');
            finishBtn.disabled = false;
        }
    });
    by('quickAddBtn').addEventListener('click', () => {
        const nameVal = (quickAddName?.value || '').trim();
        const sectionVal = (quickAddSection?.value || '').trim();
        if (!nameVal) return;
        const tempId = 'manual_' + Math.random().toString(36).slice(2);
        state.roster.push({ user_id: tempId, name: nameVal, section: sectionVal || '—', status: 'present' });
        if (quickAddName) quickAddName.value = '';
        if (quickAddSection) quickAddSection.value = '';
        renderChecklist();
    });
    [quickAddName, quickAddSection].forEach(el => {
        el?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                by('quickAddBtn').click();
            }
        });
    });
    loadToday();
    loadHistory();
})();
</script>
<?php else: ?>
<div id="attendance-component" class="bg-white dark:bg-gray-800/70 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/80 dark:bg-gray-800/60">
        <div class="flex items-center space-x-3">
            <span class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center"><i class="fas fa-clipboard-list"></i></span>
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Attendance</h3>
                <div class="text-xs text-gray-500 dark:text-gray-400">Monitor and manage records</div>
            </div>
            <span id="liveBadge" class="ml-2 px-2 py-1 text-xs font-semibold text-green-600 bg-green-100 rounded-full dark:bg-green-900 dark:text-green-200">Live</span>
        </div>
        <div class="flex items-center gap-2">
            <button id="exportCsvBtn" class="bg-green-600 text-white px-3 py-2 rounded-lg hover:bg-green-700 shadow-sm hover:shadow transition"><i class="fas fa-file-csv mr-1"></i> Export</button>
            <button id="printBtn" class="bg-gray-600 text-white px-3 py-2 rounded-lg hover:bg-gray-700 shadow-sm hover:shadow transition"><i class="fas fa-print mr-1"></i> Print</button>
        </div>
    </div>
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 items-end">
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Start Date</label>
                <input type="date" id="att-start" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">End Date</label>
                <input type="date" id="att-end" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="md:col-span-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Search</label>
                <div class="flex items-center space-x-2">
                    <input type="text" id="att-q" placeholder="<?php echo $role === 'student' ? 'Course, date' : 'Student, course'; ?>" class="mt-1 w-full max-w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 dark:bg-gray-700 dark:text-white h-10 px-3">
                    <button id="att-filter" class="mt-1 shrink-0 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-sm hover:shadow transition h-10">Filter</button>
                </div>
                <div class="mt-2 flex flex-wrap gap-2">
                    <button class="px-2.5 py-1 text-xs rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition" id="presetToday">Today</button>
                    <button class="px-2.5 py-1 text-xs rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition" id="presetWeek">Last 7 Days</button>
                </div>
            </div>
        </div>

        

        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-700 max-h-96 relative">
                    <?php if ($role === 'student'): ?>
                    <tr>
                        <th colspan="6">
                            <div class="mb-3 grid grid-cols-3 gap-3">
                                <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 py-2 text-center">
                                    <div class="text-xs text-emerald-600 dark:text-emerald-300">Present</div>
                                    <div id="studCountPresent" class="text-lg font-bold text-emerald-700 dark:text-emerald-300">0</div>
                                </div>
                                <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 py-2 text-center">
                                    <div class="text-xs text-amber-600 dark:text-amber-300">Late</div>
                                    <div id="studCountLate" class="text-lg font-bold text-amber-700 dark:text-amber-300">0</div>
                                </div>
                                <div class="rounded-lg bg-rose-50 dark:bg-rose-900/30 py-2 text-center">
                                    <div class="text-xs text-rose-600 dark:text-rose-300">Absent</div>
                                    <div id="studCountAbsent" class="text-lg font-bold text-rose-700 dark:text-rose-300">0</div>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <?php endif; ?>
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700/50 sticky top-0 z-10">
                    <?php if ($role === 'student'): ?>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider"><?php echo $role === 'admin' ? 'Select' : '#'; ?></th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                    <?php endif; ?>
                </thead>
                <tbody id="att-body" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700"></tbody>
            </table>
        </div>
        <div id="att-empty" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500 hidden">
            <i class="fas fa-clipboard-list text-4xl mb-3 opacity-30"></i>
            <p class="text-sm">No records found.</p>
        </div>
        <div class="flex justify-center mt-4">
            <button id="loadMoreBtn" class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600">Load More</button>
        </div>
        <div id="attToast" class="fixed bottom-6 right-6 z-50 hidden">
            <div id="attToastBox" class="px-4 py-3 rounded-xl shadow-lg bg-green-600 text-white"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const role = '<?php echo $role; ?>';
    const body = document.getElementById('att-body');
    const empty = document.getElementById('att-empty');
    const bulkBar = document.getElementById('bulkBar');
    const selected = new Set();
    const selectedCount = document.getElementById('selectedCount');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const liveBadge = document.getElementById('liveBadge');
    let page = 1;
    const limit = 20;
    let debounceTimer = null;
    const bulkBtns = Array.from(document.querySelectorAll('.bulk-btn'));
    function toast(msg, type='success') {
        const el = document.getElementById('attToast');
        const box = document.getElementById('attToastBox');
        box.className = 'px-4 py-3 rounded-xl shadow-lg text-white ' + (type === 'success' ? 'bg-green-600' : 'bg-red-600');
        box.textContent = msg;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 2000);
    }
    function updateBulkButtons() {
        const disabled = selected.size === 0;
        bulkBtns.forEach(b => {
            b.disabled = disabled;
            if (disabled) b.classList.add('opacity-50','cursor-not-allowed');
            else b.classList.remove('opacity-50','cursor-not-allowed');
        });
    }

    function badge(status) {
        if (status === 'present') return '<span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">Present</span>';
        if (status === 'late') return '<span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">Late</span>';
        return '<span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300">Absent</span>';
    }

    function skeleton(count=5) {
        body.innerHTML = '';
        empty.classList.add('hidden');
        for (let i=0;i<count;i++) {
            body.insertAdjacentHTML('beforeend', `
              <tr>
                <td class="px-6 py-4"><div class="h-4 w-8 bg-gray-200 dark:bg-gray-700 animate-pulse rounded"></div></td>
                <td class="px-6 py-4"><div class="h-4 w-32 bg-gray-200 dark:bg-gray-700 animate-pulse rounded"></div></td>
                <td class="px-6 py-4"><div class="h-4 w-24 bg-gray-200 dark:bg-gray-700 animate-pulse rounded"></div></td>
                <td class="px-6 py-4"><div class="h-4 w-20 bg-gray-200 dark:bg-gray-700 animate-pulse rounded"></div></td>
                <td class="px-6 py-4"><div class="h-6 w-20 bg-gray-200 dark:bg-gray-700 animate-pulse rounded-full"></div></td>
                <td class="px-6 py-4"><div class="h-4 w-24 bg-gray-200 dark:bg-gray-700 animate-pulse rounded"></div></td>
              </tr>
            `);
        }
    }

    function calcDuration(tIn, tOut) {
        if (!tIn || !tOut) return '—';
        const a = new Date(tIn), b = new Date(tOut);
        const ms = Math.max(0, b - a);
        const h = Math.floor(ms / 3600000);
        const m = Math.floor((ms % 3600000) / 60000);
        const s = Math.floor((ms % 60000) / 1000);
        const hh = String(h).padStart(2,'0');
        const mm = String(m).padStart(2,'0');
        const ss = String(s).padStart(2,'0');
        return `${hh}:${mm}:${ss}`;
    }

    function render(rows) {
        body.innerHTML = '';
        if (!rows || rows.length === 0) {
            empty.classList.remove('hidden');
            return;
        }
        empty.classList.add('hidden');
        rows.forEach((r, i) => {
            if (role === 'student') {
                body.insertAdjacentHTML('beforeend', `
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-800/50 transition-colors odd:bg-white even:bg-gray-50 dark:odd:bg-gray-800 dark:even:bg-gray-800/60">
                        <td class="px-6 py-4">${i + 1}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">${r.time_in || '-'}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">${r.time_out || '-'}</td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">${calcDuration(r.time_in, r.time_out)}</td>
                        <td class="px-6 py-4">${badge(r.status)}</td>
                    </tr>
                `);
            } else {
                const selCell = role === 'admin' 
                    ? `<input type="checkbox" class="row-check" data-id="${r.record_id}">`
                    : `${i+1}`;
                body.insertAdjacentHTML('beforeend', `
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-800/50 transition-colors odd:bg-white even:bg-gray-50 dark:odd:bg-gray-800 dark:even:bg-gray-800/60">
                        <td class="px-6 py-4">${selCell}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">${r.student_name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${r.course_name || '-'}</td>
                        <td class="px-6 py-4">${badge(r.status)}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">${r.time_in || '-'}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">${r.time_out || '-'}</td>
                        <td class="px-6 py-4">
                            <div class="inline-flex space-x-2">
                                <button class="px-2 py-1 rounded bg-green-600 text-white text-xs hover:bg-green-700" data-action="mark" data-status="present" data-id="${r.record_id}">Present</button>
                                <button class="px-2 py-1 rounded bg-yellow-600 text-white text-xs hover:bg-yellow-700" data-action="mark" data-status="late" data-id="${r.record_id}">Late</button>
                                <button class="px-2 py-1 rounded bg-red-600 text-white text-xs hover:bg-red-700" data-action="mark" data-status="absent" data-id="${r.record_id}">Absent</button>
                            </div>
                        </td>
                    </tr>
                `);
            }
        });
        if (role === 'admin') {
            bulkBar.classList.remove('hidden');
            document.querySelectorAll('.row-check').forEach(cb => {
                cb.addEventListener('change', () => {
                    const id = cb.getAttribute('data-id');
                    if (cb.checked) selected.add(id); else selected.delete(id);
                    selectedCount.textContent = `${selected.size} selected`;
                    updateBulkButtons();
                });
            });
            updateBulkButtons();
        }
        document.querySelectorAll('button[data-action="mark"]').forEach(btn => {
            btn.addEventListener('click', () => {
                markStatus(btn.getAttribute('data-id'), btn.getAttribute('data-status'));
            });
        });
    }

    function getParams() {
        const start = document.getElementById('att-start').value;
        const end = document.getElementById('att-end').value;
        const q = document.getElementById('att-q').value;
        const params = new URLSearchParams();
        if (start) params.append('start_date', start);
        if (end) params.append('end_date', end);
        if (q) params.append('q', q);
        params.append('page', page);
        params.append('limit', limit);
        return params.toString();
    }

    function loadData(append=false) {
        skeleton(!append ? 6 : 0);
        fetch(`/api/attendance_center.php?${getParams()}`)
            .then(r => r.json())
            .then(d => {
                if (!d || !d.success) return;
                render(d.data);
                if (role === 'student') {
                    const p = d.data.filter(x => x.status === 'present').length;
                    const l = d.data.filter(x => x.status === 'late').length;
                    const a = d.data.filter(x => x.status === 'absent').length;
                    const elP = document.getElementById('studCountPresent');
                    const elL = document.getElementById('studCountLate');
                    const elA = document.getElementById('studCountAbsent');
                    if (elP) elP.textContent = p;
                    if (elL) elL.textContent = l;
                    if (elA) elA.textContent = a;
                }
                if (d.count < limit) {
                    loadMoreBtn.classList.add('hidden');
                } else {
                    loadMoreBtn.classList.remove('hidden');
                }
            });
    }

    function markStatus(id, status) {
        fetch('/api/attendance_center.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'mark', id, status })
        }).then(r => r.json()).then(d => {
            if (d && d.success) {
                toast('Updated record');
                loadData();
            } else {
                toast('Update failed', 'error');
            }
        });
    }

    document.getElementById('att-filter').addEventListener('click', () => { page = 1; loadData(); });
    document.getElementById('att-q').addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => { page = 1; loadData(); }, 300);
    });
    document.getElementById('presetToday').addEventListener('click', () => {
        const today = new Date().toISOString().slice(0,10);
        document.getElementById('att-start').value = today;
        document.getElementById('att-end').value = today;
        page = 1; loadData();
    });
    document.getElementById('presetWeek').addEventListener('click', () => {
        const end = new Date(); const start = new Date(); start.setDate(end.getDate()-7);
        document.getElementById('att-start').value = start.toISOString().slice(0,10);
        document.getElementById('att-end').value = end.toISOString().slice(0,10);
        page = 1; loadData();
    });
    loadMoreBtn.addEventListener('click', () => { page += 1; loadData(true); });
    document.getElementById('exportCsvBtn').addEventListener('click', () => {
        window.location.href = `/api/attendance_center.php?${getParams()}&format=csv`;
    });
    document.getElementById('printBtn').addEventListener('click', () => window.print());

    document.querySelectorAll('.bulk-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (selected.size === 0) return;
            bulkBtns.forEach(b => b.disabled = true);
            fetch('/api/attendance_center.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'bulk_update', ids: Array.from(selected), status: btn.getAttribute('data-status') })
            }).then(r => r.json()).then(d => {
                if (d && d.success) {
                    selected.clear();
                    selectedCount.textContent = '0 selected';
                    loadData();
                    toast('Bulk update successful');
                } else {
                    toast('Bulk update failed', 'error');
                }
            }).catch(() => {
                toast('Bulk update failed', 'error');
            }).finally(() => {
                bulkBtns.forEach(b => b.disabled = false);
                updateBulkButtons();
            });
        });
    });

    // default range = last 7 days
    const endDefault = new Date(); const startDefault = new Date(); startDefault.setDate(endDefault.getDate()-7);
    document.getElementById('att-start').value = startDefault.toISOString().slice(0,10);
    document.getElementById('att-end').value = endDefault.toISOString().slice(0,10);
    loadData();
    setInterval(() => { loadData(); }, 15000);
})();
</script>
<?php endif; ?>
