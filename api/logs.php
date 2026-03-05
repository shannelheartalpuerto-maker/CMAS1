<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json');

// Only admin can view all logs
$user = checkAuth('admin');

try {
    $db = new Database();
    $conn = $db->connect();

    // Pagination parameters
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $offset = ($page - 1) * $limit;

    // Filter parameters
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $role = isset($_GET['role']) ? $_GET['role'] : '';

    // Build query conditions
    $where = ["1=1"];
    $params = [];

    if (!empty($action)) {
        $where[] = "al.action = :action";
        $params[':action'] = $action;
    }

    if (!empty($search)) {
        $where[] = "(u.name LIKE :search OR al.details LIKE :search OR al.ip_address LIKE :search)";
        $params[':search'] = "%$search%";
    }
    
    if (!empty($role) && strtolower($role) !== 'all') {
        $where[] = "u.role = :role";
        $params[':role'] = $role;
    }

    $whereClause = implode(" AND ", $where);

    // Main Query
    $sql = "
        SELECT 
            al.id, 
            al.action, 
            al.details, 
            al.ip_address, 
            al.created_at, 
            u.name as user_name, 
            u.role as user_role,
            u.section as user_section,
            u.major_course as user_major_course,
            COALESCE(ms.computer_name, al.ip_address) as computer_name,
            ms.computer_name as actual_pc_name
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        LEFT JOIN (
            SELECT ip_address, computer_name 
            FROM monitoring_sessions 
            WHERE ip_address IS NOT NULL 
            GROUP BY ip_address
        ) ms ON al.ip_address = ms.ip_address
        WHERE $whereClause
        ORDER BY al.created_at DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $conn->prepare($sql);
    
    // Bind pagination
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    // Bind filters
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count for pagination
    $countSql = "
        SELECT COUNT(*) 
        FROM activity_logs al 
        LEFT JOIN users u ON al.user_id = u.id
        WHERE $whereClause
    ";
    $countStmt = $conn->prepare($countSql);
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value);
    }
    $countStmt->execute();
    
    $totalLogs = $countStmt->fetchColumn();
    $totalPages = ceil($totalLogs / $limit);

    echo json_encode([
        'success' => true,
        'data' => $logs,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $totalLogs,
            'items_per_page' => $limit
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
