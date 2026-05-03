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

$caseId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($caseId <= 0) {
    header('Location: /missing_child/admin/cases.php');
    exit;
}

$result = Admin::deleteCase($caseId);

if ($result['success']) {
    header('Location: /missing_child/admin/cases.php?success=' . urlencode($result['message']));
} else {
    header('Location: /missing_child/admin/cases.php?error=' . urlencode($result['error']));
}
exit;
?>