<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';
header('Content-Type: application/json');
$user = checkAuth('student');
$db = new Database();
$conn = $db->connect();
$tz = new DateTimeZone(date_default_timezone_get());
$now = new DateTime('now', $tz);
$dow = intval($now->format('N'));
$start = clone $now;
$start->modify('-' . ($dow - 1) . ' days')->setTime(0,0,0);
$end = clone $start;
$end->modify('+6 days')->setTime(23,59,59);
$stmt = $conn->prepare("SELECT time_in, time_out FROM attendance_logs WHERE user_id = :uid AND (time_in BETWEEN :start AND :end OR time_out BETWEEN :start AND :end OR (time_in <= :start AND time_out IS NULL)) ORDER BY time_in ASC");
$stmt->execute([
    ':uid' => $user['id'],
    ':start' => $start->format('Y-m-d H:i:s'),
    ':end' => $end->format('Y-m-d H:i:s')
]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$daily = [];
for ($i=0;$i<7;$i++) {
    $d = clone $start;
    $d->modify("+$i days");
    $key = $d->format('Y-m-d');
    $daily[$key] = 0;
}
foreach ($rows as $r) {
    $ti = new DateTime($r['time_in'], $tz);
    $to = $r['time_out'] ? new DateTime($r['time_out'], $tz) : $now;
    if ($to < $start) continue;
    if ($ti > $end) continue;
    $cur = clone $ti;
    while ($cur < $to) {
        $dayEnd = (clone $cur)->setTime(23,59,59);
        if ($dayEnd > $to) $dayEnd = $to;
        if ($cur < $start) $cur = clone $start;
        $key = $cur->format('Y-m-d');
        if (isset($daily[$key])) {
            $daily[$key] += max(0, $dayEnd->getTimestamp() - $cur->getTimestamp() + 1);
        }
        $cur = (new DateTime($key, $tz))->modify('+1 day')->setTime(0,0,0);
    }
}
$labels = [];
$minutes = [];
for ($i=0;$i<7;$i++) {
    $d = clone $start;
    $d->modify("+$i days");
    $labels[] = $d->format('D');
    $minutes[] = round($daily[$d->format('Y-m-d')] / 60, 2);
}
echo json_encode([
    'success' => true,
    'labels' => $labels,
    'minutes' => $minutes,
    'range' => [$start->format('Y-m-d'), $end->format('Y-m-d')]
]);
?>
