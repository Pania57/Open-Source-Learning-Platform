<?php

// Base configuration for Core PHP E-Learning project

// Update these for your local environment
define('BASE_URL', 'http://localhost/ler'); // adjust based on your setup

// Database credentials - change to match your MySQL settings
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'elearning_core');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// File uploads
define('UPLOAD_BASE_DIR', __DIR__ . '/uploads');
define('UPLOAD_NOTES_DIR', UPLOAD_BASE_DIR . '/notes');
define('UPLOAD_BASE_URL', BASE_URL . '/uploads');
define('UPLOAD_NOTES_URL', UPLOAD_BASE_URL . '/notes');

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


