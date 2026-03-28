<?php
header('Content-Type: application/json');

include 'db.php';

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);

if (!$payload || !isset($payload['data']) || !is_array($payload['data'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid data.'
    ]);
    exit;
}

$data = $payload['data'];
$today = date('Y-m-d');

$stmt = $conn->prepare(
    "INSERT INTO attendance (member_id, status, attendance_date) VALUES (?, ?, ?)"
);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare query.'
    ]);
    exit;
}

$inserted = 0;

foreach ($data as $row) {
    if (!isset($row['member_id'], $row['status'])) {
        continue;
    }

    $member_id = (int)$row['member_id'];
    $status    = $row['status'] === 'present' ? 'present' : 'absent';

    $stmt->bind_param("iss", $member_id, $status, $today);
    if ($stmt->execute()) {
        $inserted++;
    }
}

$stmt->close();

echo json_encode([
    'success' => true,
    'message' => "Attendance saved for $inserted members."
]);