    </div> <!-- End of flex wrapper -->

    <!-- Mobile Header (Visible only on mobile) -->
    <div class="fixed top-0 left-0 right-0 h-16 bg-white dark:bg-surface border-b border-gray-200 dark:border-gray-700 flex items-center justify-between px-4 md:hidden z-30 transition-colors duration-300">
        <button id="open-sidebar" class="text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary transition-colors">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <span class="text-lg font-bold text-primary dark:text-white">CLMAS</span>
        <div class="w-8"></div> <!-- Spacer for centering -->
    </div>

    <script>
        // Sidebar Toggle for Mobile
        const openSidebarBtn = document.getElementById('open-sidebar');
        const closeSidebarBtn = document.getElementById('close-sidebar');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function toggleSidebar(show) {
            if (show) {
                mobileSidebar.classList.remove('-translate-x-full');
                if(sidebarOverlay) {
                    sidebarOverlay.classList.remove('hidden', 'opacity-0');
                }
            } else {
                mobileSidebar.classList.add('-translate-x-full');
                if(sidebarOverlay) {
                    sidebarOverlay.classList.add('opacity-0');
                    setTimeout(() => sidebarOverlay.classList.add('hidden'), 300);
                }
            }
        }

        if (openSidebarBtn) openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
        if (sidebarOverlay) sidebarOverlay.addEventListener('click', () => toggleSidebar(false));

        // Badge Update Logic
        function updateNavBadges() {
            fetch('api/faculty_stats.php') // Removed leading slash for relative path
                .then(res => {
                    if(!res.ok) throw new Error('Failed to fetch stats');
                    return res.json();
                })
                .then(result => {
                    if (result.status !== 'success') return;
                    const data = result.data;

                    // Helper to update badges by target
                    const updateBadge = (target, count) => {
                        const badges = document.querySelectorAll(`.nav-badge[data-target="${target}"]`);
                        badges.forEach(badge => {
                            if (count > 0) {
                                badge.textContent = count;
                                badge.classList.remove('opacity-0');
                                badge.parentElement.classList.add('justify-between'); // Ensure proper spacing
                            } else {
                                badge.classList.add('opacity-0');
                            }
                        });
                    };

                    if (data.total_classes !== undefined) updateBadge('courses', data.total_classes);
                    if (data.schedule) updateBadge('schedule', data.schedule.length);
                    // Add attendance badge logic if data available
                })
                .catch(err => console.log('Badge update skipped:', err));
        }

        // Run badge update if we are on a page that might have the sidebar
        if (document.querySelector('.nav-badge')) {
            updateNavBadges();
        }

        // Dark Mode Toggle Logic (can be triggered by a button if added)
        // Check local storage
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        function logout() {
            localStorage.removeItem('jwt');
            localStorage.removeItem('user');
            window.location.href = 'api/logout.php'; // Removed leading slash

        }
    </script>
</body>
</html>
