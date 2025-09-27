<?php
session_start();
include '../sql/sql.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['module_id']) && isset($_POST['file_type']) && isset($_FILES['new_file'])) {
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

        // Get the old file name to delete it
        $sql = "SELECT " . $file_type . " FROM tbl_training_modules WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $module_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $old_file = $row[$file_type];
            
            // Handle file upload
            $upload_path = "../uploads/training-modules/";
            $new_file = $_FILES['new_file'];
            $file_name = basename($new_file['name']);
            $target_path = $upload_path . $file_name;
            
            // Delete old file if it exists
            if ($old_file && file_exists($upload_path . $old_file)) {
                unlink($upload_path . $old_file);
            }
            
            // Upload new file
            if (move_uploaded_file($new_file['tmp_name'], $target_path)) {
                // Update database with new file name
                $update_sql = "UPDATE tbl_training_modules SET " . $file_type . " = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $file_name, $module_id);
                
                if ($update_stmt->execute()) {
                    $_SESSION['success'] = "File updated successfully!";
                } else {
                    $_SESSION['error'] = "Error updating file in database: " . $conn->error;
                }
            } else {
                $_SESSION['error'] = "Error uploading file!";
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