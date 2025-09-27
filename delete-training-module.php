<?php
session_start();
include '../sql/sql.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['module_id']) && isset($_POST['file_type'])) {
        $module_id = intval($_POST['module_id']);
        $file_type = $_POST['file_type'];
        
        // Validate file_type against allowed columns
        $allowed_columns = [
            'ms1_handbook',
            'ms2_handbook',
            'manual_on_drills_and_ceremonies',
            'basic_raid_manual',
            'patrolling_manual',
            'arms_and_hand_signal',
            'patrol_base_manual',
            'iad_manual'
        ];

        if (!in_array($file_type, $allowed_columns)) {
            $_SESSION['error'] = "Invalid file type!";
            header("Location: add-training-modules.php");
            exit();
        }

        // First get the file information
        $sql = "SELECT " . $file_type . " FROM tbl_training_modules WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $module_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $file = $row[$file_type];
            
            // Delete the physical file if it exists
            if ($file && file_exists("../uploads/training-modules/" . $file)) {
                unlink("../uploads/training-modules/" . $file);
            }
            
            // Update the database to set this specific file to NULL
            $update_sql = "UPDATE tbl_training_modules SET " . $file_type . " = NULL WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $module_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['success'] = "File deleted successfully!";
            } else {
                $_SESSION['error'] = "Error deleting file from database: " . $conn->error;
            }
        } else {
            $_SESSION['error'] = "Training module not found!";
        }
    } else {
        $_SESSION['error'] = "Missing required information!";
    }
} else {
    $_SESSION['error'] = "Invalid request!";
}

header("Location: add-training-modules.php");
exit();
?> 