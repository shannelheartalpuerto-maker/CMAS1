<?php
require_once __DIR__ . '/../api/auth_check.php';
$user = checkAuth('admin');
$pageTitle = 'System Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Handle Form Submission
$message = '';
$error = '';

// Ensure system_settings table exists
try {
    $db = new Database();
    $conn = $db->connect();
    // Check if table exists by trying to select from it
    $conn->query("SELECT 1 FROM system_settings LIMIT 1");
} catch (PDOException $e) {
    // If table doesn't exist (Error 1146 or 42S02), create it
    if ($e->getCode() == '42S02' || strpos($e->getMessage(), '1146') !== false) {
        try {
            $conn->exec("CREATE TABLE IF NOT EXISTS system_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(50) UNIQUE NOT NULL,
                setting_value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            $conn->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES 
                ('site_name', 'CLMAS'),
                ('maintenance_mode', '0'),
                ('allow_registration', '1')");
        } catch (PDOException $ex) {
            $error = "Failed to initialize settings table: " . $ex->getMessage();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    verifyCSRF();
    
    $siteName = $_POST['site_name'] ?? 'CLMAS';
    $maintenanceMode = isset($_POST['maintenance_mode']) ? '1' : '0';
    $allowRegistration = isset($_POST['allow_registration']) ? '1' : '0';
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        // Upsert settings
        $settings = [
            'site_name' => $siteName,
            'maintenance_mode' => $maintenanceMode,
            'allow_registration' => $allowRegistration
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value");
            $stmt->execute([':key' => $key, ':value' => $value]);
        }
        
        $message = "Settings updated successfully.";
        
    } catch (PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}

// Fetch Current Settings
try {
    $db = new Database();
    $conn = $db->connect();
    $stmt = $conn->query("SELECT setting_key, setting_value FROM system_settings");
    $currentSettings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $currentSettings = [];
}

$siteName = $currentSettings['site_name'] ?? 'CLMAS';
$maintenanceMode = ($currentSettings['maintenance_mode'] ?? '0') === '1';
$allowRegistration = ($currentSettings['allow_registration'] ?? '1') === '1';

?>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-16 md:pt-0">
    <div class="container mx-auto px-6 py-8">
        
        <!-- Header Section -->
        <div class="relative rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl bg-gradient-to-r from-blue-600 to-cyan-600 dark:from-blue-900 dark:to-cyan-900 transition-all duration-300">
            <div class="relative z-10">
                <h2 class="text-3xl md:text-4xl font-bold mb-2 text-white">System Settings</h2>
                <p class="text-blue-100 text-lg">Configure system preferences and access controls.</p>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-1/4 translate-x-1/4">
                <i class="fas fa-cogs text-9xl text-white"></i>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-md animate-fade-in-down" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-check-circle mr-3"></i></div>
                    <div><p class="font-bold">Success</p><p><?php echo htmlspecialchars($message); ?></p></div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-md animate-fade-in-down" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-exclamation-circle mr-3"></i></div>
                    <div><p class="font-bold">Error</p><p><?php echo htmlspecialchars($error); ?></p></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <!-- General Settings -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-3 mb-6 flex items-center">
                        <i class="fas fa-sliders-h mr-3 text-indigo-500"></i> General Configuration
                    </h3>
                    
                    <div class="grid grid-cols-1 gap-6 max-w-2xl">
                        <div>
                            <label for="site_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">System Name</label>
                            <input type="text" name="site_name" id="site_name" value="<?php echo htmlspecialchars($siteName); ?>" 
                                   class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm py-3 px-4 transition-colors duration-200">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">The name displayed on the login page and dashboard.</p>
                        </div>
                    </div>
                </div>

                <!-- Access Control -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-3 mb-6 flex items-center">
                        <i class="fas fa-shield-alt mr-3 text-indigo-500"></i> Access Control
                    </h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start bg-gray-50 dark:bg-gray-700/30 p-4 rounded-xl transition-colors duration-200">
                            <div class="flex h-6 items-center">
                                <input id="allow_registration" name="allow_registration" type="checkbox" <?php echo $allowRegistration ? 'checked' : ''; ?> 
                                       class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 transition duration-150 ease-in-out cursor-pointer">
                            </div>
                            <div class="ml-3">
                                <label for="allow_registration" class="font-medium text-gray-800 dark:text-gray-200 cursor-pointer">Allow New User Registration</label>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">If disabled, only admins can add new users manually.</p>
                            </div>
                        </div>

                        <div class="flex items-start bg-gray-50 dark:bg-gray-700/30 p-4 rounded-xl transition-colors duration-200">
                            <div class="flex h-6 items-center">
                                <input id="maintenance_mode" name="maintenance_mode" type="checkbox" <?php echo $maintenanceMode ? 'checked' : ''; ?> 
                                       class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 transition duration-150 ease-in-out cursor-pointer">
                            </div>
                            <div class="ml-3">
                                <label for="maintenance_mode" class="font-medium text-gray-800 dark:text-gray-200 cursor-pointer">Maintenance Mode</label>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">If enabled, non-admin users cannot access the system.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-200 dark:border-gray-700 mt-8">
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex justify-center rounded-xl border border-transparent bg-indigo-600 py-3 px-6 text-sm font-medium text-white shadow-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transform hover:-translate-y-0.5 transition-all duration-200">
                            <i class="fas fa-save mr-2"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
