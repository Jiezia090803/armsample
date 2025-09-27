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

// Fetch special orders data
$sql = "SELECT * FROM tbl_special_orders ORDER BY created_at DESC";
$result = $conn->query($sql);

$orders_data = array();
$file_mappings = [
    'letters_file' => 'Letters',
    'serial_numbers_file' => 'Serial Numbers',
    'certificates_template_file' => 'Certificates Template'
];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        foreach($file_mappings as $field_name => $display_name) {
            if (!empty($row[$field_name])) {
                $orders_data[] = array(
                    'name' => $display_name,
                    'file' => $row[$field_name],
                    'date' => date('M d, Y', strtotime($row['created_at'])),
                    'status' => ucfirst($row['status'])
                );
            }
        }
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
                margin: 2cm;
            }
            .header { 
                text-align: center; 
                margin-bottom: 20px; 
            }
            .logo {
                text-align: center;
                margin-bottom: 20px;
            }
            table { 
                width: 100%; 
                border-collapse: collapse; 
                margin-top: 20px; 
            }
            th, td { 
                border: 1px solid #000; 
                padding: 8px; 
                text-align: left; 
            }
            th { 
                background-color: #f1f1f1; 
            }
            .date { 
                text-align: right; 
                margin-bottom: 20px; 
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
            <h2>ARMAS Special Orders Report</h2>
        </div>
        <div class="date">Generated on: ' . date('F d, Y') . '</div>
        <table>
            <thead>
                <tr>
                    <th>Document Type</th>
                    <th>File Name</th>
                    <th>Upload Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';

    foreach($orders_data as $order) {
        $html .= '<tr>
            <td>'.htmlspecialchars($order['name']).'</td>
            <td>'.htmlspecialchars($order['file']).'</td>
            <td>'.htmlspecialchars($order['date']).'</td>
            <td>'.htmlspecialchars($order['status']).'</td>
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
    $dompdf->setPaper('A4', 'portrait');

    // Render PDF
    $dompdf->render();

    // Output PDF to browser
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="special_orders_report.pdf"');
    echo $dompdf->output();
    exit();
}
?> 