
const loginForm = document.getElementById('login-form');
const alertBox = document.getElementById('alert-box');
const loginTitle = document.getElementById('login-title');
const submitBtn = document.getElementById('submit-btn');

function showAlert(message, type = 'error') {
    alertBox.textContent = message;
    alertBox.className = `mb-4 p-3 rounded text-sm ${type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'}`;
    alertBox.classList.remove('hidden');
}

// CSRF removed

loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!email || !password) {
        showAlert('Please fill in all fields.');
        return;
    }

    try {
        const response = await fetch('api/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (data.success) {
            showAlert('Login successful! Redirecting...', 'success');
            
            // Store JWT and User Info
            if (data.token) {
                localStorage.setItem('jwt', data.token);
            }
            if (data.user) {
                localStorage.setItem('user', JSON.stringify(data.user));
            }

            // Redirect based on role
            setTimeout(() => {
                if (data.user.role === 'admin') {
                    window.location.href = 'admin/dashboard.php';
                } else if (data.user.role === 'faculty') {
                    window.location.href = 'faculty/dashboard.php';
                } else {
                    window.location.href = 'student/dashboard.php';
                }
            }, 1000);
        } else {
            throw new Error(data.message || 'Login failed');
        }

    } catch (error) {
        console.error('Login error:', error);
        showAlert(error.message || 'An error occurred during login.');
    }
});
