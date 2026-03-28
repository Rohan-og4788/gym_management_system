<?php
header('Content-Type: application/json');

include 'db.php';

try {
    $sql = "SELECT id, name FROM members ORDER BY id ASC";
    $result = $conn->query($sql);

    if (!$result) {
        echo json_encode([
            'success' => false,
            'message' => 'Database query failed.'
        ]);
        exit;
    }

    $members = [];
    while ($row = $result->fetch_assoc()) {
        $members[] = [
            'id'   => $row['id'],
            'name' => $row['name']
        ];
    }

    echo json_encode([
        'success' => true,
        'members' => $members
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error.'
    ]);
}