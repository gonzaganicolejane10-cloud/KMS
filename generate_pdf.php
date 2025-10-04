<?php
require_once 'tcpdf/tcpdf.php'; // Include TCPDF

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch filtered data

$sql = "SELECT * FROM resident_data WHERE 1=1";
// Add zone filter
if (isset($_GET['zone']) && $_GET['zone'] != "") {
    $zone = $conn->real_escape_string($_GET['zone']);
    $sql .= " AND zone = '$zone'";
}

if (isset($_GET['gender']) && $_GET['gender'] != "") {
    $gender = $conn->real_escape_string($_GET['gender']);
    $sql .= " AND gender = '$gender'";
}
if (isset($_GET['civilStatus']) && $_GET['civilStatus'] != "") {
    $civilStatus = $conn->real_escape_string($_GET['civilStatus']);
    $sql .= " AND civilStatus = '$civilStatus'";
}
if (isset($_GET['ageFrom']) && isset($_GET['ageTo'])) {
    $ageFrom = intval($_GET['ageFrom']);
    $ageTo = intval($_GET['ageTo']);
    $sql .= " AND age BETWEEN $ageFrom AND $ageTo";
}
$result = $conn->query($sql);

// Create PDF in landscape with Legal size
$pdf = new TCPDF('L', PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Barangay ProfilePlus');
$pdf->SetTitle('Generated Report');
$pdf->SetHeaderData('', 0, 'Barangay ProfilePlus', 'Generated Resident Report');

// Set margins
$pdf->SetMargins(30, 15, 5);
$pdf->SetAutoPageBreak(TRUE, 20);

// Set font to Times New Roman, size 6
$pdf->SetFont('times', '', 5);

// Add page
$pdf->AddPage();

// Initialize HTML content
$html = '<h1>Resident Report</h1>';

// Check if there are results
if ($result->num_rows > 0) {
    // Create table with column headers
    $html .= '<table border="1" cellpadding="2" cellspacing="0" width="100%">';

    // Table Header (for column names)
    $html .= '<thead><tr style="background-color: #f4f4f4; font-weight: bold;">';
    foreach ($result->fetch_fields() as $field) {
        // Safely handle null values for column names
        $fieldName = $field->name ?? '';
        $html .= '<th style="text-align:center; padding: 4px; font-size: 6px;">' . htmlspecialchars($fieldName) . '</th>';
    }
    $html .= '</tr></thead>';

    // Add table rows with resident data
    $html .= '<tbody>';
    $rowIndex = 0;
    while ($row = $result->fetch_assoc()) {
        // Add alternating row colors for readability
        $rowStyle = ($rowIndex % 2 == 0) ? 'background-color: #f9f9f9;' : 'background-color: #ffffff;';
        $html .= '<tr style="' . $rowStyle . '">';
        foreach ($row as $value) {
            // Replace null values with empty string before applying htmlspecialchars()
            $value = $value ?? '';  // Replace null with empty string
            $html .= '<td style="text-align:center; padding: 4px; font-size: 6px;">' . htmlspecialchars($value) . '</td>';
        }
        $html .= '</tr>';
        $rowIndex++;
    }
    $html .= '</tbody>';

    $html .= '</table>';
} else {
    $html .= '<p>No records found.</p>';
}

// Output HTML to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Output PDF
$pdf->Output('resident_report.pdf', 'I');

$conn->close();
?>
