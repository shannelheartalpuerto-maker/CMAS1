<?php
// Reserve this spot for future server-side logic (e.g., variable processing, database queries, form submissions)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LLCC CLMAS - Create Account</title>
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
<body class="bg-gray-100 dark:bg-darker min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 transition-colors duration-300 relative">

    <!-- Theme Toggle -->
    <button id="theme-toggle" class="absolute top-4 right-4 p-2 rounded-full bg-white dark:bg-surface shadow-md text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-all">
        <i class="fas fa-moon" id="theme-toggle-dark-icon"></i>
        <i class="fas fa-sun hidden" id="theme-toggle-light-icon"></i>
    </button>

    <div class="w-full max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <div class="relative rounded-2xl p-8 overflow-hidden shadow-2xl bg-gradient-to-br from-violet-600 to-indigo-700 dark:from-violet-900 dark:to-indigo-900">
                <div class="relative z-10 h-full flex flex-col">
                    <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/20 text-white border border-white/30 backdrop-blur-sm w-fit">
                        <i class="fas fa-network-wired"></i>
                        <span class="font-semibold">CLMAS</span>
                    </div>
                    <div class="mt-8">
                        <h2 class="text-4xl md:text-5xl font-extrabold leading-tight text-white">Your Lab.<br>Your Sessions.<br>Your Security.</h2>
                        <p class="mt-4 text-indigo-100 max-w-md">Modern, secure registration to access the Computer Lab Monitoring System.</p>
                    </div>
                    <div class="mt-auto"></div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="absolute -top-10 -left-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute bottom-6 right-6 h-32 w-32 rounded-full bg-indigo-500/20 blur-2xl"></div>
            </div>

            <div class="bg-white/95 dark:bg-surface/95 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 backdrop-blur-sm">
                <div class="p-8">
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Sign Up An Account</h1>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Enter personal data to create your account</p>
                    </div>

                    

                    

                    <div id="alert-box" class="hidden mb-4 p-3 rounded-lg text-sm font-medium"></div>

                    <form id="signup-form" class="space-y-6">
                        <div class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200">
                            <i class="fas fa-graduation-cap text-primary"></i>
                            <span>Academic Details</span>
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">I am a</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-user-graduate"></i>
                                </span>
                                <select id="role" name="role" class="block w-full pl-9 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border dark:bg-slate-700 dark:text-white transition-colors">
                                    <option value="student">Student</option>
                                    <option value="faculty">Faculty Member</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 pt-2">
                            <i class="fas fa-id-badge text-primary"></i>
                            <span>Personal Details</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="section" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Section</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-layer-group"></i>
                                    </span>
                                    <select id="section" name="section" 
                                        class="block w-full pl-9 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border dark:bg-slate-700 dark:text-white transition-colors">
                                        <option value="" disabled selected hidden></option>
                                        <option value="BSIT-1A">BSIT-1A</option>
                                        <option value="BSIT-1B">BSIT-1B</option>
                                        <option value="BSIT-1C">BSIT-1C</option>
                                        <option value="BSIT-1D">BSIT-1D</option>
                                        <option value="BSIT-2A">BSIT-2A</option>
                                        <option value="BSIT-2B">BSIT-2B</option>
                                        <option value="BSIT-2C">BSIT-2C</option>
                                        <option value="BSIT-2D">BSIT-2D</option>
                                        <option value="BSIT-3A">BSIT-3A</option>
                                        <option value="BSIT-3B">BSIT-3B</option>
                                        <option value="BSIT-3C">BSIT-3C</option>
                                        <option value="BSIT-3D">BSIT-3D</option>
                                        <option value="BSIT-4A">BSIT-4A</option>
                                        <option value="BSIT-4B">BSIT-4B</option>
                                        <option value="BSIT-4C">BSIT-4C</option>
                                        <option value="BSIT-4D">BSIT-4D</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="major_course" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Major Course</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-microchip"></i>
                                    </span>
                                    <select id="major_course" name="major_course" 
                                        class="block w-full pl-9 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border dark:bg-slate-700 dark:text-white transition-colors">
                                        <option value="" disabled selected hidden></option>
                                        <option value="Industrial Technology">Industrial Technology</option>
                                        <option value="Electronics">Electronics</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">First Name</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-id-badge"></i>
                                    </span>
                                    <input type="text" id="first_name" name="first_name" required aria-invalid="false" aria-describedby="first_name_error"
                                        class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                                        placeholder="John">
                                    <p id="first_name_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                                </div>
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Last Name</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-signature"></i>
                                    </span>
                                    <input type="text" id="last_name" name="last_name" required aria-invalid="false" aria-describedby="last_name_error"
                                        class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                                        placeholder="Doe">
                                    <p id="last_name_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" required aria-invalid="false" aria-describedby="email_error"
                                    class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                                    placeholder="you@example.com">
                                <p id="email_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                            </div>
                        </div>

                        <div>
                            <label for="user_id" id="user_id_label" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Student ID (YYYY-XXXXX)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <input type="text" id="user_id" name="user_id" required aria-invalid="false" aria-describedby="user_id_error"
                                    class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm"
                                    placeholder="2023-12345">
                            </div>
                            <p class="mt-1 text-xs text-gray-500" id="id_hint">Format: YYYY-XXXXX</p>
                            <p id="user_id_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" id="password" name="password" required aria-invalid="false" aria-describedby="password_error"
                                    class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm pr-10"
                                    placeholder="••••••••">
                                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 focus:outline-none mt-1">
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="eyeSlashIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-2 space-y-1 text-xs text-gray-500 dark:text-gray-400">
                                <label class="flex items-center gap-2">
                                    <input id="password_symbol_req" type="checkbox" class="rounded border-gray-300 dark:border-gray-600" disabled>
                                    <span>Optional: add a symbol (like @#$%^)</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input id="password_len_req" type="checkbox" class="rounded border-gray-300 dark:border-gray-600" disabled>
                                    <span>At least 6 characters</span>
                                </label>
                            </div>
                            <p id="password_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                        </div>

                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" id="confirm_password" name="confirm_password" required aria-invalid="false" aria-describedby="confirm_error"
                                    class="block w-full pl-9 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm pr-10"
                                    placeholder="••••••••">
                                <button type="button" id="toggleConfirmPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 focus:outline-none mt-1">
                                    <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="eyeSlashIconConfirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <p id="confirm_error" class="mt-1 text-xs text-red-500 hidden" aria-live="polite"></p>
                        </div>

                        <div>
                            <button type="submit" id="submit-btn"
                                class="w-full flex items-center justify-center gap-2 py-3 px-4 border border-transparent rounded-lg shadow-lg text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 transform hover:translate-y-px">
                                <span>Sign Up</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Already have an account?
                            <a href="index.php" class="font-medium text-primary hover:text-indigo-600 transition-colors">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/signup.js"></script>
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
</body>
</html>
