<?php
session_start();
include '../sql/sql.php';

// Handle profile image upload
function handleFileUpload($file, $old_image = null)
{
    $target_dir = "../uploads/profile-images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return $old_image;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $new_name = uniqid("profile_", true) . "." . $ext;
    $target_file = $target_dir . $new_name;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        if ($old_image && file_exists($target_dir . $old_image)) {
            unlink($target_dir . $old_image);
        }
        return $new_name;
    }
    return false;
}

$response = ["success" => false, "message" => "Invalid request"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';

    try {
        // 🗑️ DELETE
        if ($action === "delete") {
            $student_id = intval($_POST['student_id']);

            $stmt = $conn->prepare("SELECT profile_image FROM tbl_enrollment WHERE id=?");
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();

            $stmt = $conn->prepare("DELETE FROM tbl_enrollment WHERE id=?");
            $stmt->bind_param("i", $student_id);

            if ($stmt->execute()) {
                if ($student && $student['profile_image']) {
                    $path = "../uploads/profile-images/" . $student['profile_image'];
                    if (file_exists($path))
                        unlink($path);
                }
                $response = ["success" => true, "message" => "Student deleted successfully"];
            } else {
                throw new Exception($conn->error);
            }
        }

        // 📌 Common fields for ADD/UPDATE
        else {
            $academic_year = $_POST['academic_year'];
            $fname = $_POST['fname'];
            $mname = $_POST['mname'];
            $lname = $_POST['lname'];
            $suffix = $_POST['suffix'];
            $sex = $_POST['sex'];
            $date_of_birth = $_POST['date_of_birth'];
            $military_science = $_POST['military_science'];
            $course = $_POST['course'];
            $contact_number = $_POST['contact_number'];
            $email = $_POST['email'];
            $age = $_POST['age'];
            $address = $_POST['address'];
            $status = $_POST['status'];
        }

        // ✏️ UPDATE
        if ($action === "update") {
            $student_id = intval($_POST['student_id']);

            $stmt = $conn->prepare("SELECT profile_image FROM tbl_enrollment WHERE id=?");
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $current = $result->fetch_assoc();

            $profile_image = handleFileUpload($_FILES['profile_image'], $current['profile_image']);
            if ($profile_image === false)
                throw new Exception("File upload failed");

            if ($profile_image !== $current['profile_image']) {
                $sql = "UPDATE tbl_enrollment SET academic_year=?, fname=?, mname=?, lname=?, suffix=?, sex=?, 
                        date_of_birth=?, military_science=?, course=?, contact_number=?, email=?, age=?, address=?, 
                        status=?, profile_image=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "sssssssssssssssi",
                    $academic_year,
                    $fname,
                    $mname,
                    $lname,
                    $suffix,
                    $sex,
                    $date_of_birth,
                    $military_science,
                    $course,
                    $contact_number,
                    $email,
                    $age,
                    $address,
                    $status,
                    $profile_image,
                    $student_id
                );
            } else {
                $sql = "UPDATE tbl_enrollment SET academic_year=?, fname=?, mname=?, lname=?, suffix=?, sex=?, 
                        date_of_birth=?, military_science=?, course=?, contact_number=?, email=?, age=?, address=?, 
                        status=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssssssssssssssi",
                    $academic_year,
                    $fname,
                    $mname,
                    $lname,
                    $suffix,
                    $sex,
                    $date_of_birth,
                    $military_science,
                    $course,
                    $contact_number,
                    $email,
                    $age,
                    $address,
                    $status,
                    $student_id
                );
            }

            if ($stmt->execute()) {
                $response = ["success" => true, "message" => "Student updated successfully"];
            } else {
                throw new Exception($stmt->error);
            }
        }

        // ➕ ADD
        elseif ($action === "add") {
            $profile_image = handleFileUpload($_FILES['profile_image']);
            if ($profile_image === false)
                throw new Exception("File upload failed");

            $sql = "INSERT INTO tbl_enrollment 
                    (academic_year, fname, mname, lname, suffix, sex, date_of_birth, military_science, course,
                     contact_number, email, age, address, status, profile_image, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "sssssssssssssss",
                $academic_year,
                $fname,
                $mname,
                $lname,
                $suffix,
                $sex,
                $date_of_birth,
                $military_science,
                $course,
                $contact_number,
                $email,
                $age,
                $address,
                $status,
                $profile_image
            );

            if ($stmt->execute()) {
                $response = ["success" => true, "message" => "Student enrolled successfully"];
            } else {
                throw new Exception($stmt->error);
            }
        }

    } catch (Exception $e) {
        $response = ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}

echo json_encode($response);
exit;
