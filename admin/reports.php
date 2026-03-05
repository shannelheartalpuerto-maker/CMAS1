<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin');
$pageTitle = 'Reports & Analytics';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        
        <!-- Header Section -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-indigo-600 to-purple-700 dark:from-indigo-900 dark:to-purple-900 transition-all duration-300">
            <div class="relative z-10">
                <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white">Reports & Analytics</h2>
                <p class="text-indigo-100 text-lg">Generate and analyze system usage reports.</p>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-chart-line text-9xl text-white"></i>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-6 mb-8 transition-colors duration-300 border border-gray-100 dark:border-gray-700">
            <form id="reportForm" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Report Type</label>
                    <div class="relative">
                        <select id="reportType" name="type" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl dark:bg-gray-700 dark:text-white transition-colors duration-300">
                            <option value="attendance">Attendance Log</option>
                            <option value="activity">User Behavior / Activity</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Role</label>
                    <select id="reportRole" name="role" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl dark:bg-gray-700 dark:text-white transition-colors duration-300">
                        <option value="all">All Roles</option>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Date Range</label>
                    <div class="flex space-x-2">
                        <input type="date" id="startDate" name="start_date" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl dark:bg-gray-700 dark:text-white transition-colors duration-300">
                        <input type="date" id="endDate" name="end_date" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl dark:bg-gray-700 dark:text-white transition-colors duration-300">
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button type="button" onclick="generateReport()" class="flex-1 bg-indigo-600 text-white px-4 py-3 rounded-xl hover:bg-indigo-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-medium">
                        <i class="fas fa-filter mr-2"></i> Generate
                    </button>
                    <button type="button" onclick="exportCsv()" class="bg-green-600 text-white px-4 py-3 rounded-xl hover:bg-green-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" title="Export CSV">
                        <i class="fas fa-file-csv"></i>
                    </button>
                    <button type="button" onclick="printReport()" class="bg-gray-600 text-white px-4 py-3 rounded-xl hover:bg-gray-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200" title="Print">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Report Table -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white flex items-center" id="reportTitle">
                    <i class="fas fa-table mr-3 text-indigo-500"></i> Attendance Report
                </h3>
                <span class="px-3 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 rounded-full dark:bg-indigo-900 dark:text-indigo-200" id="resultCount"></span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50" id="tableHead">
                        <!-- Dynamic Headers -->
                    </thead>
                    <tbody id="tableBody" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <tr>
                            <td class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Select filters and click Generate.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    // Set default dates
    document.getElementById('endDate').valueAsDate = new Date();
    const d = new Date();
    d.setDate(d.getDate() - 30);
    document.getElementById('startDate').valueAsDate = d;

    function getParams() {
        const type = document.getElementById('reportType').value;
        const role = document.getElementById('reportRole').value;
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;
        return `type=${type}&role=${role}&start_date=${start}&end_date=${end}&_t=${new Date().getTime()}`;
    }

    function generateReport() {
        const btn = document.querySelector('button[onclick="generateReport()"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Generating...';

        const params = getParams();
        const type = document.getElementById('reportType').value;
        const tbody = document.getElementById('tableBody');
        const thead = document.getElementById('tableHead');
        const title = document.getElementById('reportTitle');
        
        // Update Title with Icon
        if (type === 'attendance') {
            title.innerHTML = '<i class="fas fa-clock mr-3 text-indigo-500"></i> Attendance Report';
        } else {
            title.innerHTML = '<i class="fas fa-user-clock mr-3 text-indigo-500"></i> User Activity Report';
        }

        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400"><i class="fas fa-spinner fa-spin mr-2"></i> Loading data...</td></tr>';

        // Setup Headers
        if (type === 'attendance') {
            thead.innerHTML = `
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Time Out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Duration</th>
                </tr>
            `;
        } else {
            thead.innerHTML = `
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date/Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Details</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">IP Address</th>
                </tr>
            `;
        }

        fetch(`../api/reports.php?${params}`, {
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
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                tbody.innerHTML = '';
                
                if (data.error || data.success === false) {
                     tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">${data.message || 'Error loading report.'}</td></tr>`;
                     return;
                }
                
                document.getElementById('resultCount').textContent = `${data.length} records found`;
                
                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">No records found for this period.</td></tr>';
                    return;
                }

                data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150';
                    
                    if (type === 'attendance') {
                        tr.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">${row.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 capitalize">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getRoleColor(row.role)}">
                                    ${row.role}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${row.time_in}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${row.time_out || '-'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${row.duration_minutes ? row.duration_minutes + ' mins' : '-'}</td>
                        `;
                    } else {
                        tr.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">${row.created_at}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">${row.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    ${row.action}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300 max-w-xs truncate" title="${row.details}">${row.details}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 font-mono text-xs">${row.ip_address}</td>
                        `;
                    }
                    tbody.appendChild(tr);
                });
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                console.error('Error:', error);
                tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-4 text-center text-red-500 dark:text-red-400">Error: ${error.message}</td></tr>`;
            });
    }

    function getRoleColor(role) {
        switch(role) {
            case 'admin': return 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200';
            case 'faculty': return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
            case 'student': return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
            default: return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
        }
    }

    function exportCsv() {
        const params = getParams();
        window.location.href = `../api/reports.php?format=csv&${params}`;
    }

    function printReport() {
        window.print();
    }
    
    // Initial Load
    generateReport();
</script>

<style>
    @media print {
        .sidebar, form button {
            display: none !important;
        }
        main {
            padding-top: 0 !important;
        }
    }
</style>