<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - CLMAS' : 'CLMAS'; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="../assets/vendor/tailwindcss.js"></script>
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/dashboard.css">
    
    <!-- Chart.js for Analytics -->
    <script src="../assets/vendor/chart.js"></script>
    
    <!-- QRCode.js -->
    <script src="../assets/vendor/qrcode.min.js"></script>

    <!-- Monitoring Client -->
    <script>
        const CURRENT_USER_ID = "<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>";
    </script>
    <script src="../js/monitoring_client.js" defer></script>
</head>
<body class="bg-gray-50 text-slate-900 dark:bg-darker dark:text-slate-100 transition-colors duration-300 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
