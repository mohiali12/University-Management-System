<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results - EduMate</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .search-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }

        .search-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .input-group {
            position: relative;
            width: 100%;
            max-width: 400px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .input-group input:focus {
            outline: none;
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .input-group label {
            position: absolute;
            top: -10px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 0 10px;
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
        }

        .search-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .search-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            color: #667eea;
        }

        .loading i {
            font-size: 2rem;
            animation: spin 1s linear infinite;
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
        
        @keyframes slideInFromBottom {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .results-container {
            display: none;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .student-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .student-info h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .student-info p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .results-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .results-table td {
            padding: 15px;
            border-bottom: 1px solid #e1e5e9;
        }

        .results-table tr:hover {
            background: #f8f9fa;
        }

        .grade {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .grade.A { background: #d4edda; color: #155724; }
        .grade.B { background: #cce5ff; color: #004085; }
        .grade.C { background: #fff3cd; color: #856404; }
        .grade.D { background: #f8d7da; color: #721c24; }
        .grade.F { background: #f5c6cb; color: #721c24; }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .summary-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e1e5e9;
        }

        .summary-card h3 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .summary-card p {
            color: #6c757d;
            font-weight: 500;
        }

        .error-message {
            display: none;
            background: #f8d7da;
            color: #721c24;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .nav-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .dashboard-container {
            min-height: 100vh;
            background: transparent;
            position: relative;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            width: 100%;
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
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.1),
                0 1px 2px rgba(0, 0, 0, 0.06);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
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
            margin-right: 12px;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1px;
            line-height: 1.2;
        }
        
        .user-role {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            opacity: 0.8;
            line-height: 1.2;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            letter-spacing: 0.025em;
            min-width: auto;
            width: auto;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            background: linear-gradient(135deg, #dc2626, #b91c1c);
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
        
        .logo-text {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 40px;
            height: 32px;
            object-fit: contain;
        }

        .graduation-cap {
            width: 30px !important;
            height: 30px !important;
            margin-right: 5px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #764ba2;
        }

        .main-content {
            margin-top: 80px;
        }

        .back-btn {
            display: none;
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .search-card, .results-container {
                padding: 20px;
            }

            .header h1 {
                font-size: 2rem;
            }

            .results-table {
                font-size: 14px;
            }

            .results-table th,
            .results-table td {
                padding: 10px 8px;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="logo">
                    <img src="Edumate.png" alt="Edumate Logo" style="width: 280px; height: 168px; object-fit: contain;">
                </div>
                <div class="header-content">
                    <h1 class="header-title">
                        <span class="brand-subtitle"></span>
                    </h1>
                </div>
            </div>
            
            <div class="header-nav">
                <nav class="top-nav-buttons">
                    <a href="dashboard.php" class="nav-btn">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="courses.php" class="nav-btn">
                        <i class="fas fa-book"></i>
                        <span>Courses</span>
                    </a>
                    <a href="schedule-management.php" class="nav-btn">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                    <a href="result.php" class="nav-btn active">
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
                    <span class="user-name">Student</span>
                    <span class="user-role">Student</span>
                </div>
                <button class="logout-btn" onclick="window.location.href='php/logout.php'">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>

    <div class="main-content">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> Student Results</h1>
                <p>Enter your Student ID to view your academic results</p>
            </div>

        <div class="search-card">
            <form class="search-form" id="searchForm">
                <div class="input-group">
                    <label for="studentId">Student ID</label>
                    <input type="text" id="studentId" name="studentId" placeholder="Enter your Student ID (e.g., STU001)" required>
                </div>
                <button type="submit" class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i>
                    Search Results
                </button>
            </form>

            <div class="loading" id="loading">
                <i class="fas fa-spinner"></i>
                <p>Loading your results...</p>
            </div>

            <div class="error-message" id="errorMessage"></div>
        </div>

        <div class="results-container" id="resultsContainer">
            <div class="student-info" id="studentInfo">
                <!-- Student information will be populated here -->
            </div>

            <h3 style="color: #667eea; margin-bottom: 20px;">
                <i class="fas fa-graduation-cap"></i> Academic Results
            </h3>

            <table class="results-table" id="resultsTable">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Exam Type</th>
                        <th>Marks Obtained</th>
                        <th>Total Marks</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="resultsTableBody">
                    <!-- Results will be populated here -->
                </tbody>
            </table>

            <div class="summary-cards" id="summaryCards">
                <!-- Summary cards will be populated here -->
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentId').value.trim();
            if (!studentId) {
                showError('Please enter a valid Student ID');
                return;
            }

            await searchResults(studentId);
        });

        async function searchResults(studentId) {
            const searchBtn = document.getElementById('searchBtn');
            const loading = document.getElementById('loading');
            const errorMessage = document.getElementById('errorMessage');
            const resultsContainer = document.getElementById('resultsContainer');

            // Show loading state
            searchBtn.disabled = true;
            loading.style.display = 'block';
            errorMessage.style.display = 'none';
            resultsContainer.style.display = 'none';

            try {
                const response = await fetch('php/result-api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'getStudentResults',
                        student_id: studentId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    displayResults(data.student, data.results, data.summary);
                } else {
                    showError(data.message || 'No results found for this Student ID');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('An error occurred while fetching results. Please try again.');
            } finally {
                searchBtn.disabled = false;
                loading.style.display = 'none';
            }
        }

        function displayResults(student, results, summary) {
            const studentInfo = document.getElementById('studentInfo');
            const resultsTableBody = document.getElementById('resultsTableBody');
            const summaryCards = document.getElementById('summaryCards');
            const resultsContainer = document.getElementById('resultsContainer');

            // Display student information
            studentInfo.innerHTML = `
                <h2>${student.name}</h2>
                <p><strong>Student ID:</strong> ${student.student_id}</p>
                <p><strong>Program:</strong> ${student.program || 'N/A'}</p>
                <p><strong>Department:</strong> ${student.department || 'N/A'}</p>
            `;

            // Display results in table
            resultsTableBody.innerHTML = '';
            results.forEach(result => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${result.subject_name}</td>
                    <td>${result.exam_type}</td>
                    <td>${result.marks_obtained}</td>
                    <td>${result.total_marks}</td>
                    <td>${result.percentage}%</td>
                    <td><span class="grade ${result.grade}">${result.grade}</span></td>
                    <td>${result.status}</td>
                `;
                resultsTableBody.appendChild(row);
            });

            // Display summary cards
            summaryCards.innerHTML = `
                <div class="summary-card">
                    <h3>${summary.total_exams}</h3>
                    <p>Total Exams</p>
                </div>
                <div class="summary-card">
                    <h3>${summary.average_percentage}%</h3>
                    <p>Average Percentage</p>
                </div>
                <div class="summary-card">
                    <h3>${summary.total_subjects}</h3>
                    <p>Subjects</p>
                </div>
                <div class="summary-card">
                    <h3>${summary.passed_exams}</h3>
                    <p>Passed Exams</p>
                </div>
            `;

            resultsContainer.style.display = 'block';
            resultsContainer.scrollIntoView({ behavior: 'smooth' });
        }

        function showError(message) {
            const errorMessage = document.getElementById('errorMessage');
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
        }

        // Auto-focus on student ID input
        document.getElementById('studentId').focus();
    </script>
    </div> <!-- Close main-content -->
</body>
</html>