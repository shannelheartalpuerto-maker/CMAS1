<?php
// Reserve this spot for future server-side logic (e.g., variable processing, database queries, form submissions)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLMAS Kiosk Scanner</title>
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
    <script src="assets/vendor/html5-qrcode.min.js" type="text/javascript"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 dark:bg-darker h-screen flex flex-col items-center justify-center text-gray-900 dark:text-white transition-colors duration-300 relative">

    <!-- Theme Toggle -->
    <button id="theme-toggle" class="absolute top-4 right-4 p-2 rounded-full bg-white dark:bg-surface shadow-md text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-all">
        <i class="fas fa-moon" id="theme-toggle-dark-icon"></i>
        <i class="fas fa-sun hidden" id="theme-toggle-light-icon"></i>
    </button>

    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-primary/10 text-primary mb-4">
            <i class="fas fa-qrcode text-3xl"></i>
        </div>
        <h1 class="text-4xl font-bold tracking-tight">LLCC CLMAS Kiosk</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-lg">Scan your QR Code to Time In / Time Out</p>
    </div>

    <div class="bg-white dark:bg-surface p-6 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 transition-colors duration-300">
        <div id="reader" style="width: 500px;" class="overflow-hidden rounded-xl"></div>
    </div>

    <div id="result-message" class="mt-8 text-xl font-semibold hidden p-4 rounded-xl shadow-lg transition-all transform duration-300 scale-95 opacity-0">
        Success!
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
        const resultMessage = document.getElementById('result-message');
        let isScanning = true;

        function onScanSuccess(decodedText, decodedResult) {
            if (!isScanning) return;
            
            // Prevent multiple scans
            isScanning = false;
            
            // Send to Backend
            fetch('api/attendance.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ user_id: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                showMessage(data.message, data.status === 'success' ? 'green' : 'red');
                setTimeout(() => { isScanning = true; }, 3000); // Resume scanning after 3s
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Network Error', 'red');
                setTimeout(() => { isScanning = true; }, 3000);
            });
        }

        function onScanFailure(error) {
            // handle scan failure, usually better to ignore and keep scanning.
            // console.warn(`Code scan error = ${error}`);
        }

        function showMessage(msg, color) {
            resultMessage.textContent = msg;
            resultMessage.className = `mt-8 text-xl font-semibold p-4 rounded-xl shadow-lg text-white transition-all transform duration-300 scale-100 opacity-100 ${color === 'green' ? 'bg-green-600' : 'bg-red-600'}`;
            resultMessage.classList.remove('hidden');
            
            setTimeout(() => {
                resultMessage.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    resultMessage.classList.add('hidden');
                }, 300);
            }, 3000);
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
</body>
</html>
