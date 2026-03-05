<?php
require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

// 1. Insert Labs
$labs = [
    ['name' => 'CS Room', 'desc' => 'Computer Science Laboratory'],
    ['name' => 'Networking Room', 'desc' => 'Networking and Hardware Laboratory']
];

foreach ($labs as $lab) {
    // Check if exists
    $stmt = $conn->prepare("SELECT id FROM labs WHERE name = ?");
    $stmt->execute([$lab['name']]);
    if (!$stmt->fetch()) {
        $stmt = $conn->prepare("INSERT INTO labs (name, description) VALUES (?, ?)");
        $stmt->execute([$lab['name'], $lab['desc']]);
        echo "Inserted " . $lab['name'] . "\n";
    } else {
        echo $lab['name'] . " already exists\n";
    }
}

// 2. Get Lab IDs
$labMap = [];
$stmt = $conn->query("SELECT id, name FROM labs");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $labMap[$row['name']] = $row['id'];
}

// 3. Insert Active Class Sessions (Schedules)
// Using faculty '2025-00001' (MARK LEE LUCERO)
$facultyId = '2025-00001';

$schedules = [
    [
        'lab' => 'CS Room',
        'course' => 'CS101 - Intro to Programming',
        'start' => date('Y-m-d H:00:00'),
        'end' => date('Y-m-d H:59:59', strtotime('+1 hour'))
    ],
    [
        'lab' => 'Networking Room',
        'course' => 'IT201 - Network Fundamentals',
        'start' => date('Y-m-d H:00:00'),
        'end' => date('Y-m-d H:59:59', strtotime('+2 hours'))
    ]
];

foreach ($schedules as $sched) {
    if (isset($labMap[$sched['lab']])) {
        $labId = $labMap[$sched['lab']];
        
        // Deactivate old active sessions for this lab
        $upd = $conn->prepare("UPDATE class_sessions SET status = 'completed' WHERE lab_id = ? AND status = 'active'");
        $upd->execute([$labId]);
        
        // Insert new active session
        $stmt = $conn->prepare("INSERT INTO class_sessions (lab_id, faculty_id, course_name, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->execute([$labId, $facultyId, $sched['course'], $sched['start'], $sched['end']]);
        echo "Scheduled " . $sched['course'] . " for " . $sched['lab'] . "\n";
    }
}
?>