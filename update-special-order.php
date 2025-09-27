<?php
session_start();
include '../sql/sql.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['module_id']) && isset($_POST['file_type'])) {
        $module_id = intval($_POST['module_id']);
        $file_type = $_POST['file_type'];
        
        // Validate file type
        $allowed_file_types = ['letters_file', 'serial_numbers_file', 'certificates_template_file'];
        if (!in_array($file_type, $allowed_file_types)) {
            $_SESSION['error'] = "Invalid file type!";
            header("Location: add-special-orders.php");
            exit();
        }

        // Get the old file information
        $sql = "SELECT $file_type FROM tbl_special_orders WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $module_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $old_file = $row[$file_type];
            
            // Handle file upload if new file is provided
            if (isset($_FILES['new_file']) && $_FILES['new_file']['error'] == 0) {
                $upload_path = "../uploads/special-orders/";
                
                // Create directory if it doesn't exist
                if (!file_exists($upload_path)) {
                    mkdir($upload_path, 0777, true);
                }

                $new_file = $_FILES['new_file'];
                $file_name = basename($new_file['name']);
                $target_path = $upload_path . $file_name;
                
                // Delete old file if it exists
                if ($old_file && file_exists($upload_path . $old_file)) {
                    unlink($upload_path . $old_file);
                }
                
                // Upload new file
                if (!move_uploaded_file($new_file['tmp_name'], $target_path)) {
                    $_SESSION['error'] = "Error uploading file!";
                    header("Location: add-special-orders.php");
                    exit();
                }
                
                // Update database with new file name
                $update_sql = "UPDATE tbl_special_orders SET $file_type = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $file_name, $module_id);
                
                if ($update_stmt->execute()) {
                    $_SESSION['success'] = "File updated successfully!";
                } else {
                    $_SESSION['error'] = "Error updating file in database: " . $conn->error;
                }
            } else {
                $_SESSION['error'] = "No file uploaded or invalid file!";
            }
        } else {
            $_SESSION['error'] = "Special order not found!";
        }
    } else {
        $_SESSION['error'] = "Missing required information!";
    }
} else {
    $_SESSION['error'] = "Invalid request!";
}

header("Location: add-special-orders.php");
exit();
?> 