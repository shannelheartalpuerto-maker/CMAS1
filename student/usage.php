<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('student');
$pageTitle = 'My Usage';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0">
  <div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">My Usage</h1>
    <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300 dashboard-card h-full flex flex-col mb-6">
      <div class="flex items-center justify-between mb-2">
        <div class="flex items-center gap-2">
          <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
            <i class="fas fa-chart-bar"></i>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">My Usage This Week</h3>
        </div>
        <span id="usageRange" class="text-xs text-gray-500 dark:text-gray-400"></span>
      </div>
      <div id="usageLoading" class="flex-1 flex items-center justify-center py-10">
        <i class="fas fa-circle-notch fa-spin text-2xl text-indigo-500"></i>
      </div>
      <div id="usageError" class="hidden flex-1 flex-col items-center justify-center text-gray-500 dark:text-gray-400 py-10">
        <div class="mb-2">Unable to load usage</div>
        <button id="usageRetry" class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">Retry</button>
      </div>
      <div class="relative h-80">
        <canvas id="usageChart"></canvas>
      </div>
      <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">Minutes per day. Updates live.</div>
    </div>

    <div class="bg-white dark:bg-surface rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition-all duration-300">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
          <div class="p-2 bg-rose-50 dark:bg-rose-900/30 rounded-lg text-rose-600 dark:text-rose-400">
            <i class="fas fa-tools"></i>
          </div>
          <h3 class="text-lg font-bold text-gray-800 dark:text-white">Report a Computer Issue</h3>
        </div>
      </div>
      <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Notify the admin if a lab computer needs fixing. Include the PC label (e.g., PC-12) and a short description.</p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Computer Name</label>
          <input id="ri-computer" type="text" placeholder="e.g., PC-12" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-rose-500 focus:border-rose-500 p-3">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lab (optional)</label>
          <input id="ri-lab" type="text" placeholder="e.g., IT Room" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-rose-500 focus:border-rose-500 p-3">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Issue Type</label>
          <select id="ri-type" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-rose-500 focus:border-rose-500 p-3">
            <option value="hardware">Hardware</option>
            <option value="software">Software</option>
            <option value="network">Network</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>
      <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
        <textarea id="ri-desc" rows="3" placeholder="Describe the problem..." class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-rose-500 focus:border-rose-500 p-3"></textarea>
      </div>
      <div class="mt-4 flex items-center gap-3">
        <button id="ri-submit" class="inline-flex items-center px-4 py-2 rounded-xl text-white bg-rose-600 hover:bg-rose-700 focus:outline-none">
          <i class="fas fa-paper-plane mr-2"></i> Send Report to Admin
        </button>
        <span id="ri-status" class="text-sm text-gray-600 dark:text-gray-400"></span>
      </div>
    </div>
  </div>
</main>
<script>
  let usageChart = null;
  async function loadUsage() {
      const elLoading = document.getElementById('usageLoading');
      const elError = document.getElementById('usageError');
      const elRetry = document.getElementById('usageRetry');
      if (elLoading) elLoading.classList.remove('hidden');
      if (elError) elError.classList.add('hidden');
      try {
          const r = await fetch('../api/usage_week.php');
          const d = await r.json();
          if (!d || !d.success) throw new Error('Failed');
          const rangeEl = document.getElementById('usageRange');
          if (rangeEl) rangeEl.textContent = d.range[0] + ' – ' + d.range[1];
          renderUsage(d.labels, d.minutes);
      } catch (e) {
          if (elError) elError.classList.remove('hidden');
      } finally {
          if (elLoading) elLoading.classList.add('hidden');
          if (elRetry) elRetry.onclick = loadUsage;
      }
  }
  function renderUsage(labels, minutes) {
      const ctx = document.getElementById('usageChart').getContext('2d');
      const dark = document.documentElement.classList.contains('dark');
      const gridC = dark ? 'rgba(148,163,184,0.2)' : 'rgba(0,0,0,0.05)';
      const textC = dark ? '#cbd5e1' : '#334155';
      const bg = 'rgba(79,70,229,0.25)';
      const bd = '#4F46E5';
      if (usageChart) usageChart.destroy();
      usageChart = new Chart(ctx, {
          type: 'bar',
          data: {
              labels: labels,
              datasets: [{
                  label: 'Minutes',
                  data: minutes,
                  backgroundColor: bg,
                  borderColor: bd,
                  borderWidth: 2,
                  borderRadius: 12,
                  hoverBackgroundColor: 'rgba(79,70,229,0.4)'
              }]
          },
          options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                  legend: { display: false },
                  tooltip: {
                      callbacks: {
                          label: (c) => `${c.parsed.y} min`
                      }
                  }
              },
              scales: {
                  x: { grid: { display: false }, ticks: { color: textC } },
                  y: { beginAtZero: true, grid: { color: gridC }, ticks: { color: textC } }
              }
          }
      });
  }
  document.addEventListener('DOMContentLoaded', () => {
      loadUsage();
      setInterval(loadUsage, 15000);

      const btn = document.getElementById('ri-submit');
      const statusEl = document.getElementById('ri-status');
      if (btn) {
        btn.addEventListener('click', async () => {
          const computer = document.getElementById('ri-computer').value.trim();
          const lab = document.getElementById('ri-lab').value.trim();
          const type = document.getElementById('ri-type').value;
          const desc = document.getElementById('ri-desc').value.trim();
          if (!computer || !desc) {
            statusEl.textContent = 'Computer name and description are required.';
            statusEl.className = 'text-sm text-rose-600';
            return;
          }
          btn.disabled = true;
          statusEl.textContent = 'Sending...';
          statusEl.className = 'text-sm text-gray-600 dark:text-gray-400';
          try {
            const res = await fetch('../api/computer_management.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                computer_name: computer,
                lab_name: lab || null,
                issue_type: type,
                description: desc
              })
            });
            const data = await res.json();
            if (data && data.success) {
              statusEl.textContent = 'Reported. Admin has been notified.';
              statusEl.className = 'text-sm text-emerald-600';
              document.getElementById('ri-desc').value = '';
            } else {
              statusEl.textContent = 'Failed: ' + (data.message || 'Unknown error');
              statusEl.className = 'text-sm text-rose-600';
            }
          } catch (e) {
            statusEl.textContent = 'Network error. Try again.';
            statusEl.className = 'text-sm text-rose-600';
          } finally {
            btn.disabled = false;
          }
        });
      }
  });
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
