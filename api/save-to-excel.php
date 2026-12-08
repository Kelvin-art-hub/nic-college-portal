<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Allow cross-origin requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'POST required']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'No data received']);
    exit;
}

// Excel file path
$excelFile = __DIR__ . '/../NIC_Users.csv';

// Prepare CSV row
$row = [
    $data['timestamp'] ?? date('Y-m-d H:i:s'),
    $data['name'] ?? '',
    $data['email'] ?? '',
    $data['phone'] ?? '',
    $data['stream'] ?? '',
    $data['message'] ?? ''
];

// Add header if file doesn't exist
$fileExists = file_exists($excelFile);

// Open file for appending
$fp = fopen($excelFile, 'a');

if (!$fp) {
    echo json_encode(['success' => false, 'error' => 'Cannot write to file']);
    exit;
}

// Write header if new file
if (!$fileExists) {
    fputcsv($fp, ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message']);
}

// Write data row
fputcsv($fp, $row);
fclose($fp);

echo json_encode([
    'success' => true,
    'message' => 'Data saved to Excel',
    'file' => 'NIC_Users.csv',
    'timestamp' => $row[0]
]);
?>
