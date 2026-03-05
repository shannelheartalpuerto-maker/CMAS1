const API_URL = 'http://localhost/computer-lab-monitoring-system/api';

// User Management
async function login(id, password) {
    try {
        const response = await fetch(`${API_URL}/login.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, password })
        });
        const data = await response.json();
        if (data.success) {
            localStorage.setItem('clmas_user', JSON.stringify(data.user));
            return data.user;
        }
        return null;
    } catch (error) {
        console.error('Login error:', error);
        return null;
    }
}

function logout() {
    localStorage.removeItem('clmas_user');
    window.location.href = 'index.php';
}

function getCurrentUser() {
    const userStr = localStorage.getItem('clmas_user');
    return userStr ? JSON.parse(userStr) : null;
}

function requireAuth(role = null) {
    const user = getCurrentUser();
    if (!user) {
        window.location.href = 'index.php';
        return;
    }
    if (role && user.role !== role) {
        alert('Unauthorized access');
        if (user.role === 'admin') window.location.href = 'admin.php';
        else window.location.href = 'student.php';
    }
}

// Data Fetching
async function getUsers() {
    try {
        const response = await fetch(`${API_URL}/users.php`);
        return await response.json();
    } catch (e) {
        console.error(e);
        return [];
    }
}

async function addUser(user) {
    try {
        const response = await fetch(`${API_URL}/users.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(user)
        });
        const data = await response.json();
        return data.success;
    } catch (e) {
        return false;
    }
}

async function deleteUser(id) {
    try {
        const response = await fetch(`${API_URL}/users.php`, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const data = await response.json();
        return data.success;
    } catch (e) {
        return false;
    }
}

async function getLogs() {
    try {
        const response = await fetch(`${API_URL}/attendance.php`);
        return await response.json();
    } catch (e) {
        return [];
    }
}

async function toggleAttendance(userId) {
    try {
        const response = await fetch(`${API_URL}/attendance.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ userId, type: 'TOGGLE' })
        });
        return await response.json();
    } catch (e) {
        return { success: false, message: 'Network error' };
    }
}
