<?php
session_start();
include '../sql/sql.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'No student ID provided']);
    exit;
}

$student_id = intval($_GET['id']);

// Prepare and execute query
$sql = "SELECT * FROM tbl_enrollment WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
    echo json_encode($student);
} else {
    echo json_encode(['error' => 'Student not found']);
}

$stmt->close();
$conn->close();
?> 