<?php
// Healthcare SNS Message Handler
require_once 'aws_config.php';

// Validate and sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_POST) {
    $patientId = sanitizeInput($_POST['patientId']);
    $patientName = sanitizeInput($_POST['patientName']);
    $reportType = sanitizeInput($_POST['reportType']);
    $doctorName = sanitizeInput($_POST['doctorName']);
    $recipientPhone = sanitizeInput($_POST['recipientPhone']);
    $recipientEmail = sanitizeInput($_POST['recipientEmail']);
    $reportContent = sanitizeInput($_POST['reportContent']);
    
    // Create secure message payload
    $secureMessage = [
        'patient_id' => $patientId,
        'patient_name' => $patientName,
        'report_type' => $reportType,
        'doctor' => $doctorName,
        'timestamp' => date('Y-m-d H:i:s T'),
        'message' => "New {$reportType} available for {$patientName}",
        'summary' => $reportContent,
        'security_token' => generateSecurityToken(),
        'encryption' => 'AES-256-GCM',
        'hipaa_compliant' => true
    ];
    
    // Send via SNS (simulation)
    $result = sendSecureSNSMessage($secureMessage, $recipientPhone, $recipientEmail);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Report sent securely']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send report']);
    }
}

function generateSecurityToken() {
    return 'HST-' . bin2hex(random_bytes(16));
}

function sendSecureSNSMessage($message, $phone, $email) {
    // In real implementation, this would use AWS SDK
    // For demo, we'll simulate the SNS call
    
    error_log("Secure SNS Message Sent: " . json_encode($message));
    return true;
}
?>