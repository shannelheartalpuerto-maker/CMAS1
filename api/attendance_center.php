<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

header('Content-Type: application/json');

$user = checkAuth(); 
$role = $user['role'];
$userId = $user['id'];

$db = new Database();
$conn = $db->connect();

$lateThreshold = 15;

// Ensure overrides table exists
$conn->exec("
CREATE TABLE IF NOT EXISTS attendance_overrides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_id INT NULL,
    user_id INT NOT NULL,
    session_id INT NULL,
    the_date DATE NOT NULL,
    status ENUM('present','absent','late') NOT NULL,
    note VARCHAR(255) NULL,
    updated_by INT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_override (record_id)
)
");

function compute_status($row, $lateThreshold) {
    if (!empty($row['override_status'])) return $row['override_status'];
    if (!empty($row['time_in'])) {
        if (!empty($row['start_time'])) {
            $late = (strtotime($row['time_in']) - strtotime($row['start_time'])) > ($lateThreshold * 60);
            return $late ? 'late' : 'present';
        }
        return 'present';
    }
    return 'absent';
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $start = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
    $end = $_GET['end_date'] ?? date('Y-m-d');
    $q = trim($_GET['q'] ?? '');
    $format = $_GET['format'] ?? 'json';
    $limit = max(10, intval($_GET['limit'] ?? 20));
    $page = max(1, intval($_GET['page'] ?? 1));
    $offset = ($page - 1) * $limit;

    $params = [
        ':start' => $start,
        ':end' => $end
    ];

    $base = "
        SELECT 
            u.id as student_id,
            u.name as student_name,
            cs.id as session_id,
            cs.course_name,
            cs.start_time,
            DATE(cs.start_time) as the_date,
            al.id as record_id,
            al.time_in,
            al.time_out,
            ao.status as override_status
        FROM class_sessions cs
        JOIN course_enrollments ce ON ce.course_id = cs.course_id
        JOIN users u ON u.id = ce.user_id
        LEFT JOIN attendance_logs al ON al.user_id = u.id AND al.session_id = cs.id AND DATE(al.time_in) = DATE(cs.start_time)
        LEFT JOIN attendance_overrides ao ON ao.user_id = u.id AND ao.session_id = cs.id AND ao.the_date = DATE(cs.start_time)
        WHERE DATE(cs.start_time) BETWEEN :start AND :end
    ";

    if ($role === 'faculty') {
        $base .= " AND cs.faculty_id = :fid";
        $params[':fid'] = $userId;
    }

    if ($role === 'student') {
        $base .= " AND u.id = :uid";
        $params[':uid'] = $userId;
    }

    if (!empty($q)) {
        $base .= " AND (u.name LIKE :q OR cs.course_name LIKE :q)";
        $params[':q'] = "%$q%";
    }

    $base .= " ORDER BY cs.start_time DESC, u.name ASC LIMIT :limit OFFSET :offset";

    $stmt = $conn->prepare($base);
    $params[':limit'] = $limit;
    $params[':offset'] = $offset;
    foreach ([':limit', ':offset'] as $p) {
        $stmt->bindValue($p, $params[$p], PDO::PARAM_INT);
        unset($params[$p]);
    }
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fallback for students without class session data:
    // If no rows returned from class_sessions join, show raw attendance logs for the user
    if ($role === 'student' && count($rows) === 0) {
        $fb = $conn->prepare("
            SELECT 
                u.id as student_id,
                u.name as student_name,
                al.session_id,
                DATE(al.time_in) as the_date,
                cs.course_name,
                al.id as record_id,
                al.time_in,
                al.time_out,
                NULL as override_status,
                cs.start_time
            FROM attendance_logs al
            JOIN users u ON u.id = al.user_id
            LEFT JOIN class_sessions cs ON cs.id = al.session_id
            WHERE u.id = :uid
              AND DATE(al.time_in) BETWEEN :start AND :end
            ORDER BY al.time_in DESC
            LIMIT :limit OFFSET :offset
        ");
        $fb->bindValue(':uid', $userId, PDO::PARAM_INT);
        $fb->bindValue(':start', $start);
        $fb->bindValue(':end', $end);
        $fb->bindValue(':limit', $limit, PDO::PARAM_INT);
        $fb->bindValue(':offset', $offset, PDO::PARAM_INT);
        $fb->execute();
        $rows = $fb->fetchAll(PDO::FETCH_ASSOC);
    }

    $data = [];
    foreach ($rows as $r) {
        $r['status'] = compute_status($r, $lateThreshold);
        $data[] = $r;
    }

    if ($format === 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="attendance.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Student', 'Course', 'Date', 'Status', 'Time In', 'Time Out']);
        foreach ($data as $d) {
            fputcsv($out, [$d['student_name'], $d['course_name'], $d['the_date'], $d['status'], $d['time_in'], $d['time_out']]);
        }
        fclose($out);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $data, 'page' => $page, 'limit' => $limit, 'count' => count($data)]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true);
    $action = $payload['action'] ?? '';

    if ($action === 'mark') {
        if ($role === 'student') {
            echo json_encode(['success' => false, 'message' => 'Forbidden']);
            exit;
        }
        $id = intval($payload['id'] ?? 0);
        $status = $payload['status'] ?? 'present';
        $rec = $conn->prepare("SELECT al.id as record_id, al.user_id, al.session_id, DATE(al.time_in) as the_date FROM attendance_logs al WHERE al.id = :id");
        $rec->execute([':id' => $id]);
        $row = $rec->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['success' => false, 'message' => 'Record not found']);
            exit;
        }
        $sel = $conn->prepare("SELECT id FROM attendance_overrides WHERE record_id = :rid");
        $ins = $conn->prepare("INSERT INTO attendance_overrides (record_id, user_id, session_id, the_date, status, updated_by) VALUES (:rid, :uid, :sid, :date, :status, :by)");
        $upd = $conn->prepare("UPDATE attendance_overrides SET status = :status, updated_by = :by, updated_at = CURRENT_TIMESTAMP WHERE record_id = :rid");
        try {
            $sel->execute([':rid' => $row['record_id']]);
            if ($sel->fetch()) {
                $upd->execute([':rid' => $row['record_id'], ':status' => $status, ':by' => $userId]);
            } else {
                $ins->execute([
                    ':rid' => $row['record_id'],
                    ':uid' => $row['user_id'],
                    ':sid' => $row['session_id'],
                    ':date' => $row['the_date'],
                    ':status' => $status,
                    ':by' => $userId
                ]);
            }
            $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, message) VALUES (:uid, 'ATTENDANCE_UPDATE', :msg)");
            $log->execute([':uid' => $userId, ':msg' => "Marked record {$row['record_id']} as $status"]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'bulk_update') {
        if ($role !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Forbidden']);
            exit;
        }
        $ids = $payload['ids'] ?? [];
        $status = $payload['status'] ?? 'present';
        if (!is_array($ids) || count($ids) === 0) {
            echo json_encode(['success' => false, 'message' => 'No records']);
            exit;
        }
        $rec = $conn->prepare("SELECT al.id as record_id, al.user_id, al.session_id, DATE(al.time_in) as the_date FROM attendance_logs al WHERE al.id = :id");
        $sel = $conn->prepare("SELECT id FROM attendance_overrides WHERE record_id = :rid");
        $ins = $conn->prepare("INSERT INTO attendance_overrides (record_id, user_id, session_id, the_date, status, updated_by) VALUES (:rid, :uid, :sid, :date, :status, :by)");
        $upd = $conn->prepare("UPDATE attendance_overrides SET status = :status, updated_by = :by, updated_at = CURRENT_TIMESTAMP WHERE record_id = :rid");
        $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, message) VALUES (:uid, 'ATTENDANCE_UPDATE', :msg)");
        try {
            foreach ($ids as $id) {
                $rec->execute([':id' => intval($id)]);
                $row = $rec->fetch(PDO::FETCH_ASSOC);
                if (!$row) continue;
                $sel->execute([':rid' => $row['record_id']]);
                if ($sel->fetch()) {
                    $upd->execute([':rid' => $row['record_id'], ':status' => $status, ':by' => $userId]);
                } else {
                    $ins->execute([
                        ':rid' => $row['record_id'],
                        ':uid' => $row['user_id'],
                        ':sid' => $row['session_id'],
                        ':date' => $row['the_date'],
                        ':status' => $status,
                        ':by' => $userId
                    ]);
                }
                $log->execute([':uid' => $userId, ':msg' => "Bulk marked record {$row['record_id']} as $status"]);
            }
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'save_checklist') {
        if (!in_array($role, ['admin','faculty'])) {
            echo json_encode(['success' => false, 'message' => 'Forbidden']);
            exit;
        }
        $sessionId = intval($payload['session_id'] ?? 0);
        $theDate = $payload['the_date'] ?? date('Y-m-d');
        $items = $payload['items'] ?? [];
        if (!$sessionId || !is_array($items)) {
            echo json_encode(['success' => false, 'message' => 'Invalid payload']);
            exit;
        }
        $sel = $conn->prepare("SELECT id FROM attendance_overrides WHERE user_id = :uid AND session_id = :sid AND the_date = :d");
        $ins = $conn->prepare("INSERT INTO attendance_overrides (record_id, user_id, session_id, the_date, status, updated_by) VALUES (NULL, :uid, :sid, :d, :s, :by)");
        $upd = $conn->prepare("UPDATE attendance_overrides SET status = :s, updated_by = :by, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, message) VALUES (:uid, 'ATTENDANCE_SAVE', :msg)");
        $present = $late = $absent = 0;
        try {
            foreach ($items as $it) {
                $uid = intval($it['user_id'] ?? 0);
                $status = $it['status'] ?? 'present';
                if (!$uid || !in_array($status, ['present','late','absent'])) continue;
                $sel->execute([':uid' => $uid, ':sid' => $sessionId, ':d' => $theDate]);
                if ($row = $sel->fetch(PDO::FETCH_ASSOC)) {
                    $upd->execute([':id' => $row['id'], ':s' => $status, ':by' => $userId]);
                } else {
                    $ins->execute([':uid' => $uid, ':sid' => $sessionId, ':d' => $theDate, ':s' => $status, ':by' => $userId]);
                }
                if ($status === 'present') $present++; elseif ($status === 'late') $late++; else $absent++;
            }
            $log->execute([':uid' => $userId, ':msg' => "Saved checklist for session $sessionId on $theDate"]);
            echo json_encode(['success' => true, 'present' => $present, 'late' => $late, 'absent' => $absent]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}
