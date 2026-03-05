<?php
// Reserve this spot for future server-side logic (e.g., variable processing, database queries, form submissions)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LLCC CLMAS - Forgot Password</title>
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
                <i class="fas fa-key text-xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Forgot Password</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm">Enter your email to receive a reset link</p>
        </div>

        <div id="alert-box" class="hidden mb-4 p-3 rounded-lg text-sm font-medium"></div>

        <form id="forgot-password-form" class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                <input type="email" id="email" name="email" required 
                    class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                    placeholder="you@example.com">
                <p id="email-help" class="mt-2 text-xs text-gray-500 dark:text-gray-400">Enter the email associated with your account.</p>
            </div>

            <div class="pt-2">
                <button type="submit" id="submit-btn"
                    class="w-full flex items-center justify-center gap-2 py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 transform hover:translate-y-px disabled:opacity-60 disabled:cursor-not-allowed">
                    <i id="loading-icon" class="fas fa-spinner fa-spin hidden"></i>
                    <span id="submit-text">Send Reset Link</span>
                </button>
            </div>
        </form>

        <div id="success-box" class="hidden mt-4 p-4 rounded-lg bg-green-50 text-green-700 dark:bg-slate-800/40 dark:text-green-300 text-sm"></div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Remember your password? 
                <a href="index.php" class="font-medium text-primary hover:text-indigo-500 transition-colors">Sign in</a>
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
        const form = document.getElementById('forgot-password-form');
        const alertBox = document.getElementById('alert-box');
        const submitBtn = document.getElementById('submit-btn');
        const submitText = document.getElementById('submit-text');
        const loadingIcon = document.getElementById('loading-icon');
        const emailInput = document.getElementById('email');
        const emailHelp = document.getElementById('email-help');
        const successBox = document.getElementById('success-box');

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

        function setLoading(isLoading) {
            if (isLoading) {
                submitBtn.disabled = true;
                loadingIcon.classList.remove('hidden');
                submitText.textContent = 'Sending...';
            } else {
                submitBtn.disabled = false;
                loadingIcon.classList.add('hidden');
                submitText.textContent = 'Send Reset Link';
            }
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function updateEmailState() {
            const email = emailInput.value.trim();
            const valid = validateEmail(email);
            submitBtn.disabled = !valid;
            if (!email) {
                emailInput.classList.remove('border-red-500', 'focus:ring-red-500');
                emailHelp.textContent = 'Enter the email associated with your account.';
                emailHelp.className = 'mt-2 text-xs text-gray-500 dark:text-gray-400';
                return;
            }
            if (valid) {
                emailInput.classList.remove('border-red-500', 'focus:ring-red-500');
                emailHelp.textContent = 'Looks good.';
                emailHelp.className = 'mt-2 text-xs text-green-600 dark:text-green-400';
            } else {
                emailInput.classList.add('border-red-500', 'focus:ring-red-500');
                emailHelp.textContent = 'Please enter a valid email address.';
                emailHelp.className = 'mt-2 text-xs text-red-600';
            }
        }

        updateEmailState();
        emailInput.addEventListener('input', updateEmailState);

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            alertBox.classList.add('hidden');
            successBox.classList.add('hidden');
            
            const email = emailInput.value.trim();

            if (!email) {
                showAlert('Please enter your email.');
                return;
            }

            setLoading(true);

            try {
                const response = await fetch('api/forgot_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': csrfToken
                    },
                    body: JSON.stringify({ email })
                });

                const data = await response.json();

                if (data.success) {
                    const baseMsg = 'If an account exists with that email, we have sent a reset link.';
                    showAlert(baseMsg, 'success');
                    if (data.debug_link) {
                        successBox.innerHTML = `
                            <div class="flex items-start gap-3">
                                <i class="fas fa-link mt-0.5"></i>
                                <div>
                                    <p class="font-medium">Development shortcut</p>
                                    <p class="mt-1">Open the reset page directly:</p>
                                    <p class="mt-2">
                                        <a href="${data.debug_link}" target="_blank" rel="noopener" class="underline font-medium text-primary hover:text-indigo-600">Open Reset Page</a>
                                    </p>
                                </div>
                            </div>`;
                        successBox.classList.remove('hidden');
                    }
                    form.reset();
                    updateEmailState();
                } else {
                    throw new Error(data.message || 'Request failed');
                }

            } catch (error) {
                console.error('Error:', error);
                showAlert(error.message || 'An error occurred.');
            } finally {
                setLoading(false);
            }
        });
    </script>
</body>
</html>
