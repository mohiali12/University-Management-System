<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iqra_university";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8");
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit;
}

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        case 'getStudentResults':
            getStudentResults($conn, $input);
            break;
            
        default:
            throw new Exception('Invalid action specified');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function getStudentResults($conn, $input) {
    $student_id = $input['student_id'] ?? '';
    
    if (empty($student_id)) {
        throw new Exception('Student ID is required');
    }
    
    // First, get student information
    $student_query = "
        SELECT u.id, u.student_id, u.full_name as name, u.email, 
               p.name as program, d.name as department, sp.current_semester as semester
        FROM users u
        LEFT JOIN student_profiles sp ON u.id = sp.user_id
        LEFT JOIN programs p ON sp.program_id = p.id
        LEFT JOIN departments d ON p.department_id = d.id
        WHERE u.student_id = ? AND u.role = 'student'
    ";
    
    $stmt = $conn->prepare($student_query);
    if (!$stmt) {
        throw new Exception('Failed to prepare student query: ' . $conn->error);
    }
    
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Student not found with ID: ' . $student_id);
    }
    
    $student = $result->fetch_assoc();
    $user_id = $student['id'];
    
    // Get exam results with course and exam details
    $results_query = "
        SELECT 
            er.id,
            er.marks_obtained,
            er.total_marks,
            er.percentage,
            er.grade,
            er.grade_points,
            er.status,
            er.remarks,
            e.title as exam_title,
            e.exam_type,
            e.exam_date,
            c.name as subject_name,
            c.code as subject_code,
            c.name as course_name
        FROM exam_results er
        JOIN exams e ON er.exam_id = e.id
        JOIN courses c ON e.course_id = c.id
        WHERE er.student_id = ?
        ORDER BY e.exam_date DESC, c.name ASC
    ";
    
    $stmt = $conn->prepare($results_query);
    if (!$stmt) {
        throw new Exception('Failed to prepare results query: ' . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results_result = $stmt->get_result();
    
    $results = [];
    while ($row = $results_result->fetch_assoc()) {
        $results[] = $row;
    }
    
    // Calculate summary statistics
    $summary = calculateSummary($results);
    
    echo json_encode([
        'success' => true,
        'student' => $student,
        'results' => $results,
        'summary' => $summary
    ]);
}

function calculateSummary($results) {
    if (empty($results)) {
        return [
            'total_exams' => 0,
            'total_subjects' => 0,
            'average_percentage' => 0,
            'passed_exams' => 0,
            'failed_exams' => 0,
            'highest_percentage' => 0,
            'lowest_percentage' => 0
        ];
    }
    
    $total_exams = count($results);
    $total_percentage = 0;
    $passed_exams = 0;
    $failed_exams = 0;
    $percentages = [];
    $subjects = [];
    
    foreach ($results as $result) {
        $percentage = floatval($result['percentage']);
        $total_percentage += $percentage;
        $percentages[] = $percentage;
        
        // Count unique subjects
        if (!in_array($result['subject_name'], $subjects)) {
            $subjects[] = $result['subject_name'];
        }
        
        // Count passed/failed (assuming 40% is passing grade)
        if ($percentage >= 40 && $result['status'] === 'present') {
            $passed_exams++;
        } else {
            $failed_exams++;
        }
    }
    
    $average_percentage = $total_exams > 0 ? round($total_percentage / $total_exams, 2) : 0;
    $highest_percentage = !empty($percentages) ? max($percentages) : 0;
    $lowest_percentage = !empty($percentages) ? min($percentages) : 0;
    
    return [
        'total_exams' => $total_exams,
        'total_subjects' => count($subjects),
        'average_percentage' => $average_percentage,
        'passed_exams' => $passed_exams,
        'failed_exams' => $failed_exams,
        'highest_percentage' => $highest_percentage,
        'lowest_percentage' => $lowest_percentage
    ];
}

// Close database connection
$conn->close();
?>