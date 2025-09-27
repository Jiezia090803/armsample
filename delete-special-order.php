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
        
        // First get the file information
        $sql = "SELECT $file_type FROM tbl_special_orders WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $module_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $file = $row[$file_type];
            
            // Delete the physical file if it exists
            if ($file && file_exists("../uploads/special-orders/" . $file)) {
                unlink("../uploads/special-orders/" . $file);
            }
            
            // Update the database to set the file field to NULL
            $update_sql = "UPDATE tbl_special_orders SET $file_type = NULL WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $module_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['success'] = "File deleted successfully!";
            } else {
                $_SESSION['error'] = "Error deleting file: " . $conn->error;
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