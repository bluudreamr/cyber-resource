<?php
require_once __DIR__ . '/includes/config.php';

// Wipe all session data and issue a new session ID (prevents session fixation).
$_SESSION = [];
session_regenerate_id(true);
flash('success', 'You have been logged out.');
header('Location: index.php');
exit;
