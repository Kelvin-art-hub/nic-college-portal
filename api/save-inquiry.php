<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate
if (!isset($data['name']) || !isset($data['email']) || !isset($data['phone'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Sanitize
$name = htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($data['phone'], ENT_QUOTES, 'UTF-8');
$stream = htmlspecialchars($data['stream'] ?? '', ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($data['message'] ?? '', ENT_QUOTES, 'UTF-8');
$timestamp = date('Y-m-d H:i:s');

// Directory for storing inquiries
$dir = __DIR__ . '/../inquiries';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

// File name with current date
$filename = $dir . '/inquiries_' . date('Y-m-d') . '.csv';

// Check if file exists, if not create with headers
if (!file_exists($filename)) {
    $file = fopen($filename, 'w');
    fputcsv($file, ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message']);
    fclose($file);
}

// Append data to CSV
$file = fopen($filename, 'a');
$row = [$timestamp, $name, $email, $phone, $stream, $message];
fputcsv($file, $row);
fclose($file);

// Also create a master file with all data
$master_file = $dir . '/all_inquiries.csv';
if (!file_exists($master_file)) {
    $file = fopen($master_file, 'w');
    fputcsv($file, ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message']);
    fclose($file);
}

$file = fopen($master_file, 'a');
fputcsv($file, $row);
fclose($file);

// Success response
echo json_encode([
    'success' => true, 
    'message' => 'Your inquiry has been saved successfully. We will contact you soon!'
]);
?>
