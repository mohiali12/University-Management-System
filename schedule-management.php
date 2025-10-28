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
    <title>Schedule Management - EduMate</title>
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
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background: transparent;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            min-height: 100vh;
            position: relative;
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
        
        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 20px;
            color: #2d3748;
            cursor: pointer;
            padding: 8px;
        }

        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
        }

        .notification-btn {
            background: none;
            border: none;
            font-size: 18px;
            color: #2d3748;
            cursor: pointer;
            padding: 8px;
        }

        .date-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .current-date {
            font-size: 48px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1;
        }

        .current-day {
            font-size: 16px;
            color: #ffffff;
            margin-top: 5px;
        }

        .week-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f7fafc;
            border-radius: 12px;
            padding: 8px;
        }

        .day-item {
            flex: 1;
            text-align: center;
            padding: 12px 8px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .day-item.active {
            background: #667eea;
            color: white;
        }

        .day-item:not(.active) {
            color: #718096;
        }

        .day-item:hover:not(.active) {
            background: #edf2f7;
        }

        .schedule-content {
            padding: 20px;
        }

        .schedule-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .schedule-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
        }

        .time-column {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }

        .course-column {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }

        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .schedule-item {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .time-slot {
            min-width: 60px;
            text-align: left;
        }

        .time-start {
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.2;
        }

        .time-end {
            font-size: 12px;
            color: #ffffff;
            margin-top: 2px;
        }

        .course-card {
            flex: 1;
            padding: 16px;
            border-radius: 12px;
            position: relative;
            color: white;
        }

        .course-card.cs {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }

        .course-card.dm {
            background: linear-gradient(135deg, #ed8936, #dd6b20);
        }

        .course-card.dm2 {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }

        .course-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .course-subtitle {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .course-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            opacity: 0.8;
        }

        .course-room {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .course-status {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .course-menu {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .add-schedule {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .add-schedule:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
            }
            
            .current-date {
                font-size: 40px;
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
                    <a href="schedule-management.php" class="nav-btn active">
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

        <div class="container">
            <div class="date-section" style="text-align: center; margin: 20px 0;">
                <div class="current-date" id="currentDate">06</div>
                <div class="current-day" id="currentDay">Mon, July 2024</div>
            </div>

            <div class="week-navigation">
                <div class="day-item" data-day="04">04</div>
                <div class="day-item" data-day="05">05</div>
                <div class="day-item active" data-day="06">06</div>
                <div class="day-item" data-day="07">07</div>
                <div class="day-item" data-day="08">08</div>
                <div class="day-item" data-day="09">09</div>
                <div class="day-item" data-day="10">10</div>
            </div>

        <div class="schedule-content">
            <div class="schedule-header">
                <span class="time-column">Time</span>
                <span class="course-column">Courses</span>
            </div>

            <div class="schedule-list" id="scheduleList">
                <div class="schedule-item">
                    <div class="time-slot">
                        <div class="time-start">11:35</div>
                        <div class="time-end">13:05</div>
                    </div>
                    <div class="course-card cs">
                        <button class="course-menu">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="course-title">Computer Science</div>
                        <div class="course-subtitle">Database & Data Management</div>
                        <div class="course-details">
                            <div class="course-room">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Room 3 - 04</span>
                            </div>
                            <div class="course-status">
                                <div class="status-dot"></div>
                                <span>Not class today</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-item">
                    <div class="time-slot">
                        <div class="time-start">13:15</div>
                        <div class="time-end">14:45</div>
                    </div>
                    <div class="course-card dm">
                        <button class="course-menu">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="course-title">Digital Marketing</div>
                        <div class="course-subtitle">Marketing Fundamentals</div>
                        <div class="course-details">
                            <div class="course-room">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Room 2 - 05</span>
                            </div>
                            <div class="course-status">
                                <div class="status-dot"></div>
                                <span>Not class today</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-item">
                    <div class="time-slot">
                        <div class="time-start">15:10</div>
                        <div class="time-end">16:40</div>
                    </div>
                    <div class="course-card dm2">
                        <button class="course-menu">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="course-title">Digital Marketing</div>
                        <div class="course-subtitle">Advanced Strategies</div>
                        <div class="course-details">
                            <div class="course-room">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Room 1 - 03</span>
                            </div>
                            <div class="course-status">
                                <div class="status-dot"></div>
                                <span>Class today</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="add-schedule" onclick="addNewSchedule()">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <script>
        function goBack() {
            window.location.href = 'dashboard.php';
        }

        function addNewSchedule() {
            alert('Add new schedule functionality would be implemented here');
        }

        // Initialize current date
        function initializeDate() {
            const now = new Date();
            const options = { 
                month: 'long', 
                year: 'numeric',
                weekday: 'short'
            };
            
            const currentDate = document.getElementById('currentDate');
            const currentDay = document.getElementById('currentDay');
            
            currentDate.textContent = now.getDate().toString().padStart(2, '0');
            currentDay.textContent = now.toLocaleDateString('en-US', options);
        }

        // Handle day navigation
        document.querySelectorAll('.day-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all items
                document.querySelectorAll('.day-item').forEach(i => i.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');
                
                // Update current date display
                const selectedDay = this.getAttribute('data-day');
                document.getElementById('currentDate').textContent = selectedDay;
                
                // Update schedule for selected day (mock implementation)
                updateScheduleForDay(selectedDay);
            });
        });

        function updateScheduleForDay(day) {
            const schedules = {
                '04': [
                    { time: '09:00-10:30', course: 'Mathematics', subtitle: 'Calculus I', room: 'Room 1-02', status: 'Class today', color: 'cs' },
                    { time: '11:00-12:30', course: 'Physics', subtitle: 'Mechanics', room: 'Room 2-01', status: 'Not class today', color: 'dm' }
                ],
                '05': [
                    { time: '10:15-11:45', course: 'English', subtitle: 'Literature', room: 'Room 3-05', status: 'Class today', color: 'dm2' },
                    { time: '14:00-15:30', course: 'Chemistry', subtitle: 'Organic Chemistry', room: 'Room 1-04', status: 'Class today', color: 'cs' }
                ],
                '06': [
                    { time: '11:35-13:05', course: 'Computer Science', subtitle: 'Database & Data Management', room: 'Room 3-04', status: 'Not class today', color: 'cs' },
                    { time: '13:15-14:45', course: 'Digital Marketing', subtitle: 'Marketing Fundamentals', room: 'Room 2-05', status: 'Not class today', color: 'dm' },
                    { time: '15:10-16:40', course: 'Digital Marketing', subtitle: 'Advanced Strategies', room: 'Room 1-03', status: 'Class today', color: 'dm2' }
                ]
            };

            const daySchedule = schedules[day] || schedules['06'];
            const scheduleList = document.getElementById('scheduleList');
            
            scheduleList.innerHTML = daySchedule.map(item => {
                const [startTime, endTime] = item.time.split('-');
                return `
                    <div class="schedule-item">
                        <div class="time-slot">
                            <div class="time-start">${startTime}</div>
                            <div class="time-end">${endTime}</div>
                        </div>
                        <div class="course-card ${item.color}">
                            <button class="course-menu">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="course-title">${item.course}</div>
                            <div class="course-subtitle">${item.subtitle}</div>
                            <div class="course-details">
                                <div class="course-room">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${item.room}</span>
                                </div>
                                <div class="course-status">
                                    <div class="status-dot"></div>
                                    <span>${item.status}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            initializeDate();
        });
    </script>
        </div>
    </div>
</body>
</html>