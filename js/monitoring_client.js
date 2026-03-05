/**
 * CLMAS Web Monitoring Client
 * Simulates a desktop agent by sending heartbeats to the server.
 * Included in student/faculty headers.
 */

(function() {
    // Only run if user is logged in (USER_ID is defined in header)
    if (typeof CURRENT_USER_ID === 'undefined' || !CURRENT_USER_ID) {
        return;
    }

    const API_URL = '../api/monitor_heartbeat.php';
    const HEARTBEAT_INTERVAL = 5000; // 5 seconds

    // Get or assign a computer name
    function getComputerName() {
        let name = localStorage.getItem('clmas_computer_name');
        if (!name) {
            // Assign a random PC number between 1 and 30 for simulation
            const num = Math.floor(Math.random() * 30) + 1;
            name = `PC-${num}`;
            localStorage.setItem('clmas_computer_name', name);
            console.log(`Assigned simulated computer name: ${name}`);
        }
        return name;
    }

    function sendHeartbeat() {
        const payload = {
            computer_name: getComputerName(),
            ip_address: '127.0.0.1', // Web client can't easily get real local IP
            user_id: CURRENT_USER_ID,
            active_window: document.title, // Use page title as "Active Window"
            current_url: window.location.href
        };

        fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => {
            if (!res.ok) console.warn('Heartbeat failed');
        })
        .catch(err => console.error('Heartbeat error:', err));
    }

    // Start heartbeat
    console.log('Starting monitoring client for user:', CURRENT_USER_ID);
    sendHeartbeat(); // Initial
    setInterval(sendHeartbeat, HEARTBEAT_INTERVAL);
})();
