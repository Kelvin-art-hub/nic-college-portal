<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Get JSON data from request
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['name']) || !isset($data['phone']) || !isset($data['email'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Prepare data
$timestamp = date('Y-m-d H:i:s');
$name = sanitize($data['name']);
$email = sanitize($data['email']);
$phone = sanitize($data['phone']);
$stream = sanitize($data['stream'] ?? '');
$message = sanitize($data['message'] ?? '');

// CSV file path
$csv_file = 'user_inquiries.csv';

// Check if file exists, if not create with headers
if (!file_exists($csv_file)) {
    $headers = ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message'];
    $file = fopen($csv_file, 'w');
    fputcsv($file, $headers);
    fclose($file);
}

// Append user data
$file = fopen($csv_file, 'a');
$row = [$timestamp, $name, $email, $phone, $stream, $message];
fputcsv($file, $row);
fclose($file);

// Also create Excel-compatible version (CSV that opens in Excel)
$excel_file = 'user_inquiries_' . date('Y-m') . '.csv';
$file = fopen($excel_file, 'a');
if (filesize($excel_file) == 0) {
    $headers = ['Timestamp', 'Name', 'Email', 'Phone', 'Stream', 'Message'];
    fputcsv($file, $headers);
}
fputcsv($file, $row);
fclose($file);

// Send confirmation email (optional)
$to = $email;
$subject = "NIC - College Counselling Inquiry Received";
$message_body = "Dear $name,\n\nThank you for your inquiry. Our counsellors will contact you soon at $phone.\n\nBest regards,\nNEXTSTEP IN CAREER (NIC)";
$headers_email = "From: noreply@nic-admissions.com";

// Uncomment to enable email (requires mail server configured)
// mail($to, $subject, $message_body, $headers_email);

http_response_code(200);
echo json_encode([
    'success' => true, 
    'message' => 'Your inquiry has been saved successfully. We will contact you soon!'
]);

function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
?>
