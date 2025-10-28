<?php
// Admin API for student management operations
session_start();

// Set headers first before any output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Get the action first to check if it's a public endpoint
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Allow public access to getPrograms action
if ($action !== 'getPrograms') {
    // Check if admin is logged in for other actions
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || 
        ((!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') && 
         (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized access'
        ]);
        exit();
    }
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
    case 'getStats':
        getDashboardStats($conn);
        break;
    case 'getPrograms':
        getPrograms($conn);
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
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

$conn->close();

// Function to get dashboard statistics
function getDashboardStats($conn) {
    try {
        // Get total students
        $result = $conn->query("SELECT COUNT(*) as total FROM users WHERE student_id NOT LIKE 'ADMIN-%'");
        $totalStudents = $result->fetch_assoc()['total'];
        
        // Get active students
        $result = $conn->query("SELECT COUNT(*) as active FROM users WHERE status = 'Active' AND student_id NOT LIKE 'ADMIN-%'");
        $activeStudents = $result->fetch_assoc()['active'];
        
        // Get total programs
        $result = $conn->query("SELECT COUNT(*) as total FROM programs");
        $totalPrograms = $result->fetch_assoc()['total'];
        
        // Get total departments
        $result = $conn->query("SELECT COUNT(*) as total FROM departments");
        $totalDepartments = $result->fetch_assoc()['total'];
        
        echo json_encode([
            'success' => true,
            'stats' => [
                'totalStudents' => $totalStudents,
                'activeStudents' => $activeStudents,
                'totalPrograms' => $totalPrograms,
                'totalDepartments' => $totalDepartments
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching statistics: ' . $e->getMessage()
        ]);
    }
}

// Function to get all programs
function getPrograms($conn) {
    try {
        $result = $conn->query("SELECT id, name, code, description FROM programs ORDER BY name");
        $programs = [];
        
        while ($row = $result->fetch_assoc()) {
            $programs[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'programs' => $programs
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching programs: ' . $e->getMessage()
        ]);
    }
}

// Function to get all students
function getStudents($conn) {
    try {
        $query = "
            SELECT 
                u.id,
                u.student_id,
                u.email,
                u.full_name,
                u.phone,
                u.date_of_birth,
                u.gender,
                u.address,
                u.status,
                u.created_at,
                u.last_login,
                sp.current_semester,
                sp.cgpa,
                sp.admission_date,
                sp.guardian_name,
                sp.guardian_phone,
                sp.guardian_email,
                p.id as program_id,
                p.name as program_name,
                p.code as program_code
            FROM users u
            LEFT JOIN student_profiles sp ON u.id = sp.user_id
            LEFT JOIN programs p ON sp.program_id = p.id
            WHERE u.role = 'student'
            ORDER BY u.created_at DESC
        ";
        
        $result = $conn->query($query);
        $students = [];
        
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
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

// Function to add new student
function addStudent($conn) {
    try {
        // Get form data
        $studentId = $_POST['studentId'] ?? '';
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['firstName'] ?? '';
        $lastName = $_POST['lastName'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $dateOfBirth = $_POST['dateOfBirth'] ?? null;
        $gender = $_POST['gender'] ?? '';
        $address = $_POST['address'] ?? '';
        $program = $_POST['program'] ?? null;
        $semester = $_POST['semester'] ?? 1;
        $admissionDate = $_POST['admissionDate'] ?? null;
        $guardianName = $_POST['guardianName'] ?? '';
        $guardianPhone = $_POST['guardianPhone'] ?? '';
        $guardianEmail = $_POST['guardianEmail'] ?? '';
        
        // Convert program name to program ID
        $programId = null;
        if (!empty($program)) {
            $stmt = $conn->prepare("SELECT id FROM programs WHERE name LIKE ?");
            $programSearch = '%' . $program . '%';
            $stmt->bind_param("s", $programSearch);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $programId = $row['id'];
            }
            $stmt->close();
        }
        
        // Validate required fields
        if (empty($studentId) || empty($email) || empty($firstName) || empty($lastName)) {
            echo json_encode([
                'success' => false,
                'message' => 'Student ID, email, first name, and last name are required'
            ]);
            return;
        }
        
        // Check if student ID or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE (student_id = ? AND role = 'student') OR email = ?");
        $stmt->bind_param("ss", $studentId, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Student ID or email already exists'
            ]);
            $stmt->close();
            return;
        }
        $stmt->close();
        
        // Generate default password (student123)
        $defaultPassword = password_hash('student123', PASSWORD_DEFAULT);
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert into users table
            $fullName = $firstName . ' ' . $lastName;
            $stmt = $conn->prepare("
                INSERT INTO users (student_id, email, password, full_name, phone, date_of_birth, gender, address, role, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'student', 'active')
            ");
            $stmt->bind_param("ssssssss", $studentId, $email, $defaultPassword, $fullName, $phone, $dateOfBirth, $gender, $address);
            $stmt->execute();
            
            $userId = $conn->insert_id;
            $stmt->close();
            
            // Insert into student_profiles table if program is selected
            if (!empty($programId)) {
                $stmt = $conn->prepare("
                    INSERT INTO student_profiles (user_id, program_id, current_semester, admission_date, guardian_name, guardian_phone, guardian_email) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("iiissss", $userId, $programId, $semester, $admissionDate, $guardianName, $guardianPhone, $guardianEmail);
                $stmt->execute();
                $stmt->close();
            }
            
            // Commit transaction
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Student added successfully',
                'userId' => $userId
            ]);
            
        } catch (Exception $e) {
            // Rollback transaction
            $conn->rollback();
            throw $e;
        }
        
    } catch (Exception $e) {
        // Log the detailed error for debugging
        error_log("Student addition error: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        echo json_encode([
            'success' => false,
            'message' => 'Error adding student: ' . $e->getMessage(),
            'debug' => $e->getTraceAsString()
        ]);
    }
}

// Function to update student
function updateStudent($conn) {
    try {
        // Get form data
        $userId = $_POST['userId'] ?? '';
        $studentId = $_POST['studentId'] ?? '';
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['firstName'] ?? '';
        $lastName = $_POST['lastName'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $address = $_POST['address'] ?? '';
        $status = $_POST['status'] ?? 'Active';
        $programId = $_POST['program'] ?? null;
        $semester = $_POST['semester'] ?? null;
        
        // Validate required fields
        if (empty($userId) || empty($studentId) || empty($email) || empty($firstName) || empty($lastName)) {
            echo json_encode([
                'success' => false,
                'message' => 'All required fields must be filled'
            ]);
            return;
        }
        
        // Check if student ID or email already exists for other users
        $stmt = $conn->prepare("SELECT id FROM users WHERE ((student_id = ? AND role = 'student') OR email = ?) AND id != ?");
        $stmt->bind_param("ssi", $studentId, $email, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Student ID or email already exists for another student'
            ]);
            $stmt->close();
            return;
        }
        $stmt->close();
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Update users table
            $stmt = $conn->prepare("
                UPDATE users 
                SET student_id = ?, email = ?, first_name = ?, last_name = ?, phone = ?, gender = ?, address = ?, status = ?
                WHERE id = ?
            ");
            $stmt->bind_param("ssssssssi", $studentId, $email, $firstName, $lastName, $phone, $gender, $address, $status, $userId);
            $stmt->execute();
            $stmt->close();
            
            // Update or insert student profile
            if (!empty($programId) || !empty($semester)) {
                // Check if profile exists
                $stmt = $conn->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    // Update existing profile
                    $stmt->close();
                    $stmt = $conn->prepare("UPDATE student_profiles SET program_id = ?, semester = ? WHERE user_id = ?");
                    $stmt->bind_param("iii", $programId, $semester, $userId);
                    $stmt->execute();
                } else {
                    // Insert new profile
                    $stmt->close();
                    $stmt = $conn->prepare("INSERT INTO student_profiles (user_id, program_id, semester) VALUES (?, ?, ?)");
                    $stmt->bind_param("iii", $userId, $programId, $semester);
                    $stmt->execute();
                }
                $stmt->close();
            }
            
            // Commit transaction
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Student updated successfully'
            ]);
            
        } catch (Exception $e) {
            // Rollback transaction
            $conn->rollback();
            throw $e;
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error updating student: ' . $e->getMessage()
        ]);
    }
}

// Function to delete student
function deleteStudent($conn) {
    try {
        $userId = $_POST['userId'] ?? '';
        
        if (empty($userId)) {
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required'
            ]);
            return;
        }
        
        // Check if user exists and is not an admin
        $stmt = $conn->prepare("SELECT student_id FROM users WHERE id = ? AND role = 'student'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Student not found or cannot be deleted'
            ]);
            $stmt->close();
            return;
        }
        $stmt->close();
        
        // Start transaction to ensure data integrity
        $conn->begin_transaction();
        
        try {
            // Delete related records in the correct order to avoid foreign key constraint violations
            
            // Delete digital ID cards
            $stmt = $conn->prepare("DELETE FROM digital_id_cards WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete student performance records (where student_id references users.id)
            $stmt = $conn->prepare("DELETE FROM student_performance WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete student profiles
            $stmt = $conn->prepare("DELETE FROM student_profiles WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete library transactions where user is the borrower
            $stmt = $conn->prepare("DELETE FROM library_transactions WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete notifications for this user
            $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete transcript requests
            $stmt = $conn->prepare("DELETE FROM transcript_requests WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete transport bookings
            $stmt = $conn->prepare("DELETE FROM transport_bookings WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete fees records
            $stmt = $conn->prepare("DELETE FROM fees WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete letter requests
            $stmt = $conn->prepare("DELETE FROM letter_requests WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete internship requests
            $stmt = $conn->prepare("DELETE FROM internship_requests WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete event registrations
            $stmt = $conn->prepare("DELETE FROM event_registrations WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete enrollments
            $stmt = $conn->prepare("DELETE FROM enrollments WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete attendance records
            $stmt = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete assignment submissions
            $stmt = $conn->prepare("DELETE FROM assignment_submissions WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete exam results
            $stmt = $conn->prepare("DELETE FROM exam_results WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete admit cards
            $stmt = $conn->prepare("DELETE FROM admit_cards WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Delete hostel allocations
            $stmt = $conn->prepare("DELETE FROM hostel_allocations WHERE student_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();
            
            // Finally, delete the user record
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                // Commit the transaction
                $conn->commit();
                echo json_encode([
                    'success' => true,
                    'message' => 'Student and all related records deleted successfully'
                ]);
            } else {
                // Rollback if user deletion failed
                $conn->rollback();
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete student'
                ]);
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            // Rollback transaction on any error
            $conn->rollback();
            throw $e;
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error deleting student: ' . $e->getMessage()
        ]);
    }
}
?>