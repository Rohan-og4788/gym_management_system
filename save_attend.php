<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    $today = date('Y-m-d');
    $attendanceData = $_POST['attendance'];
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($attendanceData as $memberId => $status) {
        if ($status === 'present' || $status === 'absent') {
            // Check if attendance already marked for today
            $checkStmt = $conn->prepare("SELECT id FROM attendance WHERE member_id = ? AND date = ?");
            $checkStmt->bind_param("ss", $memberId, $today);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update existing record
                $stmt = $conn->prepare("UPDATE attendance SET status = ? WHERE member_id = ? AND date = ?");
            } else {
                // Insert new record
                $stmt = $conn->prepare("INSERT INTO attendance (member_id, status, date) VALUES (?, ?, ?)");
            }
            
            $stmt->bind_param("sss", $status, $memberId, $today);
            
            if ($stmt->execute()) {
                $successCount++;
            } else {
                $errorCount++;
            }
            $stmt->close();
        }
    }
    
    $conn->close();
    
    // Redirect back with success message
    header("Location: attendance.php?success=1&saved=" . $successCount . "&errors=" . $errorCount);
    exit();
} else {
    header("Location: attendance.php");
    exit();
}
?>