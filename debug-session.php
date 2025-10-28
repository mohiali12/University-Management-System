<?php
session_start();

header('Content-Type: application/json');

echo json_encode([
    'session_data' => $_SESSION,
    'logged_in' => $_SESSION['logged_in'] ?? 'not set',
    'user_type' => $_SESSION['user_type'] ?? 'not set',
    'role' => $_SESSION['role'] ?? 'not set',
    'session_id' => session_id()
]);
?>