<?php
// Performance API for student performance management operations
session_start();

// Set headers first before any output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Check if admin is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || 
    ((!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') && 
     (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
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

// Get the action from GET or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'getStudents':
        getStudents($conn);
        break;
    case 'getStudentPerformance':
        getStudentPerformance($conn);
        break;
    case 'addPerformance':
        addPerformance($conn);
        break;
    case 'updatePerformance':
        updatePerformance($conn);
        break;
    case 'deletePerformance':
        deletePerformance($conn);
        break;
    case 'getPerformanceStats':
        getPerformanceStats($conn);
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

$conn->close();

// Get all students for dropdown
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

// Get student performance data
function getStudentPerformance($conn) {
    try {
        $student_id = $_GET['student_id'] ?? '';
        
        $sql = "SELECT sp.*, u.full_name, u.student_id as student_number 
                FROM student_performance sp 
                JOIN users u ON sp.student_id = u.id";
        
        if ($student_id) {
            $sql .= " WHERE sp.student_id = ?";
        }
        
        $sql .= " ORDER BY sp.semester DESC";
        
        if ($student_id) {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query($sql);
        }
        
        $performance = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $performance[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'performance' => $performance
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching performance data: ' . $e->getMessage()
        ]);
    }
}

// Add new performance record
function addPerformance($conn) {
    try {
        $student_id = $_POST['student_id'] ?? '';
        $semester = $_POST['semester'] ?? '';
        $gpa = $_POST['gpa'] ?? null;
        $cgpa = $_POST['cgpa'] ?? null;
        $percentage = $_POST['percentage'] ?? null;
        $created_by = $_SESSION['user_id'] ?? $_SESSION['id'];
        
        // Validate required fields
        if (empty($student_id) || empty($semester)) {
            echo json_encode([
                'success' => false,
                'message' => 'Student ID and semester are required'
            ]);
            return;
        }
        
        // Verify student exists and is active using student_id (not database id)
        $student_check_sql = "SELECT id FROM users WHERE student_id = ? AND role = 'student' AND status = 'active'";
        $stmt = $conn->prepare($student_check_sql);
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Student not found or inactive. Please check the student ID and try again.'
            ]);
            return;
        }
        
        // Get the database ID for the student
        $student_row = $result->fetch_assoc();
        $student_db_id = $student_row['id'];
        
        // Validate numeric ranges
        $validation_errors = [];
        
        if (!empty($gpa) && ($gpa < 0 || $gpa > 4)) {
            $validation_errors[] = 'GPA must be between 0.00 and 4.00';
        }
        
        if (!empty($cgpa) && ($cgpa < 0 || $cgpa > 4)) {
            $validation_errors[] = 'CGPA must be between 0.00 and 4.00';
        }
        
        if (!empty($percentage) && ($percentage < 0 || $percentage > 100)) {
            $validation_errors[] = 'Percentage must be between 0 and 100';
        }
        
        if (!empty($validation_errors)) {
            echo json_encode([
                'success' => false,
                'message' => implode(', ', $validation_errors)
            ]);
            return;
        }
        
        // Allow multiple performance records for the same student and semester
        
        $sql = "INSERT INTO student_performance (student_id, semester, gpa, cgpa, percentage, created_by) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isdddi", $student_db_id, $semester, $gpa, $cgpa, $percentage, $created_by);
        
        if ($stmt->execute()) {
            // Return the inserted data along with student_id for display
            echo json_encode([
                'success' => true,
                'message' => 'Performance record added successfully',
                'id' => $conn->insert_id,
                'data' => [
                    'student_id' => $student_id,
                    'semester' => $semester,
                    'gpa' => $gpa,
                    'cgpa' => $cgpa,
                    'percentage' => $percentage
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error adding performance record: ' . $stmt->error
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error adding performance record: ' . $e->getMessage()
        ]);
    }
}

// Update performance record
function updatePerformance($conn) {
    try {
        $id = $_POST['id'] ?? '';
        $gpa = $_POST['gpa'] ?? null;
        $cgpa = $_POST['cgpa'] ?? null;
        $percentage = $_POST['percentage'] ?? null;
        $updated_by = $_SESSION['user_id'] ?? $_SESSION['id'];
        
        if (empty($id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Performance record ID is required'
            ]);
            return;
        }
        
        // Validate numeric ranges
        $validation_errors = [];
        
        if (!empty($gpa) && ($gpa < 0 || $gpa > 4)) {
            $validation_errors[] = 'GPA must be between 0.00 and 4.00';
        }
        
        if (!empty($cgpa) && ($cgpa < 0 || $cgpa > 4)) {
            $validation_errors[] = 'CGPA must be between 0.00 and 4.00';
        }
        
        if (!empty($percentage) && ($percentage < 0 || $percentage > 100)) {
            $validation_errors[] = 'Percentage must be between 0 and 100';
        }
        
        if (!empty($validation_errors)) {
            echo json_encode([
                'success' => false,
                'message' => implode(', ', $validation_errors)
            ]);
            return;
        }
        
        $sql = "UPDATE student_performance SET gpa = ?, cgpa = ?, percentage = ?, updated_by = ? WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("dddii", $gpa, $cgpa, $percentage, $updated_by, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Performance record updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No changes made or record not found'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error updating performance record: ' . $stmt->error
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error updating performance record: ' . $e->getMessage()
        ]);
    }
}

// Delete performance record
function deletePerformance($conn) {
    try {
        $id = $_POST['id'] ?? $_GET['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Performance record ID is required'
            ]);
            return;
        }
        
        $sql = "DELETE FROM student_performance WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Performance record deleted successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Record not found'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting performance record: ' . $stmt->error
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error deleting performance record: ' . $e->getMessage()
        ]);
    }
}

// Get performance statistics
function getPerformanceStats($conn) {
    try {
        $sql = "SELECT 
                    COUNT(*) as total_records,
                    AVG(gpa) as avg_gpa,
                    AVG(cgpa) as avg_cgpa,
                    AVG(percentage) as avg_percentage,
                    MAX(gpa) as highest_gpa,
                    MAX(cgpa) as highest_cgpa,
                    MAX(percentage) as highest_percentage,
                    COUNT(DISTINCT student_id) as students_with_records
                FROM student_performance";
        
        $result = $conn->query($sql);
        $stats = $result->fetch_assoc();
        
        // Format the numbers
        $stats['avg_gpa'] = round($stats['avg_gpa'], 2);
        $stats['avg_cgpa'] = round($stats['avg_cgpa'], 2);
        $stats['avg_percentage'] = round($stats['avg_percentage'], 2);
        $stats['highest_gpa'] = round($stats['highest_gpa'], 2);
        $stats['highest_cgpa'] = round($stats['highest_cgpa'], 2);
        $stats['highest_percentage'] = round($stats['highest_percentage'], 2);
        
        echo json_encode([
            'success' => true,
            'stats' => $stats
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching performance statistics: ' . $e->getMessage()
        ]);
    }
}
?>