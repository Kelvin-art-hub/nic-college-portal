<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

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

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'No data received']);
    exit;
}

// File path for CSV
$csvFile = __DIR__ . '/../NIC_Users.csv';

// Prepare data
$timestamp = $input['timestamp'] ?? date('Y-m-d H:i:s');
$name = $input['name'] ?? '';
$email = $input['email'] ?? '';
$phone = $input['phone'] ?? '';
$stream = $input['stream'] ?? '';
$message = $input['message'] ?? '';

// Escape CSV data
function escapeCSV($str) {
    return '"' . str_replace('"', '""', $str) . '"';
}

// Prepare CSV row
$row = [
    $timestamp,
    $name,
    $email,
    $phone,
    $stream,
    $message
];

// Open file for appending
$fp = fopen($csvFile, 'a');

if (!$fp) {
    echo json_encode(['success' => false, 'error' => 'Cannot write to file']);
    exit;
}

// Check if file is empty (need header)
$fileSize = filesize($csvFile);
if ($fileSize == 0) {
    fputcsv($fp, ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message']);
}

// Write data row
fputcsv($fp, $row);
fclose($fp);

echo json_encode([
    'success' => true,
    'message' => 'Data saved to NIC_Users.csv successfully!',
    'file' => 'NIC_Users.csv',
    'timestamp' => $timestamp
]);
?>
