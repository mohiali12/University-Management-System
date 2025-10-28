<?php
// Public Students API - for getting student list without authentication
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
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

// Get the action from GET parameters
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getStudents':
        getStudents($conn);
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

function getStudents($conn) {
    try {
        $sql = "SELECT id, full_name, student_id, email FROM users WHERE role = 'student' AND status = 'active' ORDER BY full_name";
        $result = $conn->query($sql);
        
        $students = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'students' => $students
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching students: ' . $e->getMessage()
        ]);
    }
}

$conn->close();
?>