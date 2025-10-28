<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transcript Request</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            padding: 0;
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
            background: white;
            min-height: 100vh;
            position: relative;
        }

        .header {
            background: white;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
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
            padding: 0 20px 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 16px;
            font-weight: 500;
            color: #6366f1;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: none;
            background: #f8f9fa;
            border-radius: 12px;
            font-size: 16px;
            color: #333;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            background: #f0f0f0;
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: #999;
        }

        .request-textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
            border: 2px solid #e5e7eb;
            background: white;
            padding: 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .request-textarea:focus {
            border-color: #6366f1;
            background: #fefefe;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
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

        /* Success Message */
        .success-message {
            display: none;
            background: #10b981;
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px;
            text-align: center;
            font-weight: 500;
        }

        /* Loading State */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f4f6;
            border-top: 4px solid #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Bottom Navigation Indicator */
        .bottom-indicator {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .indicator-dot {
            width: 8px;
            height: 8px;
            background: #9ca3af;
            border-radius: 50%;
        }

        /* Mobile Responsiveness */
        @media (max-width: 480px) {
            .container {
                max-width: 100%;
            }
            
            .header {
                padding: 12px 15px;
            }
            
            .form-container {
                padding: 0 15px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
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
            
            <h1 class="page-title">Transcript Requests</h1>
        </div>

        <!-- Form -->
        <div class="form-container">
            <form id="transcriptForm">
                <!-- Name Field -->
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-input" name="name" placeholder="Enter your full name" required>
                </div>

                <!-- Student ID Field -->
                <div class="form-group">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-input" name="student_id" placeholder="Enter your student ID" required>
                </div>

                <!-- Department Field -->
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select class="form-input" name="department" required>
                        <option value="">Select your department</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Software Engineering">Software Engineering</option>
                        <option value="Information Technology">Information Technology</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Civil Engineering">Civil Engineering</option>
                        <option value="Business Administration">Business Administration</option>
                        <option value="Economics">Economics</option>
                        <option value="Psychology">Psychology</option>
                        <option value="English Literature">English Literature</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Physics">Physics</option>
                        <option value="Chemistry">Chemistry</option>
                        <option value="Biology">Biology</option>
                    </select>
                </div>

                <!-- Semester Field -->
                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <select class="form-input" name="semester" required>
                        <option value="">Select your semester</option>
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

                <!-- Batch Field -->
                <div class="form-group">
                    <label class="form-label">Batch</label>
                    <input type="text" class="form-input" name="batch" placeholder="Enter your batch" required>
                </div>

                <!-- Request Field -->
                <div class="form-group">
                    <label class="form-label">Request</label>
                    <textarea class="request-textarea" name="request" placeholder="Please describe your transcript request details..." required></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">Submit</button>
            </form>

            <!-- Loading State -->
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p>Submitting your transcript request...</p>
            </div>

            <!-- Success Message -->
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                Transcript request submitted successfully!
            </div>
        </div>

        <!-- Bottom Navigation Indicator -->
        <div class="bottom-indicator">
            <div class="indicator-dot"></div>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        // Form submission
        document.getElementById('transcriptForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const loading = document.getElementById('loading');
            const successMessage = document.getElementById('successMessage');
            const submitBtn = document.querySelector('.submit-btn');
            
            // Validate form
            const name = formData.get('name').trim();
            const studentId = formData.get('student_id').trim();
            const department = formData.get('department').trim();
            const semester = formData.get('semester').trim();
            const batch = formData.get('batch').trim();
            const request = formData.get('request').trim();
            
            if (!name || !studentId || !department || !semester || !batch || !request) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Show loading state
            this.style.display = 'none';
            loading.style.display = 'block';
            
            // Simulate form submission
            setTimeout(() => {
                loading.style.display = 'none';
                successMessage.style.display = 'block';
                
                // Reset form after success
                setTimeout(() => {
                    this.reset();
                    successMessage.style.display = 'none';
                    this.style.display = 'block';
                }, 3000);
            }, 2000);
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Focus on first input
            document.querySelector('input[name="name"]').focus();
            
            // Auto-resize textarea
            const textarea = document.querySelector('.request-textarea');
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.max(120, this.scrollHeight) + 'px';
            });
        });

        // Add some interactivity to form inputs
        document.querySelectorAll('.form-input, .request-textarea').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>