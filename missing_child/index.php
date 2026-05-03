<?php
// index.php - Main entry point for the application
// This file initializes the session and redirects to the homepage

session_start();

// Include configuration
require_once __DIR__ . '/config/config.php';

// Redirect to public index
header('Location: /missing_child/public/index.php');
exit;
?>
