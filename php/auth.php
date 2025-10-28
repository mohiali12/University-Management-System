<?php
// Authentication handler for Iqra University Management System

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iqra_university";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit();
}

// Set charset
$conn->set_charset("utf8");

// Get the action from POST data
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'signup':
        handleSignup($conn);
        break;
    case 'login':
        handleLogin($conn);
        break;
    case 'adminLogin':
        handleAdminLogin($conn);
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

$conn->close();

function handleSignup($conn) {
    $fullName = trim($_POST['fullName'] ?? '');
    $studentId = trim($_POST['studentId'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $accountType = $_POST['accountType'] ?? 'user';
    $adminKey = trim($_POST['adminKey'] ?? '');
    
    // Validate input
    if (empty($fullName) || empty($email) || empty($password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Full name, email and password are required',
            'field' => 'email'
        ]);
        return;
    }
    
    // Validate student ID for non-admin accounts
    if ($accountType !== 'admin' && empty($studentId)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID is required',
            'field' => 'studentId'
        ]);
        return;
    }
    

    
    // Validate admin key for admin accounts
    if ($accountType === 'admin') {
        if (empty($adminKey) || $adminKey !== 'ADMIN2024SECRET') {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid admin secret key',
                'field' => 'adminKey'
            ]);
            return;
        }
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email format',
            'field' => 'email'
        ]);
        return;
    }
    
    // Validate password length
    if (strlen($password) < 8) {
        echo json_encode([
            'success' => false,
            'message' => 'Password must be at least 8 characters long',
            'field' => 'password'
        ]);
        return;
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email already registered',
            'field' => 'email'
        ]);
        return;
    }
    
    // Check if student ID already exists (for non-admin accounts)
    if ($accountType !== 'admin') {
        $stmt = $conn->prepare("SELECT id FROM users WHERE student_id = ?");
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'ID already exists',
                'field' => 'studentId'
            ]);
            $stmt->close();
            return;
        }
        $stmt->close();
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user with account type
    if ($accountType === 'admin') {
        // For admin accounts, use email as identifier and set role
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, 'admin', NOW())");
        $stmt->bind_param("sss", $fullName, $email, $hashedPassword);
    } else {
        // For regular user accounts
        $stmt = $conn->prepare("INSERT INTO users (full_name, student_id, email, password, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $fullName, $studentId, $email, $hashedPassword);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create account. Please try again.',
            'field' => 'email'
        ]);
    }
    
    $stmt->close();
}

function handleLogin($conn) {
    $identifier = trim($_POST['studentId'] ?? ''); // Can be student ID or email
    $password = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($identifier) || empty($password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Login credentials are required',
            'field' => 'password'
        ]);
        return;
    }
    
    // Check if identifier is email or student ID
    $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL);
    
    // Get user from database
    if ($isEmail) {
        $stmt = $conn->prepare("SELECT id, full_name, student_id, email, password, role, created_at FROM users WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, student_id, email, password, role, created_at FROM users WHERE student_id = ?");
    }
    
    $stmt->bind_param("s", $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => $isEmail ? 'Email not found' : 'ID not found',
            'field' => 'studentId'
        ]);
        $stmt->close();
        return;
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Incorrect password',
            'field' => 'password'
        ]);
        return;
    }
    
    // Start session and store user data
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['student_id'] = $user['student_id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['logged_in'] = true;
    
    // Update last login
    $stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $stmt->close();
    
    // Determine redirect URL based on role
    $redirectUrl = 'dashboard.php';
    if ($user['role'] === 'admin') {
        $redirectUrl = 'admin-dashboard.php';
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirectUrl' => $redirectUrl,
        'user' => [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'student_id' => $user['student_id'],
            'email' => $user['email'],
            'role' => $user['role']
        ]
    ]);
}

// Function to handle admin login
function handleAdminLogin($conn) {
    $adminId = $_POST['adminId'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($adminId) || empty($password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Admin ID and password are required'
        ]);
        return;
    }
    
    // Check if admin exists and verify password
    $stmt = $conn->prepare("SELECT id, student_id, email, password, full_name, role FROM users WHERE student_id = ? AND role = 'admin'");
    $stmt->bind_param("s", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid admin credentials'
        ]);
        $stmt->close();
        return;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    // Verify password
    if (!password_verify($password, $admin['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid admin credentials'
        ]);
        return;
    }
    
    // Start session and store admin data
    session_start();
    $_SESSION['logged_in'] = true;
    $_SESSION['user_type'] = 'admin';
    $_SESSION['role'] = 'admin';
    $_SESSION['account_type'] = 'admin';
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['admin_id'] = $admin['student_id'];
    $_SESSION['email'] = $admin['email'];
    $_SESSION['name'] = $admin['full_name'];
    $_SESSION['full_name'] = $admin['full_name'];
    
    // Update last login
    $stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->bind_param("i", $admin['id']);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Admin login successful',
        'redirectUrl' => 'admin-dashboard.php',
        'admin' => [
            'id' => $admin['id'],
            'admin_id' => $admin['student_id'],
            'email' => $admin['email'],
            'name' => $admin['full_name']
        ]
    ]);
}

// Function to check if user is logged in (for other pages)
function checkAuth() {
    session_start();
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        echo json_encode([
            'success' => false,
            'message' => 'Not authenticated'
        ]);
        exit();
    }
    return $_SESSION;
}

// Function to logout
function handleLogout() {
    session_start();
    session_destroy();
    echo json_encode([
        'success' => true,
        'message' => 'Logged out successfully'
    ]);
}
?>