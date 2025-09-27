<?php
session_start();
include '../sql/sql.php';
require '../dompdf/autoload.inc.php';

// Reference the Dompdf namespace
use Dompdf\Dompdf;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get export type from URL
$export_type = isset($_GET['type']) ? $_GET['type'] : 'pdf';

// Fetch student data with all fields
$sql = "SELECT * FROM tbl_enrollment ORDER BY created_at DESC";
$result = $conn->query($sql);

$students_data = array();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format full name properly
        $full_name = trim($row['fname'] . ' ' .
            ($row['mname'] ? $row['mname'] . ' ' : '') .
            $row['lname'] .
            ($row['suffix'] ? ' ' . $row['suffix'] : ''));

        // Store all fields
        $students_data[] = array(
            'id' => 'CDT' . str_pad($row['id'], 4, '0', STR_PAD_LEFT),
            'academic_year' => $row['academic_year'],
            'fname' => $row['fname'],
            'mname' => $row['mname'],
            'lname' => $row['lname'],
            'suffix' => $row['suffix'],
            'full_name' => $full_name,
            'sex' => $row['sex'],
            'date_of_birth' => date('M d, Y', strtotime($row['date_of_birth'])),
            'age' => $row['age'],
            'course' => $row['course'],
            'military_science' => $row['military_science'] ?: 'N/A',
            'status' => $row['status'],
            'contact' => $row['contact_number'],
            'email' => $row['email'],
            'address' => $row['address'],
            'profile_image' => $row['profile_image'],
            'created_at' => date('M d, Y', strtotime($row['created_at']))
        );
    }
}

if ($export_type === 'pdf') {
    // Initialize dompdf
    $dompdf = new Dompdf();

    // Prepare HTML content
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <style>
            body { 
                font-family: DejaVu Sans, Arial, sans-serif;
                margin: 1cm 1.5cm;
                font-size: 10px;
            }
            .header { 
                text-align: center; 
                margin-bottom: 15px; 
            }
            .header h2 {
                margin: 0;
                padding: 10px 0;
                font-size: 18px;
            }
            table { 
                width: 100%; 
                border-collapse: collapse; 
                margin-top: 15px;
            }
            th, td { 
                border: 1px solid #000; 
                padding: 5px; 
                text-align: left; 
                vertical-align: top;
            }
            th { 
                background-color: #f1f1f1; 
                font-weight: bold;
                font-size: 11px;
            }
            .date { 
                text-align: right; 
                margin-bottom: 15px;
                font-size: 11px;
            }
            .student-info {
                margin-bottom: 3px;
            }
            .section-title {
                font-weight: bold;
                margin-bottom: 2px;
                color: #444;
            }
            .col-id {
                width: 8%;
            }
            .col-personal {
                width: 25%;
            }
            .col-academic {
                width: 20%;
            }
            .col-contact {
                width: 25%;
            }
            .col-status {
                width: 7%;
            }
            .col-date {
                width: 15%;
            }
            .status-active {
                color: #1f8f2e;
                font-weight: bold;
            }
            .status-inactive {
                color: #dc2626;
                font-weight: bold;
            }
            @media print {
                .no-print {
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h2>ARMAS Student Enrollment Report</h2>
        </div>
        <div class="date">Generated on: ' . date('F d, Y') . '</div>

        <table>
            <thead>
                <tr>
                    <th class="col-id">Student ID</th>
                    <th class="col-personal">Personal Information</th>
                    <th class="col-academic">Academic Information</th>
                    <th class="col-contact">Contact Information</th>
                    <th class="col-status">Status</th>
                    <th class="col-date">Enrollment Date</th>
                </tr>
            </thead>
            <tbody>';

    foreach ($students_data as $student) {
        $status_class = $student['status'] === 'Active' ? 'status-active' : 'status-inactive';
        $html .= '<tr>
            <td>' . htmlspecialchars($student['id']) . '</td>
            <td>
                <div class="section-title">Full Name:</div>
                <div class="student-info">' . htmlspecialchars($student['full_name']) . '</div>
                <div class="section-title">Name Components:</div>
                <div class="student-info">First Name: ' . htmlspecialchars($student['fname']) . '</div>
                <div class="student-info">Middle Name: ' . htmlspecialchars($student['mname']) . '</div>
                <div class="student-info">Last Name: ' . htmlspecialchars($student['lname']) . '</div>
                <div class="student-info">Suffix: ' . htmlspecialchars($student['suffix']) . '</div>
                <div class="section-title">Other Details:</div>
                <div class="student-info">Sex: ' . htmlspecialchars($student['sex']) . '</div>
                <div class="student-info">Date of Birth: ' . htmlspecialchars($student['date_of_birth']) . '</div>
                <div class="student-info">Age: ' . htmlspecialchars($student['age']) . '</div>
            </td>
            <td>
            <div class="section-title">Academic Year:</div>
                <div class="student-info">' . htmlspecialchars($student['academic_year']) . '</div>
                <div class="section-title">Course:</div>
                <div class="student-info">' . htmlspecialchars($student['course']) . '</div>
                <div class="section-title">Military Science:</div>
                <div class="student-info">' . htmlspecialchars($student['military_science']) . '</div>
            </td>
            <td>
                <div class="section-title">Address:</div>
                <div class="student-info">' . htmlspecialchars($student['address']) . '</div>
                <div class="section-title">Contact Details:</div>
                <div class="student-info">Email: ' . htmlspecialchars($student['email']) . '</div>
                <div class="student-info">Phone: ' . htmlspecialchars($student['contact']) . '</div>
            </td>
            <td class="' . $status_class . '">' . htmlspecialchars($student['status']) . '</td>
            <td>' . htmlspecialchars($student['created_at']) . '</td>
        </tr>';
    }

    $html .= '</tbody></table>
        <div class="no-print">
            <br>
        </div>
    </body>
    </html>';

    // Load HTML content
    $dompdf->loadHtml($html);

    // Set paper size and orientation
    $dompdf->setPaper('A4', 'landscape');

    // Render PDF
    $dompdf->render();

    // Output PDF to browser
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="student_enrollment_report.pdf"');
    echo $dompdf->output();
    exit();
}
?>