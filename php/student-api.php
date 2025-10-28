<?php
// Student Management API for Admin Dashboard
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || 
    ($_SESSION['account_type'] !== 'admin' && $_SESSION['role'] !== 'admin')) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit();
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
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'getStats':
        getStats($conn);
        break;
    case 'getStudents':
        getStudents($conn);
        break;
    case 'addStudent':
        addStudent($conn);
        break;
    case 'updateStudent':
        updateStudent($conn);
        break;
    case 'deleteStudent':
        deleteStudent($conn);
        break;
    case 'searchStudents':
        searchStudents($conn);
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

$conn->close();

function getStats($conn) {
    try {
        // Get total students
        $result = $conn->query("SELECT COUNT(*) as total FROM student_profiles");
        $totalStudents = $result->fetch_assoc()['total'];
        
        // Get total programs (distinct)
        $result = $conn->query("SELECT COUNT(DISTINCT program) as total FROM student_profiles");
        $totalPrograms = $result->fetch_assoc()['total'];
        
        // Get new students this month
        $result = $conn->query("SELECT COUNT(*) as total FROM student_profiles WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)");
        $newStudents = $result->fetch_assoc()['total'];
        
        // Get total fees
        $result = $conn->query("SELECT SUM(fee_amount) as total FROM fee_details");
        $totalFees = $result->fetch_assoc()['total'] ?? 0;
        
        echo json_encode([
            'success' => true,
            'data' => [
                'totalStudents' => $totalStudents,
                'totalPrograms' => $totalPrograms,
                'newStudents' => $newStudents,
                'totalFees' => number_format($totalFees, 0)
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching stats: ' . $e->getMessage()
        ]);
    }
}

function getStudents($conn) {
    try {
        $query = "SELECT sp.*, fd.fee_amount, fd.fee_status, fd.due_date 
                  FROM student_profiles sp 
                  LEFT JOIN fee_details fd ON sp.student_id = fd.student_id 
                  ORDER BY sp.created_at DESC";
        
        $result = $conn->query($query);
        $students = [];
        
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $students
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching students: ' . $e->getMessage()
        ]);
    }
}

function addStudent($conn) {
    try {
        // Get form data
        $studentName = trim($_POST['studentName'] ?? '');
        $registrationNumber = trim($_POST['registrationNumber'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $program = trim($_POST['program'] ?? '');
        $semester = intval($_POST['semester'] ?? 0);
        $feeAmount = floatval($_POST['feeAmount'] ?? 0);
        $feeStatus = trim($_POST['feeStatus'] ?? '');
        $admissionDate = $_POST['admissionDate'] ?? date('Y-m-d');
        $address = trim($_POST['address'] ?? '');
        
        // Validate required fields
        if (empty($studentName) || empty($registrationNumber) || empty($email) || 
            empty($program) || $semester <= 0 || $feeAmount <= 0 || empty($feeStatus)) {
            echo json_encode([
                'success' => false,
                'message' => 'All required fields must be filled'
            ]);
            return;
        }
        
        // Check if registration number already exists
        $stmt = $conn->prepare("SELECT id FROM student_profiles WHERE registration_number = ?");
        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Registration number already exists'
            ]);
            return;
        }
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM student_profiles WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Email already exists'
            ]);
            return;
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        // Insert student profile
        $stmt = $conn->prepare("INSERT INTO student_profiles (student_id, full_name, registration_number, email, phone, program, semester, admission_date, address, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssssss", $registrationNumber, $studentName, $registrationNumber, $email, $phone, $program, $semester, $admissionDate, $address);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to insert student profile');
        }
        
        $studentId = $conn->insert_id;
        
        // Insert fee details
        $dueDate = date('Y-m-d', strtotime('+30 days'));
        $stmt = $conn->prepare("INSERT INTO fee_details (student_id, fee_amount, fee_status, due_date, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("sdss", $registrationNumber, $feeAmount, $feeStatus, $dueDate);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to insert fee details');
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Student added successfully',
            'studentId' => $studentId
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error adding student: ' . $e->getMessage()
        ]);
    }
}

function updateStudent($conn) {
    try {
        $studentId = intval($_POST['studentId'] ?? 0);
        $studentName = trim($_POST['studentName'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $program = trim($_POST['program'] ?? '');
        $semester = intval($_POST['semester'] ?? 0);
        $feeAmount = floatval($_POST['feeAmount'] ?? 0);
        $feeStatus = trim($_POST['feeStatus'] ?? '');
        $address = trim($_POST['address'] ?? '');
        
        if ($studentId <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid student ID'
            ]);
            return;
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        // Update student profile
        $stmt = $conn->prepare("UPDATE student_profiles SET full_name = ?, email = ?, phone = ?, program = ?, semester = ?, address = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $studentName, $email, $phone, $program, $semester, $address, $studentId);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to update student profile');
        }
        
        // Update fee details
        $stmt = $conn->prepare("UPDATE fee_details SET fee_amount = ?, fee_status = ? WHERE student_id = (SELECT student_id FROM student_profiles WHERE id = ?)");
        $stmt->bind_param("dsi", $feeAmount, $feeStatus, $studentId);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to update fee details');
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Student updated successfully'
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error updating student: ' . $e->getMessage()
        ]);
    }
}

function deleteStudent($conn) {
    try {
        $studentId = intval($_POST['studentId'] ?? 0);
        
        if ($studentId <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid student ID'
            ]);
            return;
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        // Get student_id for fee deletion
        $stmt = $conn->prepare("SELECT student_id FROM student_profiles WHERE id = ?");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Student not found'
            ]);
            return;
        }
        
        $studentRecord = $result->fetch_assoc();
        $studentRegId = $studentRecord['student_id'];
        
        // Delete fee details first
        $stmt = $conn->prepare("DELETE FROM fee_details WHERE student_id = ?");
        $stmt->bind_param("s", $studentRegId);
        $stmt->execute();
        
        // Delete student profile
        $stmt = $conn->prepare("DELETE FROM student_profiles WHERE id = ?");
        $stmt->bind_param("i", $studentId);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to delete student');
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error deleting student: ' . $e->getMessage()
        ]);
    }
}

function searchStudents($conn) {
    try {
        $searchTerm = trim($_GET['search'] ?? '');
        
        if (empty($searchTerm)) {
            getStudents($conn);
            return;
        }
        
        $searchTerm = '%' . $searchTerm . '%';
        
        $query = "SELECT sp.*, fd.fee_amount, fd.fee_status, fd.due_date 
                  FROM student_profiles sp 
                  LEFT JOIN fee_details fd ON sp.student_id = fd.student_id 
                  WHERE sp.full_name LIKE ? OR sp.registration_number LIKE ? OR sp.program LIKE ? OR sp.email LIKE ?
                  ORDER BY sp.created_at DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $students
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error searching students: ' . $e->getMessage()
        ]);
    }
}
?>