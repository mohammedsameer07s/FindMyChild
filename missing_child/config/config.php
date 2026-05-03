<?php
// Global configuration file
// This file contains all application constants and settings

// ============================================
// Application Settings
// ============================================
define('APP_NAME', 'FindMyChild');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/missing_child');

// ============================================
// Database Settings
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default is empty
define('DB_NAME', 'missing_child_db');

// ============================================
// File Upload Settings
// ============================================
define('UPLOAD_DIR', __DIR__ . '/public/uploads');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ============================================
// Email Settings
// ============================================
define('FROM_EMAIL', 'noreply@missingchild.local');
define('FROM_NAME', 'FindMyChild');

// For production, use an actual SMTP service:
// define('SMTP_HOST', 'smtp.gmail.com');
// define('SMTP_PORT', 587);
// define('SMTP_USER', 'your-email@gmail.com');
// define('SMTP_PASS', 'your-password');

// ============================================
// Session Settings
// ============================================
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
define('SESSION_NAME', 'missing_child_session');

// ============================================
// Security Settings
// ============================================
define('PASSWORD_MIN_LENGTH', 6);
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('CSRF_TOKEN_LENGTH', 32);

// ============================================
// Pagination
// ============================================
define('ITEMS_PER_PAGE', 20);

// ============================================
// Error Handling
// ============================================
define('DEBUG_MODE', true); // Set to false in production
error_reporting(E_ALL);
ini_set('display_errors', DEBUG_MODE ? 1 : 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// ============================================
// Timezone
// ============================================
date_default_timezone_set('UTC');

// ============================================
// MIME Types
// ============================================
$MIME_TYPES = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp'
];

// ============================================
// User Roles
// ============================================
$USER_ROLES = [
    'public' => 'Public User',
    'volunteer' => 'Volunteer',
    'parent' => 'Parent/Guardian',
    'police' => 'Police',
    'admin' => 'Administrator'
];

// ============================================
// Case Status
// ============================================
$CASE_STATUS = [
    'Active' => 'Active',
    'Found' => 'Found',
    'Closed' => 'Closed'
];

// ============================================
// Sighting Status
// ============================================
$SIGHTING_STATUS = [
    'Pending' => 'Pending Review',
    'Verified' => 'Verified',
    'Rejected' => 'Rejected'
];

// ============================================
// Notification Types
// ============================================
$NOTIFICATION_TYPES = [
    'case_nearby' => 'New Case Nearby',
    'sighting_reported' => 'Sighting Reported',
    'case_found' => 'Case Found',
    'verification_pending' => 'Verification Pending'
];

// ============================================
// Helper Functions
// ============================================

/**
 * Get user role display name
 */
function getUserRoleName($role) {
    global $USER_ROLES;
    return $USER_ROLES[$role] ?? $role;
}

/**
 * Check if user has permission
 */
function hasPermission($userRole, $action) {
    $permissions = [
        'public' => ['view_cases', 'report_sighting'],
        'volunteer' => ['view_cases', 'report_sighting', 'report_case'],
        'parent' => ['view_cases', 'report_sighting', 'report_case', 'manage_own_cases'],
        'police' => ['view_cases', 'report_sighting', 'verify_cases', 'mark_found'],
        'admin' => ['*'] // Full access
    ];

    if ($permissions[$userRole][0] === '*') {
        return true;
    }

    return in_array($action, $permissions[$userRole] ?? []);
}

/**
 * Format file size
 */
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));

    return round($bytes, 2) . ' ' . $units[$pow];
}

/**
 * Sanitize output
 */
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Log an activity
 */
function logActivity($userId, $action, $details = []) {
    $logFile = __DIR__ . '/logs/activity.log';
    
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }

    $logEntry = json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'user_id' => $userId,
        'action' => $action,
        'details' => $details,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
    ]);

    file_put_contents($logFile, $logEntry . "\n", FILE_APPEND);
}

?>
