<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Monitoring System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            animation: fadeInPage 0.8s ease-out;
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

        .container {
            max-width: 400px;
            margin: 0 auto;
            background: #f0f2f5;
            min-height: 100vh;
            position: relative;
        }

        .header {
            background: #f0f2f5;
            padding: 20px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 20px;
            color: #2d3748;
            cursor: pointer;
            padding: 8px;
            text-decoration: none;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
        }

        .page-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 30px;
        }

        .content {
            padding: 0 20px;
        }

        .form-container {
            padding: 0 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #667eea;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: white;
            font-size: 16px;
            color: #2d3748;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .performance-results {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-radius: 15px;
            border: 1px solid #0ea5e9;
        }

        .performance-results.show {
            display: block;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .results-title {
            color: #0369a1;
            font-size: 1.2em;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        /* New Performance Display Box Styles */
        .performance-display-box {
            display: flex;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin: 15px 0;
            overflow: hidden;
            height: 80px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .gpa-section {
            flex: 1;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .cgpa-section {
            flex: 1;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .percentage-section {
            flex: 1;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .gpa-label, .cgpa-label {
            font-size: 0.75em;
            font-weight: 500;
            margin-bottom: 3px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gpa-value, .cgpa-value {
            font-size: 1.4em;
            font-weight: 700;
        }

        .percentage-value {
            font-size: 1.8em;
            font-weight: 700;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.9em;
            font-weight: 500;
        }

        .stat-value {
            color: #1e293b;
            font-size: 1.1em;
            font-weight: 600;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 4px;
            transition: width 0.8s ease;
        }

        .grade-indicator {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            color: white;
        }

        .grade-a {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .grade-b {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .grade-c {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        .subject-card {
            background: white;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .subject-name {
            font-size: 0.8em;
            color: #64748b;
            margin-bottom: 5px;
        }

        .subject-grade {
            font-size: 1.1em;
            font-weight: 600;
            color: #1e293b;
        }

        .form-container {
            padding: 30px;
            background: white;
            margin: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 0.9em;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .performance-results {
            margin: 20px;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }

        .performance-results.show {
            opacity: 1;
            transform: translateY(0);
        }

        .results-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .results-title {
            font-size: 1.5em;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .performance-stats {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }

        @media (max-width: 480px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .content {
                padding: 20px 15px;
            }

            .form-container {
                margin: 10px;
                padding: 20px;
            }

            .performance-results {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="logo-text">EduMate</span>
            </div>
            
            <h1 class="page-title">Student Monitoring System</h1>
        </div>

        <div class="form-container">
            <form id="studentForm">
                <div class="form-group">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-input" id="studentId" placeholder="Enter your student ID" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <select class="form-input" id="semester" required>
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

                <button type="submit" class="submit-btn" id="submitBtn">
                    Submit
                </button>
            </form>
        </div>

        <!-- Performance Results Section -->
        <div class="performance-results" id="performanceResults">
            <div class="results-header">
                <h2 class="results-title">Performance Overview</h2>
                <div class="grade-indicator" id="currentGrade">A</div>
            </div>

            <!-- New Performance Display Box -->
            <div class="performance-display-box">
                <div class="gpa-section">
                    <div class="gpa-label">GPA</div>
                    <div class="gpa-value" id="gpaValue">3.8</div>
                </div>
                <div class="percentage-section">
                    <div class="percentage-value" id="percentageValue">85%</div>
                </div>
                <div class="cgpa-section">
                    <div class="cgpa-label">CGPA</div>
                    <div class="cgpa-value" id="cgpaValue">3.75</div>
                </div>
            </div>

            <div class="subjects-grid" id="subjectsGrid">
                <!-- Subject cards will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentId').value;
            
            if (studentId) {
                showPerformanceResults(studentId);
            }
        });

        function showPerformanceResults(studentId) {
            // Generate sample performance data (using default program for demo)
            const performanceData = generatePerformanceData('Computer Science');
            
            // Show results section
            const resultsSection = document.getElementById('performanceResults');
            resultsSection.classList.add('show');
            
            // Update the new performance display box values
            const gpaElement = document.getElementById('gpaValue');
            const cgpaElement = document.getElementById('cgpaValue');
            const percentageElement = document.getElementById('percentageValue');
            
            if (gpaElement) gpaElement.textContent = performanceData.gpa || '3.8';
            if (cgpaElement) cgpaElement.textContent = performanceData.cgpa;
            if (percentageElement) percentageElement.textContent = Math.round(performanceData.cgpa / 4 * 100) + '%';
            
            // Update grade indicator
            const gradeElement = document.getElementById('currentGrade');
            if (gradeElement) {
                gradeElement.textContent = performanceData.currentGrade;
                gradeElement.className = 'grade-indicator ' + getGradeClass(performanceData.currentGrade);
            }
            
            // Populate subjects if grid exists
            const subjectsGrid = document.getElementById('subjectsGrid');
            if (subjectsGrid) {
                populateSubjects(performanceData.subjects);
            }
            
            // Scroll to results
            resultsSection.scrollIntoView({ behavior: 'smooth' });
        }

        function generatePerformanceData(program) {
            const subjects = getSubjectsByProgram(program);
            const cgpa = (Math.random() * 1.5 + 2.5).toFixed(2); // 2.5 to 4.0
            const attendance = Math.floor(Math.random() * 20 + 80); // 80% to 100%
            const completedCredits = Math.floor(Math.random() * 40 + 60); // 60 to 100
            const totalCredits = 120;
            
            let currentGrade = 'C';
            if (cgpa >= 3.7) currentGrade = 'A';
            else if (cgpa >= 3.0) currentGrade = 'B';
            
            return {
                cgpa: parseFloat(cgpa),
                attendance: attendance,
                completedCredits: completedCredits,
                totalCredits: totalCredits,
                currentGrade: currentGrade,
                subjects: subjects
            };
        }

        function getSubjectsByProgram(program) {
            const subjectSets = {
                'Computer Science': ['Programming', 'Data Structures', 'Algorithms', 'Database'],
                'Software Engineering': ['Software Design', 'Testing', 'Project Mgmt', 'DevOps'],
                'Business Administration': ['Marketing', 'Finance', 'Management', 'Economics'],
                'Electrical Engineering': ['Circuits', 'Electronics', 'Power Systems', 'Control'],
                'Civil Engineering': ['Structures', 'Materials', 'Hydraulics', 'Surveying'],
                'Psychology': ['Cognitive Psych', 'Social Psych', 'Research Methods', 'Statistics'],
                'English Literature': ['Poetry', 'Drama', 'Fiction', 'Criticism'],
                'Mathematics': ['Calculus', 'Algebra', 'Statistics', 'Geometry']
            };
            
            const subjects = subjectSets[program] || ['Subject 1', 'Subject 2', 'Subject 3', 'Subject 4'];
            
            return subjects.map(subject => ({
                name: subject,
                grade: ['A', 'A-', 'B+', 'B', 'B-', 'C+'][Math.floor(Math.random() * 6)]
            }));
        }

        function getGradeClass(grade) {
            if (grade === 'A') return 'grade-a';
            if (grade === 'B') return 'grade-b';
            return 'grade-c';
        }

        function populateSubjects(subjects) {
            const grid = document.getElementById('subjectsGrid');
            grid.innerHTML = '';
            
            subjects.forEach(subject => {
                const subjectCard = document.createElement('div');
                subjectCard.className = 'subject-card';
                subjectCard.innerHTML = `
                    <div class="subject-name">${subject.name}</div>
                    <div class="subject-grade">${subject.grade}</div>
                `;
                grid.appendChild(subjectCard);
            });
        }
    </script>
</body>
</html>