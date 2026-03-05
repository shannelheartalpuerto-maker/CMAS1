<?php
// Reserve this spot for future server-side logic (e.g., variable processing, database queries, form submissions)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LLCC CLMAS - Reset Password</title>
    <script src="assets/vendor/tailwindcss.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#4F46E5',
                        secondary: '#10B981',
                        dark: '#0F172A', // Slate 900
                        darker: '#020617', // Slate 950
                        surface: '#1E293B', // Slate 800
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script>
        // Check local storage for dark mode preference
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 dark:bg-darker h-screen flex items-center justify-center transition-colors duration-300 relative">

    <!-- Theme Toggle -->
    <button id="theme-toggle" class="absolute top-4 right-4 p-2 rounded-full bg-white dark:bg-surface shadow-md text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-all">
        <i class="fas fa-moon" id="theme-toggle-dark-icon"></i>
        <i class="fas fa-sun hidden" id="theme-toggle-light-icon"></i>
    </button>

    <div class="bg-white dark:bg-surface p-8 rounded-xl shadow-2xl w-full max-w-md border border-gray-100 dark:border-gray-700 transition-colors duration-300">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-primary/10 text-primary mb-4">
                <i class="fas fa-lock text-xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reset Password</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm">Enter your new password</p>
        </div>

        <div id="alert-box" class="hidden mb-4 p-3 rounded-lg text-sm font-medium"></div>

        <form id="reset-password-form" class="space-y-6">
            <input type="hidden" id="token" name="token">
            
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                <input type="password" id="password" name="password" required 
                    class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                    placeholder="••••••••">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Must be at least 8 characters</p>
            </div>

            <div>
                <label for="confirmPassword" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required 
                    class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                    placeholder="••••••••">
            </div>

            <div class="pt-2">
                <button type="submit" id="submit-btn"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 transform hover:translate-y-px">
                    Reset Password
                </button>
            </div>
        </form>
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <a href="index.php" class="font-medium text-primary hover:text-indigo-500 transition-colors">Back to Login</a>
            </p>
        </div>
    </div>

    <script>
        // Theme Toggle Logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        function updateThemeUI() {
            if (document.documentElement.classList.contains('dark')) {
                darkIcon.classList.add('hidden');
                lightIcon.classList.remove('hidden');
            } else {
                lightIcon.classList.add('hidden');
                darkIcon.classList.remove('hidden');
            }
        }

        updateThemeUI();

        themeToggleBtn.addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
            updateThemeUI();
        });
    </script>
    
    <script>
        const form = document.getElementById('reset-password-form');
        const alertBox = document.getElementById('alert-box');
        const submitBtn = document.getElementById('submit-btn');

        // Get token from URL
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token');
        if (token) {
            document.getElementById('token').value = token;
        } else {
            showAlert('Invalid or missing reset token.', 'error');
            submitBtn.disabled = true;
        }

        // Fetch CSRF Token
        let csrfToken = '';
        fetch('api/csrf.php')
            .then(res => res.json())
            .then(data => {
                csrfToken = data.csrf_token;
            });

        function showAlert(message, type = 'error') {
            alertBox.textContent = message;
            alertBox.className = `mb-4 p-3 rounded text-sm ${type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'}`;
            alertBox.classList.remove('hidden');
        }

        function validatePassword(password) {
            const re = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
            return re.test(password);
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            alertBox.classList.add('hidden');
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const token = document.getElementById('token').value;

            if (password !== confirmPassword) {
                showAlert('Passwords do not match.');
                return;
            }

            if (!validatePassword(password)) {
                showAlert('Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number.');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Resetting...';

            try {
                const response = await fetch('api/reset_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': csrfToken
                    },
                    body: JSON.stringify({ token, password })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert('Password reset successful! Redirecting to login...', 'success');
                    form.reset();
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Reset failed');
                }

            } catch (error) {
                console.error('Error:', error);
                showAlert(error.message || 'An error occurred.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Reset Password';
            }
        });
    </script>
</body>
</html>
