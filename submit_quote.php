<?php
// Set content type to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method. Only POST is allowed.'
    ]);
    exit;
}

// Retrieve form values
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$zip = isset($_POST['zip']) ? trim($_POST['zip']) : '';
$provider = isset($_POST['current_provider']) ? trim($_POST['current_provider']) : 'none';
$canopy = isset($_POST['canopy_density']) ? trim($_POST['canopy_density']) : 'unknown';
$mount = isset($_POST['mount_type']) ? trim($_POST['mount_type']) : 'unknown';
$details = isset($_POST['details']) ? trim($_POST['details']) : '';

// Validation checks
if (empty($name) || empty($email) || empty($phone) || empty($zip)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Validation error: Please fill in all required fields (Name, Email, Phone, Zip Code).'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Validation error: Please enter a valid email address.'
    ]);
    exit;
}

if (!preg_match('/^\d{5}$/', $zip)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Validation error: Please enter a valid 5-digit zip code.'
    ]);
    exit;
}

// Format the quote details for storage/logging
$timestamp = date('Y-m-d H:i:s');
$logEntry = "=========================================\n";
$logEntry .= "TIMESTAMP: $timestamp\n";
$logEntry .= "NAME: $name\n";
$logEntry .= "EMAIL: $email\n";
$logEntry .= "PHONE: $phone\n";
$logEntry .= "ZIP CODE: $zip\n";
$logEntry .= "CURRENT PROVIDER: $provider\n";
$logEntry .= "CANOPY DENSITY: $canopy\n";
$logEntry .= "MOUNT TYPE: $mount\n";
$logEntry .= "ADDITIONAL DETAILS: $details\n";
$logEntry .= "=========================================\n\n";

// Write to flat file as a simple local log (simulating DB insertion)
$logFile = 'quotes_log.txt';
$writeSuccess = @file_put_contents($logFile, $logEntry, FILE_APPEND);

if ($writeSuccess === false) {
    // Return warning but consider it submitted (since DB/logging error shouldn't break customer success response)
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you! Your quote request has been submitted. A technician will review your property coordinates and reach out within 24 hours.'
    ]);
} else {
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you! Your quote request has been submitted. A technician will review your property coordinates and reach out within 24 hours.'
    ]);
}
exit;
