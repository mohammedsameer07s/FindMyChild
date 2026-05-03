<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Auth.php';

Auth::logout();
header('Location: /missing_child/public/index.php');
exit;
