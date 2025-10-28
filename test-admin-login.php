<?php
session_start();

// Simulate admin login
$_SESSION['logged_in'] = true;
$_SESSION['user_type'] = 'admin';
$_SESSION['role'] = 'admin';
$_SESSION['account_type'] = 'admin';
$_SESSION['user_id'] = 1;
$_SESSION['admin_id'] = 'ADMIN-001';
$_SESSION['email'] = 'admin@iqrauniversity.edu.pk';
$_SESSION['name'] = 'Admin User';
$_SESSION['full_name'] = 'Admin User';

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'Admin session created',
    'session_data' => $_SESSION
]);
?>