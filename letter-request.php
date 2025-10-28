<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Letter Requests - EduMate</title>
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
            padding: 20px;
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

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .back-btn {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(45, 55, 72, 0.1);
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-50%);
            box-shadow: 0 4px 12px rgba(45, 55, 72, 0.15);
        }

        .back-btn i {
            color: #2d3748;
            font-size: 18px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #718096;
            font-size: 16px;
        }

        .letter-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .letter-option {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #2d3748;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .letter-option:hover {
            background: #edf2f7;
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .letter-text {
            font-size: 16px;
            font-weight: 500;
        }

        .letter-icon {
            color: #667eea;
            font-size: 18px;
        }

        .form-container {
            display: none;
            margin-top: 30px;
            padding: 25px;
            background: #f8fafc;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
        }

        .form-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            font-size: 14px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            background: white;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .success-message {
            display: none;
            background: #48bb78;
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            .back-btn {
                top: 20px;
                left: 20px;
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
            <h1 class="page-title">Letter Requests</h1>
            <p class="page-subtitle">Select the type of letter you need</p>
        </div>

        <div class="letter-options">
            <div class="letter-option" onclick="showForm('lor')">
                <span class="letter-text">Recommendation Letter (LOR)</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>

            <div class="letter-option" onclick="showForm('enrollment')">
                <span class="letter-text">Enrollment / Bonafide Certificate</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>

            <div class="letter-option" onclick="showForm('acceptance')">
                <span class="letter-text">Acceptance Letter</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>

            <div class="letter-option" onclick="showForm('graduation')">
                <span class="letter-text">Graduation / Degree Completion Letter</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>

            <div class="letter-option" onclick="showForm('admission')">
                <span class="letter-text">Admission Letter / Offer Letter</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>

            <div class="letter-option" onclick="showForm('noc')">
                <span class="letter-text">No Objection Certificate (NOC)</span>
                <i class="fas fa-chevron-right letter-icon"></i>
            </div>
        </div>

        <div class="form-container" id="letterForm">
            <h3 class="form-title" id="formTitle">Request Letter</h3>
            <form id="requestForm">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-input" id="studentName" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-input" id="studentId" placeholder="Enter your student ID" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Section</label>
                    <select class="form-input" id="section" required>
                        <option value="">Select your section</option>
                        <option value="A">Section A</option>
                        <option value="B">Section B</option>
                        <option value="C">Section C</option>
                        <option value="D">Section D</option>
                        <option value="E">Section E</option>
                        <option value="F">Section F</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Program</label>
                    <select class="form-input" id="program" required>
                        <option value="">Select your program</option>
                        <option value="BSCS">Bachelor of Computer Science (BSCS)</option>
                        <option value="BSSE">Bachelor of Software Engineering (BSSE)</option>
                        <option value="BBA">Bachelor of Business Administration (BBA)</option>
                        <option value="BSAI">Bachelor of Artificial Intelligence (BSAI)</option>
                        <option value="BSMATH">Bachelor of Mathematics (BSMATH)</option>
                        <option value="BSENG">Bachelor of English (BSENG)</option>
                        <option value="MSCS">Master of Computer Science (MSCS)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Batch/Year</label>
                    <select class="form-input" id="batch" required>
                        <option value="">Select your batch</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                        <option value="2020">2020</option>
                        <option value="2019">2019</option>
                        <option value="2018">2018</option>
                        <option value="2017">2017</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <select class="form-input" id="semester" required>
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

                <div class="form-group">
                    <label class="form-label">Purpose/Reason</label>
                    <textarea class="form-textarea" id="purpose" placeholder="Explain the purpose for this letter request" required></textarea>
                </div>

                <div class="form-group" id="additionalFields">
                    <!-- Additional fields will be added based on letter type -->
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
            </form>

            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Your letter request has been submitted successfully!
            </div>
        </div>
    </div>

    <script>
        let currentLetterType = '';

        function goBack() {
            window.location.href = 'dashboard.php';
        }

        function showForm(letterType) {
            currentLetterType = letterType;
            const formContainer = document.getElementById('letterForm');
            const formTitle = document.getElementById('formTitle');
            const additionalFields = document.getElementById('additionalFields');
            
            // Set form title based on letter type
            const titles = {
                'lor': 'Recommendation Letter Request',
                'enrollment': 'Enrollment Certificate Request',
                'acceptance': 'Acceptance Letter Request',
                'graduation': 'Graduation Letter Request',
                'admission': 'Admission Letter Request',
                'noc': 'NOC Request'
            };
            
            formTitle.textContent = titles[letterType] || 'Letter Request';
            
            // Add specific fields based on letter type
            additionalFields.innerHTML = '';
            
            if (letterType === 'lor') {
                additionalFields.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Recommender Name</label>
                        <input type="text" class="form-input" placeholder="Name of the recommending faculty" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Institution/Company</label>
                        <input type="text" class="form-input" placeholder="Where will this letter be sent?" required>
                    </div>
                `;
            } else if (letterType === 'noc') {
                additionalFields.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Activity/Event</label>
                        <input type="text" class="form-input" placeholder="What activity do you need NOC for?" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Duration</label>
                        <input type="text" class="form-input" placeholder="Duration of the activity" required>
                    </div>
                `;
            }
            
            formContainer.style.display = 'block';
            formContainer.scrollIntoView({ behavior: 'smooth' });
        }

        document.getElementById('requestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const studentId = document.getElementById('studentId').value.trim();
            const section = document.getElementById('section').value;
            const program = document.getElementById('program').value;
            const batch = document.getElementById('batch').value;
            const semester = document.getElementById('semester').value;
            const purpose = document.getElementById('purpose').value.trim();
            
            // Validate required fields
            if (!studentId || !section || !program || !batch || !semester || !purpose) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Simulate form submission
            const submitBtn = document.querySelector('.submit-btn');
            const successMessage = document.getElementById('successMessage');
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Request';
                submitBtn.disabled = false;
                successMessage.style.display = 'block';
                
                // Reset form after 3 seconds
                setTimeout(() => {
                    document.getElementById('requestForm').reset();
                    document.getElementById('letterForm').style.display = 'none';
                    successMessage.style.display = 'none';
                }, 3000);
            }, 2000);
        });
    </script>
</body>
</html>