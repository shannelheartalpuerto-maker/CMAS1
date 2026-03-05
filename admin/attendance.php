<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth(['admin', 'faculty']); // Allow faculty to scan too? Maybe. Let's stick to requirements.
$pageTitle = 'Attendance Scanner';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<script src="../assets/vendor/html5-qrcode.min.js" type="text/javascript"></script>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-purple-600 via-fuchsia-600 to-pink-600 dark:from-purple-900 dark:via-fuchsia-900 dark:to-pink-900 transition-all duration-500">
            <div class="absolute inset-0 bg-grid-white/10 bg-[size:24px_24px] opacity-20 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white tracking-tight">Attendance Scanner</h2>
                    <p class="text-purple-100 text-lg max-w-2xl">Scan QR codes or enter ID manually to track attendance in real time.</p>
                </div>
                <div class="flex flex-col items-start md:items-end gap-2 text-purple-100">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm text-xs font-semibold uppercase tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mr-2"></span>
                        Scanner Ready
                    </div>
                    <div class="text-sm md:text-right">
                        <div id="headerDate" class="font-medium"></div>
                        <div id="headerTime" class="font-mono text-lg"></div>
                    </div>
                </div>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-qrcode text-9xl text-white"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Scanner & Input (2/3 width) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Scanner Card -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-700">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mr-3">
                                <i class="fas fa-qrcode"></i>
                            </span>
                            Scanner Camera
                        </h3>
                        <div class="flex items-center gap-3 md:justify-end">
                            <span id="scanStatus" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-2"></span>
                                Camera Off
                            </span>
                            <button onclick="startScanner()" id="startBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors font-medium shadow-md shadow-indigo-200 dark:shadow-none flex items-center text-sm">
                                <i class="fas fa-camera mr-2"></i> Start
                            </button>
                            <button onclick="stopScanner()" id="stopBtn" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors font-medium shadow-md shadow-red-200 dark:shadow-none flex items-center text-sm hidden">
                                <i class="fas fa-stop mr-2"></i> Stop
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-6 bg-gray-50 dark:bg-gray-900/50">
                        <div class="relative w-full rounded-2xl overflow-hidden shadow-inner border-2 border-dashed border-gray-300 dark:border-gray-600 bg-black group">
                            <div id="reader" class="w-full" style="min-height: 400px;"></div>
                            <!-- Scanner Overlay (CSS) -->
                            <div id="scannerOverlay" class="absolute inset-0 pointer-events-none hidden items-center justify-center">
                                <div class="w-64 h-64 border-2 border-indigo-500/50 rounded-3xl relative">
                                    <div class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-indigo-500 rounded-tl-xl"></div>
                                    <div class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-indigo-500 rounded-tr-xl"></div>
                                    <div class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-indigo-500 rounded-bl-xl"></div>
                                    <div class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-indigo-500 rounded-br-xl"></div>
                                    <div class="absolute top-1/2 left-0 w-full h-0.5 bg-indigo-500/30 animate-scan"></div>
                                </div>
                                <p class="absolute bottom-10 text-white/80 font-medium bg-black/50 px-4 py-1 rounded-full text-sm backdrop-blur-sm">Align QR Code within frame</p>
                            </div>
                            <!-- Placeholder State -->
                            <div id="cameraPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-camera text-6xl mb-4 opacity-50"></i>
                                <p class="text-lg">Camera is currently off</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700">
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1">Manual Entry</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Type a Student/Staff ID and press Enter or use the Submit button.</p>
                        <div class="flex gap-3">
                            <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-keyboard text-gray-400"></i>
                                </div>
                                <input type="text" id="manualInput" class="block w-full pl-10 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700/50 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Enter Student/Staff ID..." autofocus>
                            </div>
                            <button onclick="manualSubmit()" id="manualSubmitBtn" class="bg-gray-900 dark:bg-gray-700 text-white px-8 py-3 rounded-xl hover:bg-gray-800 dark:hover:bg-gray-600 transition-colors font-bold shadow-lg flex items-center disabled:opacity-60 disabled:cursor-not-allowed">
                                Submit <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Status & History (1/3 width) -->
            <div class="space-y-6">
                <!-- Live Status Card -->
                <div id="statusCard" class="hidden transform transition-all duration-500">
                    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-3xl p-6 text-center border border-gray-100 dark:border-gray-700 relative overflow-hidden">
                        <!-- Success/Fail Background Decor -->
                        <div id="statusBg" class="absolute top-0 left-0 w-full h-2 bg-green-500"></div>
                        
                        <div id="statusIcon" class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 text-green-600 mb-4 shadow-sm relative z-10">
                            <i class="fas fa-check text-3xl"></i>
                        </div>
                        
                        <h3 id="statusTitle" class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Welcome!</h3>
                        <p id="statusMessage" class="text-gray-500 dark:text-gray-400 mb-6 font-medium">User Name</p>
                        
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-4">
                            <span class="text-xs uppercase tracking-wider text-gray-400 font-bold">Recorded At</span>
                            <div class="text-3xl font-mono text-indigo-600 dark:text-indigo-400 font-bold mt-1" id="statusTime">00:00</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Feed -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col h-[600px]">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gray-50/50 dark:bg-gray-800/50">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center">
                            <i class="fas fa-history text-indigo-500 mr-2"></i> Recent Activity
                        </h3>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 px-2 py-1 rounded-full">Live</span>
                            <span id="scanCountBadge" class="text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300 px-2 py-1 rounded-full">0 scans</span>
                        </div>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto p-0" id="recentScansContainer">
                        <ul id="recentScans" class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            <!-- Empty State -->
                            <li id="emptyState" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-clipboard-list text-4xl mb-3 opacity-30"></i>
                                <p class="text-sm">No scans yet today.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Greeting Modal -->
        <div id="greetingModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
            <div id="greetingModalContent" class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 max-w-lg w-full transform transition-all duration-300 scale-95 opacity-0" style="animation: slideIn 0.4s ease-out forwards;">
                <div class="text-center">
                    <div id="greetingIcon" class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 mb-6 animate-bounce">
                        <i class="fas fa-check text-5xl"></i>
                    </div>
                    
                    <h2 id="greetingTitle" class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Welcome!</h2>
                    <p id="greetingName" class="text-xl font-semibold text-indigo-600 dark:text-indigo-400 mb-3"></p>
                    <p id="greetingMessage" class="text-gray-600 dark:text-gray-300 text-lg mb-6"></p>
                    
                    <div id="durationContainer" class="hidden bg-gray-100 dark:bg-gray-700 rounded-2xl p-4 mb-6">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Session Duration</p>
                        <p id="durationText" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400"></p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-2xl p-4">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold mb-1">Recorded at</p>
                        <p id="greetingTime" class="text-2xl font-mono font-bold text-gray-900 dark:text-white"></p>
                    </div>
                </div>
                
                <button onclick="closeGreetingModal()" class="mt-6 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition-colors duration-200">
                    Ok, Got it! <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>

        <style>
            @keyframes slideIn {
                0% {
                    opacity: 0;
                    transform: scale(0.95) translateY(-20px);
                }
                100% {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }
            @keyframes scan {
                0%, 100% { top: 0%; opacity: 0; }
                10% { opacity: 1; }
                90% { opacity: 1; }
                50% { top: 100%; }
            }
            .animate-scan {
                animation: scan 3s linear infinite;
            }
            @keyframes fadeInDown {
                0% { opacity: 0; transform: translateY(-10px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in-down {
                animation: fadeInDown 0.3s ease-out forwards;
            }
        </style>
    </div>
</main>

<script>
    let html5QrcodeScanner = null;
    let scanCount = 0;
    let lastScanTime = 0;
    let isProcessing = false;

    // Greeting Modal Functions
    function showGreetingModal(data) {
        const modal = document.getElementById('greetingModal');
        const icon = document.getElementById('greetingIcon');
        const title = document.getElementById('greetingTitle');
        const name = document.getElementById('greetingName');
        const message = document.getElementById('greetingMessage');
        const time = document.getElementById('greetingTime');
        const durationContainer = document.getElementById('durationContainer');
        const durationText = document.getElementById('durationText');

        // Set content based on type
        if (data.type === 'in') {
            icon.className = 'mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 mb-6 animate-bounce';
            icon.innerHTML = '<i class="fas fa-sign-in-alt text-5xl"></i>';
            title.textContent = 'Check-In Successful!';
            durationContainer.classList.add('hidden');
        } else {
            icon.className = 'mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 mb-6 animate-bounce';
            icon.innerHTML = '<i class="fas fa-sign-out-alt text-5xl"></i>';
            title.textContent = 'Check-Out Successful!';
            
            if (data.duration) {
                durationContainer.classList.remove('hidden');
                durationText.textContent = data.duration;
            } else {
                durationContainer.classList.add('hidden');
            }
        }

        name.textContent = data.user.name;
        message.textContent = data.message;
        time.textContent = data.time;

        modal.classList.remove('hidden');
        
        // Auto close after 5 seconds
        setTimeout(() => {
            closeGreetingModal();
        }, 5000);
    }

    function closeGreetingModal() {
        const modal = document.getElementById('greetingModal');
        modal.classList.add('hidden');
        isProcessing = false;
    }

    // Handle Manual Input (Enter key)
    document.getElementById('manualInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            manualSubmit();
        }
    });

    function manualSubmit() {
        const input = document.getElementById('manualInput');
        const submitBtn = document.getElementById('manualSubmitBtn');
        const id = input.value.trim();
        if (id) {
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            processAttendance(id);
            input.value = '';
            input.focus();
            if (submitBtn) {
                setTimeout(() => {
                    submitBtn.disabled = false;
                }, 800);
            }
        }
    }

    function startScanner() {
        if (typeof Html5Qrcode === 'undefined') {
            console.error('Html5Qrcode library is not available');
            alert('Scanner library failed to load. Please refresh the page or contact the administrator.');
            return;
        }
        if (!html5QrcodeScanner) {
            html5QrcodeScanner = new Html5Qrcode("reader");
        }
        
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        Html5Qrcode.getCameras().then(devices => {
            const cam = devices && devices.length ? (devices.find(d => /back|rear|environment/i.test(d.label)) || devices[0]) : null;
            const constraints = cam ? { deviceId: { exact: cam.id } } : { facingMode: "environment" };
            return html5QrcodeScanner.start(constraints, config, onScanSuccess);
        }).then(() => {
            document.getElementById('startBtn').classList.add('hidden');
            document.getElementById('stopBtn').classList.remove('hidden');
            document.getElementById('scannerOverlay').classList.remove('hidden');
            document.getElementById('scannerOverlay').classList.add('flex');
            document.getElementById('cameraPlaceholder').classList.add('hidden');
            const status = document.getElementById('scanStatus');
            if (status) {
                status.textContent = 'Camera Live';
                status.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300';
                const dot = document.createElement('span');
                dot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse';
                status.prepend(dot);
            }
        }).catch(err => {
            html5QrcodeScanner.start({ facingMode: "user" }, config, onScanSuccess)
            .then(() => {
                document.getElementById('startBtn').classList.add('hidden');
                document.getElementById('stopBtn').classList.remove('hidden');
                document.getElementById('scannerOverlay').classList.remove('hidden');
                document.getElementById('scannerOverlay').classList.add('flex');
                document.getElementById('cameraPlaceholder').classList.add('hidden');
                const status = document.getElementById('scanStatus');
                if (status) {
                    status.textContent = 'Camera Live';
                    status.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300';
                    const dot = document.createElement('span');
                    dot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse';
                    status.prepend(dot);
                }
            })
            .catch(e => {
                console.error("Error starting scanner", e);
                alert("Could not start camera. Please ensure you have given permission.");
            });
        });
    }

    function stopScanner() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(() => {
                document.getElementById('startBtn').classList.remove('hidden');
                document.getElementById('stopBtn').classList.add('hidden');
                document.getElementById('scannerOverlay').classList.add('hidden');
                document.getElementById('scannerOverlay').classList.remove('flex');
                document.getElementById('cameraPlaceholder').classList.remove('hidden');
                const status = document.getElementById('scanStatus');
                if (status) {
                    status.textContent = 'Camera Off';
                    status.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300';
                    const dot = document.createElement('span');
                    dot.className = 'w-1.5 h-1.5 rounded-full bg-gray-400 mr-2';
                    status.prepend(dot);
                }
            }).catch(err => console.error("Failed to stop scanner", err));
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        // Play beep sound (optional)
        // const audio = new Audio('/assets/beep.mp3'); audio.play();
        processAttendance(decodedText);
        
        // Pause briefly to avoid double scans? 
        // Logic handled in backend but UI feedback helps.
    }

    function processAttendance(userId) {
        // Prevent rapid consecutive scans (debounce)
        const currentTime = Date.now();
        if (isProcessing) {
            showStatus({ success: false, message: 'Processing... Please wait.' });
            return;
        }
        
        if (currentTime - lastScanTime < 10000) { // 10 second cooldown
            const waitTime = Math.ceil((10000 - (currentTime - lastScanTime)) / 1000);
            showStatus({ success: false, message: 'Please wait ' + waitTime + ' seconds before scanning again.' });
            return;
        }

        isProcessing = true;
        lastScanTime = currentTime;
        
        fetch('../api/attendance_scan.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ user_id: userId })
        })
        .then(response => response.json())
        .then(data => {
            showStatus(data);
            if (data.success && data.greeting) {
                // Show greeting modal for successful scans
                showGreetingModal(data);
            } else {
                isProcessing = false;
            }
            if (data.success) {
                addRecentScan(data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showStatus({ success: false, message: 'Network Error' });
            isProcessing = false;
        });
    }

    function showStatus(data) {
        const card = document.getElementById('statusCard');
        const icon = document.getElementById('statusIcon');
        const title = document.getElementById('statusTitle');
        const message = document.getElementById('statusMessage');
        const time = document.getElementById('statusTime');
        const bg = document.getElementById('statusBg');

        card.classList.remove('hidden');
        
        if (data.success) {
            title.textContent = data.type === 'in' ? 'Welcome!' : 'Goodbye!';
            message.textContent = data.message; // "Welcome, Name!"
            time.textContent = data.time;
            
            if (data.type === 'in') {
                icon.className = 'mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 mb-4 shadow-sm relative z-10 animate-bounce';
                icon.innerHTML = '<i class="fas fa-sign-in-alt text-3xl"></i>';
                bg.className = 'absolute top-0 left-0 w-full h-2 bg-green-500';
            } else {
                icon.className = 'mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 mb-4 shadow-sm relative z-10 animate-bounce';
                icon.innerHTML = '<i class="fas fa-sign-out-alt text-3xl"></i>';
                bg.className = 'absolute top-0 left-0 w-full h-2 bg-blue-500';
            }
        } else {
            title.textContent = 'Error';
            message.textContent = data.message;
            time.textContent = '--:--';
            icon.className = 'mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 mb-4 shadow-sm relative z-10 animate-pulse';
            icon.innerHTML = '<i class="fas fa-times text-3xl"></i>';
            bg.className = 'absolute top-0 left-0 w-full h-2 bg-red-500';
        }

        // Auto hide after 5 seconds if success
        // if (data.success) setTimeout(() => card.classList.add('hidden'), 5000);
    }

    function addRecentScan(data) {
        const list = document.getElementById('recentScans');
        const emptyState = document.getElementById('emptyState');
        if (emptyState) emptyState.remove();

        const li = document.createElement('li');
        li.className = 'px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors border-b border-gray-100 dark:border-gray-700/50 last:border-0 animate-fade-in-down';
        
        const typeColor = data.type === 'in' ? 'text-green-600 bg-green-100 dark:bg-green-900/30 dark:text-green-400' : 'text-blue-600 bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400';
        const typeIcon = data.type === 'in' ? 'fa-sign-in-alt' : 'fa-sign-out-alt';
        const typeLabel = data.type === 'in' ? 'Time In' : 'Time Out';
        
        // Initials
        const initials = data.user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

        li.innerHTML = `
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center text-white font-bold shadow-md">
                    ${initials}
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900 dark:text-white leading-none mb-1">${data.user.name}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium capitalize">${data.user.role}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${typeColor} mb-1">
                    <i class="fas ${typeIcon} mr-1.5"></i> ${typeLabel}
                </span>
                <p class="text-xs text-gray-400 font-mono">${data.time}</p>
            </div>
        `;
        
        list.prepend(li);
        const container = document.getElementById('recentScansContainer');
        if (container) {
            container.scrollTop = 0;
        }
        scanCount += 1;
        const scanCountBadge = document.getElementById('scanCountBadge');
        if (scanCountBadge) {
            scanCountBadge.textContent = scanCount === 1 ? '1 scan' : scanCount + ' scans';
        }
        
        // Remove last if too many
        if (list.children.length > 10) {
            list.lastElementChild.remove();
        }
    }

    function updateHeaderClock() {
        const dateEl = document.getElementById('headerDate');
        const timeEl = document.getElementById('headerTime');
        if (!dateEl || !timeEl) return;
        const now = new Date();
        let phNow = now;
        try {
            phNow = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
        } catch (e) {
            phNow = now;
        }
        const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
        dateEl.textContent = phNow.toLocaleDateString(undefined, options);
        timeEl.textContent = phNow.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }

    updateHeaderClock();
    setInterval(updateHeaderClock, 1000);
</script>
