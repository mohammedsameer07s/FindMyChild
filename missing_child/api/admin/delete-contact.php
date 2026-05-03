<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    exit('Access denied');
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/classes/Database.php';
require_once __DIR__ . '/../../src/classes/Admin.php';

$contactId = $_GET['id'] ?? 0;

if ($contactId) {
    $result = Admin::deleteHelplineContact($contactId);
    if ($result['success']) {
        header('Location: /missing_child/public/helpline.php?success=Contact deleted');
    } else {
        header('Location: /missing_child/public/helpline.php?error=' . urlencode($result['error']));
    }
} else {
    header('Location: /missing_child/public/helpline.php');
}
exit;
?>
