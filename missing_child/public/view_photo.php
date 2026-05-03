<?php

require_once __DIR__ . '/../src/classes/Auth.php';
require_once __DIR__ . '/../src/classes/Database.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Validate photo ID from GET parameter
$photoId = $_GET['id'] ?? null;
if (!$photoId || !is_numeric($photoId)) {
    http_response_code(400);
    die('Invalid photo ID');
}

// Check user permissions
if (!Auth::canViewPhotos()) {
    http_response_code(403);
    die('Access denied: Please log in to view photos');
}

// Fetch photo from database
$photo = Database::selectOne("SELECT file_path, mime_type FROM photos WHERE id = ?", "i", [$photoId]);
if (!$photo) {
    http_response_code(404);
    die('Photo not found');
}

// Serve the file
$filePath = __DIR__ . '/../uploads/photos/' . $photo['file_path'];
if (file_exists($filePath)) {
    header('Content-Type: ' . $photo['mime_type']);
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
} else {
    http_response_code(404);
    die('File not found on server');
}
?>