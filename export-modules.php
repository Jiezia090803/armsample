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

// Fetch training modules data
$sql = "SELECT * FROM tbl_training_modules ORDER BY created_at DESC";
$result = $conn->query($sql);

$modules_data = array();
$file_mappings = [
    'ms1_handbook' => 'MS1 Handbook',
    'ms2_handbook' => 'MS2 Handbook',
    'manual_on_drills_and_ceremonies' => 'Manual on Drills and Ceremonies',
    'basic_raid_manual' => 'Basic Raid Manual',
    'patrolling_manual' => 'Patrolling Manual',
    'arms_and_hand_signal' => 'Arms and Hand Signal',
    'patrol_base_manual' => 'Patrol Base Manual',
    'iad_manual' => 'IAD Manual'
];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        foreach($file_mappings as $field_name => $display_name) {
            if (!empty($row[$field_name])) {
                $modules_data[] = array(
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
            <h2>ARMAS Training Modules Report</h2>
        </div>
        <div class="date">Generated on: ' . date('F d, Y') . '</div>
        <table>
            <thead>
                <tr>
                    <th>Module Name</th>
                    <th>File Name</th>
                    <th>Upload Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';

    foreach($modules_data as $module) {
        $html .= '<tr>
            <td>'.htmlspecialchars($module['name']).'</td>
            <td>'.htmlspecialchars($module['file']).'</td>
            <td>'.htmlspecialchars($module['date']).'</td>
            <td>'.htmlspecialchars($module['status']).'</td>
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
    header('Content-Disposition: inline; filename="training_modules_report.pdf"');
    echo $dompdf->output();
    exit();

} else if ($export_type === 'excel') {
    // Create new Spreadsheet object
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set document properties
    $spreadsheet->getProperties()
        ->setCreator('ARMAS')
        ->setLastModifiedBy('ARMAS Admin')
        ->setTitle('Training Modules Report')
        ->setSubject('Training Modules Report')
        ->setDescription('Training Modules Report generated from ARMAS')
        ->setKeywords('training modules report')
        ->setCategory('Report');

    // Set header row
    $sheet->setCellValue('A1', 'Module Name');
    $sheet->setCellValue('B1', 'File Name');
    $sheet->setCellValue('C1', 'Upload Date');
    $sheet->setCellValue('D1', 'Status');

    // Style the header row
    $sheet->getStyle('A1:D1')->getFont()->setBold(true);
    $sheet->getStyle('A1:D1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('f1f1f1');

    // Add data
    $row = 2;
    foreach($modules_data as $module) {
        $sheet->setCellValue('A'.$row, $module['name']);
        $sheet->setCellValue('B'.$row, $module['file']);
        $sheet->setCellValue('C'.$row, $module['date']);
        $sheet->setCellValue('D'.$row, $module['status']);
        $row++;
    }

    // Auto-size columns
    foreach(range('A','D') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Create Excel file
    $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    
    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="training_modules_report.xlsx"');
    header('Cache-Control: max-age=0');

    // Save file to PHP output
    $writer->save('php://output');
}
?> 