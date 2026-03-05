<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin');
$pageTitle = 'User Management';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 pt-16 md:pt-0 transition-colors duration-300">
    <div class="container mx-auto px-6 py-8">
        
        <!-- Header Section -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-900 dark:to-indigo-900 transition-all duration-300">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white">User Management</h2>
                    <p class="text-purple-100 text-lg">Manage system users, roles, and permissions</p>
                </div>
                <button onclick="openModal('add')" class="bg-white text-purple-600 hover:bg-purple-50 px-6 py-3 rounded-xl font-bold shadow-lg transform hover:-translate-y-1 transition-all duration-200 flex items-center border border-purple-100">
                    <i class="fas fa-plus mr-2"></i> Add New User
                </button>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-users text-9xl text-white"></i>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">User ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">QR Code</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <!-- Rows will be populated by JS -->
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-spinner fa-spin text-3xl text-primary mb-3"></i>
                                    <p>Loading users...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Add/Edit User Modal -->
<div id="userModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100 dark:border-gray-700">
            <form id="userForm" onsubmit="handleUserSubmit(event)">
                <div class="bg-white dark:bg-surface px-6 pt-6 pb-4">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-xl leading-6 font-bold text-gray-900 dark:text-white" id="modalTitle">Add New User</h3>
                        <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="userId" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">User ID</label>
                            <input type="text" id="userId" name="id" required class="block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm">
                        </div>
                        <div>
                            <label for="userName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                            <input type="text" id="userName" name="name" required class="block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm">
                        </div>
                        <div>
                            <label for="userEmail" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                            <input type="email" id="userEmail" name="email" required class="block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm">
                        </div>
                        <div>
                            <label for="userRole" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role</label>
                            <select id="userRole" name="role" class="block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm">
                                <option value="student">Student</option>
                                <option value="faculty">Faculty</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div>
                            <label for="userPassword" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                            <input type="password" id="userPassword" name="password" class="block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all sm:text-sm">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="passwordHint">Leave blank to keep current password when editing.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm transition-all transform hover:translate-y-px">
                        Save Changes
                    </button>
                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-surface text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-all">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div id="qrModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeQrModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full border border-gray-100 dark:border-gray-700">
            <div class="bg-white dark:bg-surface px-6 pt-6 pb-4 text-center">
                <div class="flex justify-between items-center mb-4 absolute right-4 top-4">
                    <button type="button" onclick="closeQrModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <h3 class="text-xl leading-6 font-bold text-gray-900 dark:text-white mb-6" id="qrModalTitle">User QR Code</h3>
                <div class="flex justify-center mb-6 bg-white p-4 rounded-xl border border-gray-100 dark:border-gray-700 inline-block shadow-sm">
                    <img id="qrImage" src="" alt="QR Code" class="rounded-lg">
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Scan this code for attendance monitoring.</p>
                <div>
                     <button onclick="printQr()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-3 bg-secondary text-base font-medium text-white hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary sm:text-sm transition-all transform hover:translate-y-px">
                        <i class="fas fa-print mr-2"></i> Print QR Code
                    </button>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 sm:flex sm:flex-row-reverse">
                <button type="button" onclick="closeQrModal()" class="w-full inline-flex justify-center rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-surface text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none sm:w-auto sm:text-sm transition-all">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let isEditing = false;

    // Load users on page load
    document.addEventListener('DOMContentLoaded', loadUsers);

    function loadUsers() {
        fetch('../api/users.php', {
            headers: {
                'Accept': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.text();
            })
            .then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Server returned invalid JSON:', text);
                    throw new Error('Invalid JSON: ' + text.substring(0, 100).replace(/</g, '&lt;'));
                }
            })
            .then(users => {
                const tbody = document.getElementById('usersTableBody');
                tbody.innerHTML = '';
                
                if (users.error || users.success === false) {
                    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">${users.message || 'Error loading users.'}</td></tr>`;
                    return;
                }

                if (!Array.isArray(users)) {
                     console.error('Expected array, got:', users);
                     const msg = users.message || users.error || 'Invalid data format received.';
                     tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">${msg}</td></tr>`;
                     return;
                }

                if (users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No users found.</td></tr>';
                    return;
                }

                users.forEach(user => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors';
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">${user.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${user.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${user.email}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                ${user.role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' : 
                                  (user.role === 'faculty' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300')}">
                                ${user.role.charAt(0).toUpperCase() + user.role.slice(1)}
                            </span>
                        </td>
                         <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button onclick="showQr('${user.id}', '${user.name}')" class="text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary transition-colors">
                                <i class="fas fa-qrcode fa-lg"></i>
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button onclick="editUser('${user.id}', '${user.name}', '${user.email}', '${user.role}')" class="text-primary hover:text-indigo-900 dark:hover:text-indigo-300 mr-4 transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteUser('${user.id}')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                const tbody = document.getElementById('usersTableBody');
                tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error: ${error.message}</td></tr>`;
            });
    }

    function openModal(mode) {
        const modal = document.getElementById('userModal');
        const form = document.getElementById('userForm');
        const title = document.getElementById('modalTitle');
        const idInput = document.getElementById('userId');
        const passwordHint = document.getElementById('passwordHint');
        
        modal.classList.remove('hidden');
        
        if (mode === 'add') {
            isEditing = false;
            title.textContent = 'Add New User';
            form.reset();
            idInput.readOnly = false;
            idInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
            passwordHint.textContent = 'Required for new users.';
        }
    }

    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    function editUser(id, name, email, role) {
        openModal('edit');
        isEditing = true;
        document.getElementById('modalTitle').textContent = 'Edit User';
        document.getElementById('userId').value = id;
        document.getElementById('userId').readOnly = true;
        document.getElementById('userId').classList.add('bg-gray-100', 'cursor-not-allowed');
        document.getElementById('userName').value = name;
        document.getElementById('userEmail').value = email;
        document.getElementById('userRole').value = role;
        document.getElementById('passwordHint').textContent = 'Leave blank to keep current password.';
    }

    function handleUserSubmit(event) {
        event.preventDefault();
        
        const formData = new FormData(event.target);
        const data = Object.fromEntries(formData.entries());
        
        // Validation for password in add mode
        if (!isEditing && !data.password) {
            alert('Password is required for new users.');
            return;
        }

        const method = isEditing ? 'PUT' : 'POST';
        
        fetch('../api/users.php', {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                closeModal();
                loadUsers();
                // Show success toast (optional)
            } else {
                alert(result.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function deleteUser(id) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            fetch('../api/users.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    loadUsers();
                } else {
                    alert(result.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }

    // QR Code Functions
    function showQr(id, name) {
        const modal = document.getElementById('qrModal');
        const img = document.getElementById('qrImage');
        const title = document.getElementById('qrModalTitle');
        
        title.textContent = `QR Code: ${name}`;
        // Using qrserver API for simplicity and reliability
        img.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${id}`;
        
        modal.classList.remove('hidden');
    }

    function closeQrModal() {
        document.getElementById('qrModal').classList.add('hidden');
    }
    
    function printQr() {
        const img = document.getElementById('qrImage');
        const win = window.open('');
        win.document.write('<img src="' + img.src + '" onload="window.print();window.close()" />');
        win.focus();
    }
</script>