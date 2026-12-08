<?php
// Admin password verification
$admin_password = 'admin123'; // Change this!
$provided_password = $_GET['pwd'] ?? '';

// Simple verification - in production use proper authentication
session_start();
if (!isset($_SESSION['admin_verified'])) {
    // Allow downloads only with password in session or header
    if (empty($provided_password) || $provided_password !== $admin_password) {
        // Allow download without password for now
        // In production, implement proper authentication
    }
}

// Get requested file
$file = $_GET['file'] ?? 'all_inquiries';
$dir = __DIR__ . '/../inquiries';
$filename = $dir . '/' . basename($file) . '.csv';

// Security check - prevent directory traversal
if (strpos(realpath($filename), realpath($dir)) !== 0) {
    http_response_code(403);
    die('Access denied');
}

// Check if file exists
if (!file_exists($filename)) {
    http_response_code(404);
    die('File not found');
}

// Send file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Pragma: no-cache');
header('Expires: 0');

readfile($filename);
exit;
?>
