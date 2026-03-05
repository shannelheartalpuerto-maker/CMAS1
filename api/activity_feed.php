<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';
header('Content-Type: application/json');
$user = checkAuth();
$db = new Database();
$conn = $db->connect();
$limit = max(1, min(50, intval($_GET['limit'] ?? 10)));
$since = $_GET['since'] ?? null;
$params = [':limit' => $limit];
$sql = "SELECT a.id, a.user_id, u.name, u.role, a.action, a.message, a.created_at
        FROM activity_logs a
        JOIN users u ON u.id = a.user_id
        ";
if ($since) {
    $sql .= " WHERE a.created_at >= :since ";
    $params[':since'] = $since;
}
$sql .= " ORDER BY a.created_at DESC LIMIT :limit";
$stmt = $conn->prepare($sql);
foreach ($params as $k => $v) {
    if ($k === ':limit') $stmt->bindValue($k, $v, PDO::PARAM_INT);
    else $stmt->bindValue($k, $v);
}
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['success' => true, 'data' => $rows]);
?>
