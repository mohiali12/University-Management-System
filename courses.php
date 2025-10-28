<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Redirect admin users to admin dashboard
if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin' || 
    isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: admin-dashboard.php');
    exit();
}

// Get user information
$userName = $_SESSION['full_name'] ?? $_SESSION['name'] ?? 'Student';
$userEmail = $_SESSION['email'] ?? '';
$studentId = $_SESSION['student_id'] ?? '';
$userRole = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - EduMate | Iqra University</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            color: #1e293b;
            line-height: 1.6;
            font-size: 16px;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            opacity: 0;
            animation: fadeInPage 0.8s ease-out forwards;
        }
        
        @keyframes fadeInPage {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dashboard-container {
            min-height: 100vh;
            background: transparent;
            position: relative;
            overflow-x: hidden;
        }
        
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .dashboard-header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.1),
                0 1px 2px rgba(0, 0, 0, 0.06);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideInFromTop 0.8s ease-out;
            min-height: 72px;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 16px 24px;
            flex: 1;
        }
        
        .header-nav {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .top-nav-buttons {
            display: flex;
            gap: 4px;
            background: rgba(255, 255, 255, 0.9);
            padding: 6px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            font-size: 11px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            min-width: 50px;
            max-width: 65px;
        }
        
        .nav-btn i {
            font-size: 16px;
            margin-bottom: 1px;
        }
        
        .nav-btn:hover {
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }
        
        .nav-btn.active {
            color: #ffffff;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .nav-btn.active:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .logo {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.2);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }
        
        .logo:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.3);
        }
        
        .header-content {
            display: flex;
            flex-direction: column;
        }
        
        .header-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            letter-spacing: -0.025em;
            display: flex;
            align-items: baseline;
            gap: 4px;
        }
        
        .brand-name {
            background: linear-gradient(135deg, #8B5CF6, #3B82F6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .brand-accent {
            background: linear-gradient(135deg, #06B6D4, #0891B2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .brand-subtitle {
            font-size: 18px;
            color: #64748b;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .header-subtitle {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
            justify-content: flex-end;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }
        
        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 14px;
        }
        
        .user-role {
            font-size: 12px;
            color: #64748b;
            text-transform: capitalize;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
        
        .main-content {
            padding: 32px 24px;
            position: relative;
            z-index: 1;
        }

        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .program-selection {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: #667eea;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .program-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .program-card:hover::before {
            opacity: 1;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .program-card.selected {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(240, 147, 251, 0.4);
        }

        .program-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .program-card .program-code {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .program-card p {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.5;
        }

        .semester-selection {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .semester-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 16px;
        }

        .semester-btn {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border: 2px solid #e2e8f0;
            padding: 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
            color: #64748b;
        }

        .semester-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .semester-btn.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .courses-section {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .courses-grid {
            display: grid;
            gap: 20px;
        }

        .course-card {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
        }

        .course-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
        }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .course-info h4 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .course-code {
            font-size: 14px;
            color: #667eea;
            font-weight: 600;
        }

        .course-credits {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .course-description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .course-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .enroll-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .enroll-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .enroll-btn:disabled {
            background: #94a3b8;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .course-status {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 600;
        }

        .status-enrolled {
            background: #dcfce7;
            color: #166534;
        }

        .status-available {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-full {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #cbd5e1;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: #475569;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 16px;
            }

            .programs-grid {
                grid-template-columns: 1fr;
            }

            .semester-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }

            .header-left {
                gap: 12px;
            }

            .logo {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="logo">
                    <img src="Edumate.png" alt="Edumate Logo" style="width: 280px; height: 168px; object-fit: contain;">
                </div>
                <div class="header-content">
                    <h1 class="header-title">
                       
                    </h1>
                 
                </div>
            </div>
            
            <div class="header-nav">
                <nav class="top-nav-buttons">
                    <a href="dashboard.php" class="nav-btn">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="courses.php" class="nav-btn active">
                        <i class="fas fa-book"></i>
                        <span>Courses</span>
                    </a>
                    <a href="schedule-management.php" class="nav-btn">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                    <a href="result.php" class="nav-btn">
                        <i class="fas fa-chart-bar"></i>
                        <span>Result</span>
                    </a>
                    <a href="profile.php" class="nav-btn">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </nav>
            </div>
            
            <div class="header-actions">
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                    <span class="user-role"><?php echo ucfirst(htmlspecialchars($userRole)); ?></span>
                </div>
                <button class="logout-btn" onclick="window.location.href='php/logout.php'">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <div class="main-content">
            <div class="container">
        <!-- Program Selection -->
        <div class="program-selection">
            <h2 class="section-title">
                <i class="fas fa-graduation-cap"></i>
                Select Your Program
            </h2>
            <div class="programs-grid" id="programsGrid">
                <div class="program-card" data-program="BSCS">
                    <h3>Computer Science</h3>
                    <div class="program-code">BSCS</div>
                    <p>Comprehensive program covering programming, algorithms, software engineering, and emerging technologies.</p>
                </div>
                <div class="program-card" data-program="BSSE">
                    <h3>Software Engineering</h3>
                    <div class="program-code">BSSE</div>
                    <p>Focus on software development lifecycle, project management, and enterprise application development.</p>
                </div>
                <div class="program-card" data-program="BBA">
                    <h3>Business Administration</h3>
                    <div class="program-code">BBA</div>
                    <p>Business fundamentals including management, marketing, finance, and entrepreneurship.</p>
                </div>
                <div class="program-card" data-program="BSAI">
                    <h3>Artificial Intelligence</h3>
                    <div class="program-code">BSAI</div>
                    <p>Cutting-edge program in machine learning, neural networks, and intelligent systems.</p>
                </div>
            </div>
        </div>

        <!-- Semester Selection -->
        <div class="semester-selection" id="semesterSelection">
            <h2 class="section-title">
                <i class="fas fa-calendar-alt"></i>
                Select Semester
            </h2>
            <div class="semester-grid" id="semesterGrid">
                <!-- Semesters will be populated by JavaScript -->
            </div>
        </div>

        <!-- Courses Section -->
        <div class="courses-section" id="coursesSection">
            <h2 class="section-title">
                <i class="fas fa-book"></i>
                Available Courses
            </h2>
            <div class="courses-grid" id="coursesGrid">
                <!-- Courses will be populated by JavaScript -->
            </div>
        </div>
    </div>
    </div>
    </div>

    <script>
        // Complete course data for each program (8 semesters, 17 credit hours each)
        const courseData = {
            'BSCS': {
                1: [
                    { name: 'Introduction to Programming', code: 'CS101', credits: 4, description: 'Basic programming concepts using C++', status: 'available' },
                    { name: 'Calculus I', code: 'MATH101', credits: 3, description: 'Differential and integral calculus', status: 'available' },
                    { name: 'English Composition', code: 'ENG101', credits: 3, description: 'Academic writing and communication skills', status: 'available' },
                    { name: 'Physics I', code: 'PHY101', credits: 4, description: 'Mechanics and thermodynamics', status: 'available' },
                    { name: 'Islamic Studies', code: 'ISL101', credits: 3, description: 'Introduction to Islamic principles', status: 'available' }
                ],
                2: [
                    { name: 'Object Oriented Programming', code: 'CS102', credits: 4, description: 'OOP concepts using Java', status: 'available' },
                    { name: 'Calculus II', code: 'MATH102', credits: 3, description: 'Advanced calculus and series', status: 'available' },
                    { name: 'Digital Logic Design', code: 'CS103', credits: 4, description: 'Boolean algebra and logic circuits', status: 'available' },
                    { name: 'Statistics', code: 'STAT101', credits: 3, description: 'Probability and statistical analysis', status: 'available' },
                    { name: 'Pakistan Studies', code: 'PAK101', credits: 3, description: 'History and culture of Pakistan', status: 'available' }
                ],
                3: [
                    { name: 'Data Structures & Algorithms', code: 'CS201', credits: 4, description: 'Linear and non-linear data structures', status: 'available' },
                    { name: 'Computer Organization', code: 'CS202', credits: 4, description: 'Computer architecture and assembly language', status: 'available' },
                    { name: 'Discrete Mathematics', code: 'MATH201', credits: 3, description: 'Logic, sets, and graph theory', status: 'available' },
                    { name: 'Database Systems', code: 'CS203', credits: 3, description: 'Relational database design and SQL', status: 'available' },
                    { name: 'Technical Writing', code: 'ENG201', credits: 3, description: 'Professional technical communication', status: 'available' }
                ],
                4: [
                    { name: 'Operating Systems', code: 'CS301', credits: 4, description: 'Process management and system calls', status: 'available' },
                    { name: 'Software Engineering', code: 'CS302', credits: 3, description: 'Software development lifecycle', status: 'available' },
                    { name: 'Computer Networks', code: 'CS303', credits: 4, description: 'Network protocols and architecture', status: 'available' },
                    { name: 'Linear Algebra', code: 'MATH301', credits: 3, description: 'Vectors, matrices, and transformations', status: 'available' },
                    { name: 'Web Technologies', code: 'CS304', credits: 3, description: 'HTML, CSS, JavaScript, and frameworks', status: 'available' }
                ],
                5: [
                    { name: 'Design & Analysis of Algorithms', code: 'CS401', credits: 4, description: 'Algorithm complexity and optimization', status: 'available' },
                    { name: 'Artificial Intelligence', code: 'CS402', credits: 3, description: 'AI fundamentals and search algorithms', status: 'available' },
                    { name: 'Computer Graphics', code: 'CS403', credits: 3, description: '2D and 3D graphics programming', status: 'available' },
                    { name: 'Numerical Computing', code: 'MATH401', credits: 3, description: 'Numerical methods and scientific computing', status: 'available' },
                    { name: 'Human Computer Interaction', code: 'CS404', credits: 4, description: 'User interface design principles', status: 'available' }
                ],
                6: [
                    { name: 'Machine Learning', code: 'CS501', credits: 4, description: 'Supervised and unsupervised learning', status: 'available' },
                    { name: 'Compiler Construction', code: 'CS502', credits: 3, description: 'Lexical analysis and parsing', status: 'available' },
                    { name: 'Information Security', code: 'CS503', credits: 3, description: 'Cryptography and network security', status: 'available' },
                    { name: 'Software Architecture', code: 'CS504', credits: 3, description: 'Design patterns and system architecture', status: 'available' },
                    { name: 'Mobile App Development', code: 'CS505', credits: 4, description: 'iOS and Android development', status: 'available' }
                ],
                7: [
                    { name: 'Final Year Project I', code: 'CS601', credits: 6, description: 'Research and development project', status: 'available' },
                    { name: 'Data Mining', code: 'CS602', credits: 3, description: 'Knowledge discovery in databases', status: 'available' },
                    { name: 'Cloud Computing', code: 'CS603', credits: 3, description: 'Distributed systems and cloud services', status: 'available' },
                    { name: 'Professional Ethics', code: 'CS604', credits: 2, description: 'Ethics in computing and technology', status: 'available' },
                    { name: 'Elective I', code: 'CS605', credits: 3, description: 'Specialized computer science topic', status: 'available' }
                ],
                8: [
                    { name: 'Final Year Project II', code: 'CS701', credits: 6, description: 'Project completion and presentation', status: 'available' },
                    { name: 'Distributed Systems', code: 'CS702', credits: 3, description: 'Parallel and distributed computing', status: 'available' },
                    { name: 'Software Quality Assurance', code: 'CS703', credits: 3, description: 'Testing methodologies and quality metrics', status: 'available' },
                    { name: 'Entrepreneurship', code: 'MGT701', credits: 2, description: 'Business development and innovation', status: 'available' },
                    { name: 'Elective II', code: 'CS704', credits: 3, description: 'Advanced computer science topic', status: 'available' }
                ]
            },
            'BSSE': {
                1: [
                    { name: 'Software Engineering Fundamentals', code: 'SE101', credits: 4, description: 'Introduction to software development lifecycle', status: 'available' },
                    { name: 'Programming Fundamentals', code: 'CS101', credits: 4, description: 'Basic programming using Python', status: 'available' },
                    { name: 'Mathematics for Computing', code: 'MATH101', credits: 3, description: 'Discrete mathematics and logic', status: 'available' },
                    { name: 'Technical Writing', code: 'ENG101', credits: 3, description: 'Professional communication skills', status: 'available' },
                    { name: 'Islamic Studies', code: 'ISL101', credits: 3, description: 'Introduction to Islamic principles', status: 'available' }
                ],
                2: [
                    { name: 'Requirements Engineering', code: 'SE102', credits: 4, description: 'Software requirements analysis and specification', status: 'available' },
                    { name: 'Object Oriented Programming', code: 'CS102', credits: 4, description: 'OOP concepts using Java', status: 'available' },
                    { name: 'Database Systems', code: 'CS103', credits: 3, description: 'Relational database design and SQL', status: 'available' },
                    { name: 'Web Development', code: 'SE103', credits: 3, description: 'HTML, CSS, and JavaScript fundamentals', status: 'available' },
                    { name: 'Pakistan Studies', code: 'PAK101', credits: 3, description: 'History and culture of Pakistan', status: 'available' }
                ],
                3: [
                    { name: 'Software Design & Architecture', code: 'SE201', credits: 4, description: 'Design patterns and architectural styles', status: 'available' },
                    { name: 'Data Structures & Algorithms', code: 'CS201', credits: 4, description: 'Efficient data structures and algorithms', status: 'available' },
                    { name: 'Software Testing', code: 'SE202', credits: 3, description: 'Testing methodologies and automation', status: 'available' },
                    { name: 'Statistics for Software Engineering', code: 'STAT201', credits: 3, description: 'Statistical methods in software metrics', status: 'available' },
                    { name: 'Human Computer Interaction', code: 'CS203', credits: 3, description: 'User experience and interface design', status: 'available' }
                ],
                4: [
                    { name: 'Software Project Management', code: 'SE301', credits: 3, description: 'Agile and traditional project management', status: 'available' },
                    { name: 'Operating Systems', code: 'CS301', credits: 4, description: 'System programming and OS concepts', status: 'available' },
                    { name: 'Computer Networks', code: 'CS302', credits: 4, description: 'Network programming and protocols', status: 'available' },
                    { name: 'Software Metrics', code: 'SE302', credits: 3, description: 'Quality measurement and analysis', status: 'available' },
                    { name: 'Mobile Application Development', code: 'SE303', credits: 3, description: 'Cross-platform mobile development', status: 'available' }
                ],
                5: [
                    { name: 'Software Configuration Management', code: 'SE401', credits: 3, description: 'Version control and build management', status: 'available' },
                    { name: 'Advanced Database Systems', code: 'CS401', credits: 4, description: 'NoSQL and distributed databases', status: 'available' },
                    { name: 'Software Security', code: 'SE402', credits: 3, description: 'Secure coding and vulnerability assessment', status: 'available' },
                    { name: 'DevOps & Continuous Integration', code: 'SE403', credits: 4, description: 'Automation and deployment pipelines', status: 'available' },
                    { name: 'Formal Methods', code: 'SE404', credits: 3, description: 'Mathematical specification and verification', status: 'available' }
                ],
                6: [
                    { name: 'Software Maintenance & Evolution', code: 'SE501', credits: 3, description: 'Legacy system management', status: 'available' },
                    { name: 'Cloud Computing', code: 'CS501', credits: 4, description: 'Cloud-native application development', status: 'available' },
                    { name: 'Software Quality Assurance', code: 'SE502', credits: 3, description: 'Quality models and improvement processes', status: 'available' },
                    { name: 'Machine Learning for Software Engineering', code: 'SE503', credits: 4, description: 'AI applications in software development', status: 'available' },
                    { name: 'Professional Ethics', code: 'SE504', credits: 3, description: 'Ethics in software engineering', status: 'available' }
                ],
                7: [
                    { name: 'Final Year Project I', code: 'SE601', credits: 6, description: 'Software engineering capstone project', status: 'available' },
                    { name: 'Software Process Improvement', code: 'SE602', credits: 3, description: 'CMMI and process optimization', status: 'available' },
                    { name: 'Distributed Software Systems', code: 'SE603', credits: 4, description: 'Microservices and distributed architectures', status: 'available' },
                    { name: 'Elective I', code: 'SE604', credits: 4, description: 'Specialized software engineering topic', status: 'available' }
                ],
                8: [
                    { name: 'Final Year Project II', code: 'SE701', credits: 6, description: 'Project completion and deployment', status: 'available' },
                    { name: 'Software Engineering Research', code: 'SE702', credits: 3, description: 'Current trends and research methods', status: 'available' },
                    { name: 'Entrepreneurship', code: 'MGT701', credits: 3, description: 'Software startup development', status: 'available' },
                    { name: 'Industry Internship', code: 'SE703', credits: 2, description: 'Professional work experience', status: 'available' },
                    { name: 'Elective II', code: 'SE704', credits: 3, description: 'Advanced software engineering topic', status: 'available' }
                ]
            },
            'BBA': {
                1: [
                    { name: 'Principles of Management', code: 'MGT101', credits: 3, description: 'Basic management concepts and theories', status: 'available' },
                    { name: 'Financial Accounting', code: 'ACC101', credits: 4, description: 'Introduction to accounting principles', status: 'available' },
                    { name: 'Business Mathematics', code: 'MATH101', credits: 3, description: 'Mathematical applications in business', status: 'available' },
                    { name: 'Business Communication', code: 'ENG101', credits: 3, description: 'Professional business writing', status: 'available' },
                    { name: 'Introduction to Business', code: 'BUS101', credits: 4, description: 'Overview of business environment', status: 'available' }
                ],
                2: [
                    { name: 'Marketing Fundamentals', code: 'MKT101', credits: 4, description: 'Basic marketing concepts and strategies', status: 'available' },
                    { name: 'Microeconomics', code: 'ECO101', credits: 3, description: 'Individual and firm economic behavior', status: 'available' },
                    { name: 'Business Statistics', code: 'STAT101', credits: 3, description: 'Statistical methods for business analysis', status: 'available' },
                    { name: 'Organizational Behavior', code: 'MGT102', credits: 3, description: 'Human behavior in organizations', status: 'available' },
                    { name: 'Islamic Studies', code: 'ISL101', credits: 2, description: 'Islamic business ethics', status: 'available' },
                    { name: 'Pakistan Studies', code: 'PAK101', credits: 2, description: 'Economic history of Pakistan', status: 'available' }
                ],
                3: [
                    { name: 'Managerial Accounting', code: 'ACC201', credits: 4, description: 'Cost accounting and budgeting', status: 'available' },
                    { name: 'Macroeconomics', code: 'ECO201', credits: 3, description: 'National and international economics', status: 'available' },
                    { name: 'Human Resource Management', code: 'MGT201', credits: 3, description: 'Personnel management and development', status: 'available' },
                    { name: 'Business Law', code: 'LAW201', credits: 3, description: 'Legal aspects of business operations', status: 'available' },
                    { name: 'Operations Management', code: 'MGT202', credits: 4, description: 'Production and service operations', status: 'available' }
                ],
                4: [
                    { name: 'Financial Management', code: 'FIN301', credits: 4, description: 'Corporate finance and investment decisions', status: 'available' },
                    { name: 'Consumer Behavior', code: 'MKT301', credits: 3, description: 'Psychology of consumer decision making', status: 'available' },
                    { name: 'Strategic Management', code: 'MGT301', credits: 4, description: 'Business strategy formulation', status: 'available' },
                    { name: 'Research Methods', code: 'RES301', credits: 3, description: 'Business research methodology', status: 'available' },
                    { name: 'International Business', code: 'BUS301', credits: 3, description: 'Global business environment', status: 'available' }
                ],
                5: [
                    { name: 'Investment Analysis', code: 'FIN401', credits: 4, description: 'Portfolio management and securities analysis', status: 'available' },
                    { name: 'Digital Marketing', code: 'MKT401', credits: 3, description: 'Online marketing strategies', status: 'available' },
                    { name: 'Supply Chain Management', code: 'MGT401', credits: 3, description: 'Logistics and supply chain optimization', status: 'available' },
                    { name: 'Business Analytics', code: 'BUS401', credits: 4, description: 'Data-driven business decision making', status: 'available' },
                    { name: 'Taxation', code: 'ACC401', credits: 3, description: 'Corporate and personal taxation', status: 'available' }
                ],
                6: [
                    { name: 'Corporate Finance', code: 'FIN501', credits: 4, description: 'Advanced financial management', status: 'available' },
                    { name: 'Brand Management', code: 'MKT501', credits: 3, description: 'Brand strategy and equity building', status: 'available' },
                    { name: 'Leadership & Change Management', code: 'MGT501', credits: 3, description: 'Leading organizational transformation', status: 'available' },
                    { name: 'E-Commerce', code: 'BUS501', credits: 3, description: 'Online business models', status: 'available' },
                    { name: 'Business Ethics', code: 'ETH501', credits: 2, description: 'Ethical decision making in business', status: 'available' },
                    { name: 'Elective I', code: 'BUS502', credits: 2, description: 'Specialized business topic', status: 'available' }
                ],
                7: [
                    { name: 'Business Plan Development', code: 'ENT601', credits: 4, description: 'Comprehensive business planning', status: 'available' },
                    { name: 'Financial Markets', code: 'FIN601', credits: 3, description: 'Capital markets and financial institutions', status: 'available' },
                    { name: 'Sales Management', code: 'MKT601', credits: 3, description: 'Sales force management and strategy', status: 'available' },
                    { name: 'Project Management', code: 'MGT601', credits: 3, description: 'Project planning and execution', status: 'available' },
                    { name: 'Internship', code: 'INT601', credits: 4, description: 'Professional work experience', status: 'available' }
                ],
                8: [
                    { name: 'Capstone Project', code: 'CAP701', credits: 6, description: 'Integrated business solution project', status: 'available' },
                    { name: 'Advanced Strategic Management', code: 'MGT701', credits: 3, description: 'Strategic implementation and control', status: 'available' },
                    { name: 'Global Business Strategy', code: 'BUS701', credits: 3, description: 'International business strategy', status: 'available' },
                    { name: 'Innovation Management', code: 'MGT702', credits: 2, description: 'Managing innovation and creativity', status: 'available' },
                    { name: 'Elective II', code: 'BUS702', credits: 3, description: 'Advanced business specialization', status: 'available' }
                ]
            },
            'BSAI': {
                1: [
                    { name: 'Introduction to AI', code: 'AI101', credits: 4, description: 'Fundamentals of artificial intelligence', status: 'available' },
                    { name: 'Programming for AI', code: 'CS101', credits: 4, description: 'Python programming for AI applications', status: 'available' },
                    { name: 'Linear Algebra', code: 'MATH101', credits: 3, description: 'Vectors, matrices, and linear transformations', status: 'available' },
                    { name: 'Calculus I', code: 'MATH102', credits: 3, description: 'Differential and integral calculus', status: 'available' },
                    { name: 'Islamic Studies', code: 'ISL101', credits: 3, description: 'Introduction to Islamic principles', status: 'available' }
                ],
                2: [
                    { name: 'Machine Learning Basics', code: 'AI102', credits: 4, description: 'Supervised and unsupervised learning', status: 'available' },
                    { name: 'Data Structures for AI', code: 'CS102', credits: 4, description: 'Efficient data structures for AI algorithms', status: 'available' },
                    { name: 'Statistics for AI', code: 'STAT101', credits: 3, description: 'Statistical methods in machine learning', status: 'available' },
                    { name: 'Probability Theory', code: 'MATH201', credits: 3, description: 'Probability distributions and inference', status: 'available' },
                    { name: 'Pakistan Studies', code: 'PAK101', credits: 3, description: 'History and culture of Pakistan', status: 'available' }
                ],
                3: [
                    { name: 'Deep Learning', code: 'AI201', credits: 4, description: 'Neural networks and deep architectures', status: 'available' },
                    { name: 'Computer Vision', code: 'AI202', credits: 4, description: 'Image processing and pattern recognition', status: 'available' },
                    { name: 'Algorithms for AI', code: 'CS201', credits: 3, description: 'Search and optimization algorithms', status: 'available' },
                    { name: 'Database Systems', code: 'CS202', credits: 3, description: 'Data management for AI applications', status: 'available' },
                    { name: 'Technical Writing', code: 'ENG201', credits: 3, description: 'Scientific and technical communication', status: 'available' }
                ],
                4: [
                    { name: 'Natural Language Processing', code: 'AI301', credits: 4, description: 'Text analysis and language understanding', status: 'available' },
                    { name: 'Reinforcement Learning', code: 'AI302', credits: 4, description: 'Learning through interaction and rewards', status: 'available' },
                    { name: 'Data Mining', code: 'CS301', credits: 3, description: 'Knowledge discovery in large datasets', status: 'available' },
                    { name: 'Software Engineering', code: 'CS302', credits: 3, description: 'Software development for AI systems', status: 'available' },
                    { name: 'Ethics in AI', code: 'AI303', credits: 3, description: 'Ethical considerations in AI development', status: 'available' }
                ],
                5: [
                    { name: 'Advanced Machine Learning', code: 'AI401', credits: 4, description: 'Ensemble methods and advanced techniques', status: 'available' },
                    { name: 'Robotics', code: 'AI402', credits: 4, description: 'Autonomous systems and robot control', status: 'available' },
                    { name: 'Big Data Analytics', code: 'CS401', credits: 3, description: 'Processing and analyzing large datasets', status: 'available' },
                    { name: 'Cloud Computing for AI', code: 'CS402', credits: 3, description: 'Scalable AI systems in the cloud', status: 'available' },
                    { name: 'Human-AI Interaction', code: 'AI403', credits: 3, description: 'Designing AI systems for human use', status: 'available' }
                ],
                6: [
                    { name: 'AI in Healthcare', code: 'AI501', credits: 3, description: 'Medical AI applications and challenges', status: 'available' },
                    { name: 'Autonomous Systems', code: 'AI502', credits: 4, description: 'Self-driving cars and autonomous agents', status: 'available' },
                    { name: 'Explainable AI', code: 'AI503', credits: 3, description: 'Interpretable machine learning models', status: 'available' },
                    { name: 'AI Security', code: 'AI504', credits: 3, description: 'Adversarial attacks and defenses', status: 'available' },
                    { name: 'Research Methodology', code: 'RES501', credits: 4, description: 'AI research methods and evaluation', status: 'available' }
                ],
                7: [
                    { name: 'Final Year Project I', code: 'AI601', credits: 6, description: 'AI research and development project', status: 'available' },
                    { name: 'Advanced Deep Learning', code: 'AI602', credits: 4, description: 'Cutting-edge neural network architectures', status: 'available' },
                    { name: 'AI for Business', code: 'AI603', credits: 3, description: 'Commercial AI applications', status: 'available' },
                    { name: 'Elective I', code: 'AI604', credits: 4, description: 'Specialized AI topic', status: 'available' }
                ],
                8: [
                    { name: 'Final Year Project II', code: 'AI701', credits: 6, description: 'Project completion and presentation', status: 'available' },
                    { name: 'AI Entrepreneurship', code: 'AI702', credits: 3, description: 'Starting AI-based businesses', status: 'available' },
                    { name: 'Future of AI', code: 'AI703', credits: 3, description: 'Emerging trends and technologies', status: 'available' },
                    { name: 'Professional Development', code: 'AI704', credits: 2, description: 'Career preparation in AI field', status: 'available' },
                    { name: 'Elective II', code: 'AI705', credits: 3, description: 'Advanced AI specialization', status: 'available' }
                ]
            }
        };

        let selectedProgram = null;
        let selectedSemester = null;

        // Program selection functionality
        document.addEventListener('DOMContentLoaded', function() {
            const programCards = document.querySelectorAll('.program-card');
            const semesterSelection = document.getElementById('semesterSelection');
            const coursesSection = document.getElementById('coursesSection');

            programCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove selected class from all cards
                    programCards.forEach(c => c.classList.remove('selected'));
                    
                    // Add selected class to clicked card
                    this.classList.add('selected');
                    
                    selectedProgram = this.dataset.program;
                    selectedSemester = null;
                    
                    // Show semester selection
                    showSemesterSelection();
                    
                    // Hide courses section
                    coursesSection.style.display = 'none';
                });
            });
        });

        function showSemesterSelection() {
            const semesterSelection = document.getElementById('semesterSelection');
            const semesterGrid = document.getElementById('semesterGrid');
            
            // Clear previous semesters
            semesterGrid.innerHTML = '';
            
            // Get number of semesters based on program
            const maxSemesters = selectedProgram === 'BBA' ? 8 : 8; // All programs have 8 semesters
            
            // Create semester buttons
            for (let i = 1; i <= maxSemesters; i++) {
                const semesterBtn = document.createElement('div');
                semesterBtn.className = 'semester-btn';
                semesterBtn.textContent = `Semester ${i}`;
                semesterBtn.dataset.semester = i;
                
                semesterBtn.addEventListener('click', function() {
                    // Remove selected class from all semester buttons
                    document.querySelectorAll('.semester-btn').forEach(btn => {
                        btn.classList.remove('selected');
                    });
                    
                    // Add selected class to clicked button
                    this.classList.add('selected');
                    
                    selectedSemester = parseInt(this.dataset.semester);
                    
                    // Show courses for selected program and semester
                    showCourses();
                });
                
                semesterGrid.appendChild(semesterBtn);
            }
            
            // Show semester selection
            semesterSelection.style.display = 'block';
        }

        function showCourses() {
            const coursesSection = document.getElementById('coursesSection');
            const coursesGrid = document.getElementById('coursesGrid');
            
            // Clear previous courses
            coursesGrid.innerHTML = '';
            
            // Get courses for selected program and semester
            const courses = courseData[selectedProgram]?.[selectedSemester] || [];
            
            if (courses.length === 0) {
                coursesGrid.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>No Courses Available</h3>
                        <p>No courses are currently available for ${selectedProgram} Semester ${selectedSemester}</p>
                    </div>
                `;
            } else {
                courses.forEach(course => {
                    const courseCard = document.createElement('div');
                    courseCard.className = 'course-card';
                    courseCard.innerHTML = `
                        <div class="course-header">
                            <div class="course-info">
                                <h4>${course.name}</h4>
                                <div class="course-code">${course.code}</div>
                            </div>
                            <div class="course-credits">${course.credits} Credits</div>
                        </div>
                        <div class="course-description">${course.description}</div>
                        <div class="course-actions">
                            <button class="enroll-btn" onclick="enrollInCourse('${course.code}', '${course.name}')">
                                <i class="fas fa-plus"></i> Enroll
                            </button>
                            <span class="course-status status-${course.status}">${course.status.charAt(0).toUpperCase() + course.status.slice(1)}</span>
                        </div>
                    `;
                    coursesGrid.appendChild(courseCard);
                });
            }
            
            // Show courses section
            coursesSection.style.display = 'block';
        }

        function enrollInCourse(courseCode, courseName) {
            // Here you would typically make an AJAX call to enroll the student
            alert(`Successfully enrolled in ${courseName} (${courseCode})!`);
            
            // Update button state
            event.target.innerHTML = '<i class="fas fa-check"></i> Enrolled';
            event.target.disabled = true;
            event.target.style.background = '#10b981';
        }
    </script>
</body>
</html>