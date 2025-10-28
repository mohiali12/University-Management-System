<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admit Card</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            background: #e2e8f0;
            font-size: 16px;
            color: #2d3748;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            background: #cbd5e0;
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: #a0aec0;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .admit-card-preview {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .admit-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px 20px;
            position: relative;
            overflow: hidden;
        }

        .admit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .university-name {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 10px;
        }

        .exam-session {
            font-size: 14px;
            color: #718096;
        }

        .student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .exam-details {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }

        .exam-table {
            width: 100%;
            border-collapse: collapse;
        }

        .exam-table th,
        .exam-table td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .exam-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #2d3748;
        }

        .exam-table td {
            color: #4a5568;
        }

        .instructions {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .instructions-title {
            font-size: 12px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .instructions-list {
            font-size: 11px;
            color: #718096;
            line-height: 1.4;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #a0aec0;
        }

        .download-btn {
            width: 100%;
            padding: 12px;
            background: #48bb78;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .download-btn:hover {
            background: #38a169;
            transform: translateY(-1px);
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
            }
            
            .student-info {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <button class="back-btn" onclick="goBack()">
                <i class="fas fa-arrow-left"></i>
            </button>
            
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="logo-text">EduMate</span>
            </div>
            
            <h1 class="page-title">Admit Card</h1>
        </div>

        <div class="form-container">
            <form id="admitCardForm">
                <div class="form-group">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-input" id="studentId" placeholder="Enter your student ID" required>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    Submit
                </button>
            </form>

            <div class="admit-card-preview" id="admitCardPreview">
                <div class="admit-card">
                    <div class="card-header">
                        <div class="university-name">UNIVERSITY OF EXCELLENCE</div>
                        <div class="card-title">EXAMINATION ADMIT CARD</div>
                        <div class="exam-session">Final Semester Examination - 2024</div>
                    </div>

                    <div class="student-info">
                        <div class="info-item">
                            <div class="info-label">Student ID</div>
                            <div class="info-value" id="cardStudentId">-</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Exam Center</div>
                            <div class="info-value">Main Campus - Block A</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Roll Number</div>
                            <div class="info-value" id="rollNumber">-</div>
                        </div>
                    </div>

                    <div class="exam-details">
                        <div class="section-title">Examination Schedule</div>
                        <table class="exam-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Time</th>
                                    <th>Room</th>
                                </tr>
                            </thead>
                            <tbody id="examSchedule">
                                <tr>
                                    <td>Dec 15, 2024</td>
                                    <td>Mathematics</td>
                                    <td>09:00 AM</td>
                                    <td>A-101</td>
                                </tr>
                                <tr>
                                    <td>Dec 17, 2024</td>
                                    <td>Physics</td>
                                    <td>02:00 PM</td>
                                    <td>A-102</td>
                                </tr>
                                <tr>
                                    <td>Dec 19, 2024</td>
                                    <td>Chemistry</td>
                                    <td>09:00 AM</td>
                                    <td>A-103</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="instructions">
                        <div class="instructions-title">Important Instructions:</div>
                        <div class="instructions-list">
                            • Bring this admit card to the examination hall<br>
                            • Arrive 30 minutes before the exam time<br>
                            • Carry a valid photo ID along with this admit card<br>
                            • Mobile phones are strictly prohibited in the exam hall
                        </div>
                    </div>

                    <div class="card-footer">
                        <div>Generated on: <span id="generatedDate"></span></div>
                        <div>Signature: _______________</div>
                    </div>
                </div>
                
                <button class="download-btn" onclick="downloadAdmitCard()">
                    <i class="fas fa-download"></i> Download Admit Card
                </button>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.location.href = 'dashboard.php';
        }

        document.getElementById('admitCardForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentId').value;
            
            if (!studentId) {
                alert('Please enter your student ID');
                return;
            }
            
            // Update admit card preview
            document.getElementById('cardStudentId').textContent = studentId;
            
            // Generate roll number based on student ID
            const rollNumber = 'R' + studentId.slice(-6).padStart(6, '0');
            document.getElementById('rollNumber').textContent = rollNumber;
            
            // Set generated date
            const now = new Date();
            document.getElementById('generatedDate').textContent = now.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            
            // Update exam schedule with default schedule
            updateExamSchedule('default');
            
            // Show the generated admit card
            document.getElementById('admitCardPreview').style.display = 'block';
            
            // Scroll to the admit card
            document.getElementById('admitCardPreview').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        });

        function updateExamSchedule(program) {
            const schedules = {
                'Computer Science': [
                    { date: 'Dec 15, 2024', subject: 'Data Structures', time: '09:00 AM', room: 'CS-101' },
                    { date: 'Dec 17, 2024', subject: 'Database Systems', time: '02:00 PM', room: 'CS-102' },
                    { date: 'Dec 19, 2024', subject: 'Software Engineering', time: '09:00 AM', room: 'CS-103' }
                ],
                'Business Administration': [
                    { date: 'Dec 16, 2024', subject: 'Marketing Management', time: '09:00 AM', room: 'BA-201' },
                    { date: 'Dec 18, 2024', subject: 'Financial Accounting', time: '02:00 PM', room: 'BA-202' },
                    { date: 'Dec 20, 2024', subject: 'Operations Management', time: '09:00 AM', room: 'BA-203' }
                ],
                'Engineering': [
                    { date: 'Dec 15, 2024', subject: 'Mathematics', time: '09:00 AM', room: 'ENG-101' },
                    { date: 'Dec 17, 2024', subject: 'Physics', time: '02:00 PM', room: 'ENG-102' },
                    { date: 'Dec 19, 2024', subject: 'Chemistry', time: '09:00 AM', room: 'ENG-103' }
                ],
                'default': [
                    { date: 'Dec 15, 2024', subject: 'General Studies', time: '09:00 AM', room: 'A-101' },
                    { date: 'Dec 17, 2024', subject: 'Core Subject', time: '02:00 PM', room: 'A-102' },
                    { date: 'Dec 19, 2024', subject: 'Elective', time: '09:00 AM', room: 'A-103' }
                ]
            };

            const schedule = schedules[program] || schedules['default'];
            const tbody = document.getElementById('examSchedule');
            
            tbody.innerHTML = schedule.map(exam => `
                <tr>
                    <td>${exam.date}</td>
                    <td>${exam.subject}</td>
                    <td>${exam.time}</td>
                    <td>${exam.room}</td>
                </tr>
            `).join('');
        }

        function downloadAdmitCard() {
            const studentId = document.getElementById('studentId').value;
            const fileName = `Student_${studentId}_Admit_Card.pdf`;
            
            // Show success message
            alert(`Admit Card would be downloaded as: ${fileName}`);
        }

        // Auto-fill demo data for testing
        function fillDemoData() {
            document.getElementById('studentId').value = 'STU2024001';
        }

        // Uncomment the line below to auto-fill demo data for testing
        // fillDemoData();
    </script>
</body>
</html>