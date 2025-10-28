<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

$adminName = $_SESSION['full_name'] ?? 'Admin';
$adminId = $_SESSION['admin_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Iqra University</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-info h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .admin-info p {
            opacity: 0.9;
            font-size: 16px;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-1px);
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .dashboard-tabs {
            display: flex;
            background: white;
            border-radius: 12px;
            padding: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab-btn {
            flex: 1;
            padding: 15px 20px;
            background: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: #666;
        }
        
        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .tab-content {
            display: none;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .stat-card h3 {
            font-size: 36px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .stat-card p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .students-table th,
        .students-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e1e5e9;
        }
        
        .students-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .students-table tr:hover {
            background: #f8f9fa;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .search-bar {
            margin-bottom: 20px;
        }
        
        .search-bar input {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }
        
        .close:hover {
            color: #000;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .dashboard-tabs {
                flex-direction: column;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .students-table {
                font-size: 12px;
            }
            
            .students-table th,
            .students-table td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="header-content">
            <div class="admin-info" style="display: flex; align-items: center; gap: 15px;">
                <img src="edumate-logo.svg" alt="EduMate Logo" style="width: 50px; height: 40px; object-fit: contain;">
                <div>
                    <h1>Admin Dashboard</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($adminName); ?> (<?php echo htmlspecialchars($adminId); ?>)</p>
                </div>
            </div>
            <div class="admin-actions">
                <a href="php/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <div class="dashboard-container">
        <div class="dashboard-tabs">
            <button class="tab-btn active" onclick="showTab('overview')">Overview</button>
            <button class="tab-btn" onclick="showTab('students')">Manage Students</button>
            <button class="tab-btn" onclick="showTab('add-student')">Add Student</button>
            <button class="tab-btn" onclick="showTab('performance')">Student Performance Monitoring</button>
        </div>

        <!-- Overview Tab -->
        <div id="overview" class="tab-content active">
            <h2 style="margin-bottom: 20px;">Dashboard Overview</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3 id="totalStudents">0</h3>
                    <p>Total Students</p>
                </div>
                <div class="stat-card">
                    <h3 id="activeStudents">0</h3>
                    <p>Active Students</p>
                </div>
                <div class="stat-card">
                    <h3 id="totalPrograms">0</h3>
                    <p>Programs</p>
                </div>
                <div class="stat-card">
                    <h3 id="totalDepartments">0</h3>
                    <p>Departments</p>
                </div>
            </div>
        </div>

        <!-- Students Management Tab -->
        <div id="students" class="tab-content">
            <h2 style="margin-bottom: 20px;">Student Management</h2>
            
            <div id="alertContainer"></div>
            
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search students by name, ID, or email..." onkeyup="searchStudents()">
            </div>
            
            <div style="overflow-x: auto;">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Program</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentsTableBody">
                        <!-- Students will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Student Tab -->
        <div id="add-student" class="tab-content">
            <h2 style="margin-bottom: 20px;">Add New Student</h2>
            
            <div id="addStudentAlert"></div>
            
            <form id="addStudentForm" onsubmit="addStudent(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="studentId">Student ID *</label>
                        <input type="text" id="studentId" name="studentId" required placeholder="e.g., IQRA-2024-0001">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="student@iqra.edu.pk">
                    </div>
                    
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" required placeholder="John">
                    </div>
                    
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" required placeholder="Doe">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" placeholder="+92-300-1234567">
                    </div>
                    
                    <div class="form-group">
                        <label for="dateOfBirth">Date of Birth</label>
                        <input type="date" id="dateOfBirth" name="dateOfBirth">
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="program">Program *</label>
                        <select id="program" name="program" required>
                            <option value="">Select Program</option>
                            <!-- Programs will be loaded here -->
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                            <option value="3">3rd Semester</option>
                            <option value="4">4th Semester</option>
                            <option value="5">5th Semester</option>
                            <option value="6">6th Semester</option>
                            <option value="7">7th Semester</option>
                            <option value="8">8th Semester</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="admissionDate">Admission Date</label>
                        <input type="date" id="admissionDate" name="admissionDate">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="Complete address"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="guardianName">Guardian Name</label>
                    <input type="text" id="guardianName" name="guardianName" placeholder="Guardian's full name">
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="guardianPhone">Guardian Phone</label>
                        <input type="tel" id="guardianPhone" name="guardianPhone" placeholder="+92-300-1234567">
                    </div>
                    
                    <div class="form-group">
                        <label for="guardianEmail">Guardian Email</label>
                        <input type="email" id="guardianEmail" name="guardianEmail" placeholder="guardian@email.com">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Student</button>
                <button type="reset" class="btn btn-secondary" style="margin-left: 10px;">Reset Form</button>
            </form>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Student</h2>
            <div id="editStudentAlert"></div>
            <form id="editStudentForm" onsubmit="updateStudent(event)">
                <input type="hidden" id="editUserId" name="userId">
                <!-- Form fields will be populated dynamically -->
                <div id="editFormFields"></div>
                <button type="submit" class="btn btn-primary">Update Student</button>
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()" style="margin-left: 10px;">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Performance Monitoring Tab -->
    <div id="performance" class="tab-content">
        <h2 style="margin-bottom: 20px;">Student Performance Monitoring</h2>
        
        <!-- Performance Statistics -->
        <div class="stats-grid" style="margin-bottom: 30px;">
            <div class="stat-card">
                <h3 id="totalPerformanceRecords">0</h3>
                <p>Total Records</p>
            </div>
            <div class="stat-card">
                <h3 id="avgGPA">0.00</h3>
                <p>Average GPA</p>
            </div>
            <div class="stat-card">
                <h3 id="avgCGPA">0.00</h3>
                <p>Average CGPA</p>
            </div>
            <div class="stat-card">
                <h3 id="avgPercentage">0.00%</h3>
                <p>Average Percentage</p>
            </div>
        </div>

        <!-- Add Performance Form -->
        <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin-bottom: 30px;">
            <h3 style="margin-bottom: 20px; color: #333;">Add Student Performance</h3>
            <form id="addPerformanceForm" class="form-grid">
                <div class="form-group">
                    <label for="performanceStudentId">Student ID *</label>
                    <input type="text" id="performanceStudentId" name="student_id" placeholder="Enter Student ID (e.g., IQRA-2024-0001)" required>
                </div>
                
                <div class="form-group">
                    <label for="semester">Semester *</label>
                    <select id="semester" name="semester" required>
                        <option value="">Select Semester</option>
                        <option value="1">1st Semester</option>
                        <option value="2">2nd Semester</option>
                        <option value="3">3rd Semester</option>
                        <option value="4">4th Semester</option>
                        <option value="5">5th Semester</option>
                        <option value="6">6th Semester</option>
                        <option value="7">7th Semester</option>
                        <option value="8">8th Semester</option>
                    </select>
                </div>
                

                
                <div class="form-group">
                    <label for="gpa">GPA (0.00 - 4.00)</label>
                    <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label for="cgpa">CGPA (0.00 - 4.00)</label>
                    <input type="number" id="cgpa" name="cgpa" step="0.01" min="0" max="4" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label for="percentage">Percentage (0 - 100)</label>
                    <input type="number" id="percentage" name="percentage" step="0.01" min="0" max="100" placeholder="0.00">
                </div>
                

                
                <div class="form-group" style="grid-column: 1 / -1;">
                    <button type="submit" class="btn btn-primary">Add Performance Record</button>
                    <button type="button" class="btn btn-secondary" onclick="clearPerformanceForm()" style="margin-left: 10px;">Clear Form</button>
                </div>
            </form>
        </div>

        <!-- Performance Records Table -->
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: #333;">Performance Records</h3>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <select id="filterStudent" onchange="filterPerformanceRecords()" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="">All Students</option>
                    </select>
                    <button onclick="refreshPerformanceData()" class="btn btn-secondary" style="padding: 8px 16px;">
                        <i class="fas fa-refresh"></i> Refresh
                    </button>
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="students-table" id="performanceTable">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Semester</th>
                            <th>GPA</th>
                            <th>CGPA</th>
                            <th>Percentage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="performanceTableBody">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                                <i class="fas fa-chart-line" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                                <br>No performance records found. Add some records to get started.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Performance Modal -->
    <div id="editPerformanceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditPerformanceModal()">&times;</span>
            <h2>Edit Performance Record</h2>
            <form id="editPerformanceForm">
                <input type="hidden" id="editPerformanceId" name="id">
                <div id="editPerformanceFormFields"></div>
                <button type="submit" class="btn btn-primary">Update Performance</button>
                <button type="button" class="btn btn-secondary" onclick="closeEditPerformanceModal()" style="margin-left: 10px;">Cancel</button>
            </form>
        </div>
    </div>

    <script src="js/admin-dashboard.js"></script>
    <script>
        // Client-side validation for performance forms
        function validatePerformanceForm(event) {
            const form = event.target;
            const formData = new FormData(form);
            const errors = [];
            
            // Get form values
            const gpa = parseFloat(formData.get('gpa')) || null;
            const cgpa = parseFloat(formData.get('cgpa')) || null;
            const percentage = parseFloat(formData.get('percentage')) || null;
            const totalCreditHours = parseInt(formData.get('total_credit_hours')) || null;
            const academicYear = formData.get('academic_year');
            const studentId = formData.get('student_id');
            
            // Validate student ID
            if (!studentId || studentId.trim() === '') {
                errors.push('Student ID is required');
            }
            
            // Validate academic year format
            if (academicYear && !/^\d{4}-\d{4}$/.test(academicYear)) {
                errors.push('Academic year must be in format YYYY-YYYY (e.g., 2023-2024)');
            }
            
            // Validate numeric ranges
            if (gpa !== null && (gpa < 0 || gpa > 4)) {
                errors.push('GPA must be between 0.00 and 4.00');
            }
            
            if (cgpa !== null && (cgpa < 0 || cgpa > 4)) {
                errors.push('CGPA must be between 0.00 and 4.00');
            }
            
            if (percentage !== null && (percentage < 0 || percentage > 100)) {
                errors.push('Percentage must be between 0 and 100');
            }
            
            if (totalCreditHours !== null && totalCreditHours < 0) {
                errors.push('Total credit hours cannot be negative');
            }
            
            // Show errors if any
            if (errors.length > 0) {
                showAlert('Validation Error: ' + errors.join(', '), 'error', 'performance');
                event.preventDefault();
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>