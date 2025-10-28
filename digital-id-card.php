<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Card</title>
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

        .photo-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 40px 0;
        }

        .photo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .photo-placeholder:hover {
            background: #a0aec0;
        }

        .photo-placeholder i {
            font-size: 40px;
            color: #718096;
        }

        .photo-input {
            display: none;
        }

        .photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .generate-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .auto-generate {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .auto-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .admin-request {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }

        .admin-request:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.3);
        }

        .generate-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .id-card-preview {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .id-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .id-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .id-header {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .university-name {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-title {
            font-size: 12px;
            opacity: 0.9;
        }

        .id-content {
            display: flex;
            gap: 15px;
            position: relative;
            z-index: 2;
        }

        .id-photo {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .id-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .id-details {
            flex: 1;
        }

        .id-field {
            margin-bottom: 8px;
        }

        .id-field-label {
            font-size: 10px;
            opacity: 0.8;
            margin-bottom: 2px;
        }

        .id-field-value {
            font-size: 12px;
            font-weight: 600;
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
            
            <h1 class="page-title">Student Card</h1>
        </div>

        <div class="form-container">
            <form id="idCardForm">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-input" id="fullName" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-input" id="studentId" placeholder="Enter your student ID" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Section</label>
                    <select class="form-input" id="section" required>
                        <option value="">Select Section</option>
                        <option value="A">Section A</option>
                        <option value="B">Section B</option>
                        <option value="C">Section C</option>
                        <option value="D">Section D</option>
                        <option value="E">Section E</option>
                        <option value="F">Section F</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Batch</label>
                    <select class="form-input" id="batch" required>
                        <option value="">Select Batch</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                        <option value="2020">2020</option>
                        <option value="2019">2019</option>
                        <option value="2018">2018</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Program</label>
                    <select class="form-input" id="program" required>
                        <option value="">Select Program</option>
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

                <div class="photo-upload">
                    <div class="photo-placeholder" onclick="document.getElementById('photoInput').click()">
                        <i class="fas fa-camera" id="cameraIcon"></i>
                        <img id="photoPreview" class="photo-preview" style="display: none;">
                    </div>
                    <input type="file" id="photoInput" class="photo-input" accept="image/*" onchange="handlePhotoUpload(event)">
                </div>

                <div class="button-group">
                    <button type="button" class="generate-btn auto-generate" id="autoGenerateBtn" onclick="generateAutomatically()">
                        <i class="fas fa-magic"></i> Generate Automatically
                    </button>
                    
                    <button type="button" class="generate-btn admin-request" id="adminRequestBtn" onclick="sendAdminRequest()">
                        <i class="fas fa-paper-plane"></i> Send Request to Admin
                    </button>
                </div>
            </form>

            <div class="id-card-preview" id="idCardPreview">
                <div class="id-card">
                    <div class="id-header">
                        <div class="university-name">UNIVERSITY NAME</div>
                        <div class="card-title">STUDENT CARD</div>
                    </div>
                    <div class="id-content">
                        <div class="id-photo">
                            <img id="cardPhoto" src="" alt="Student Photo" style="display: none;">
                            <i class="fas fa-user" id="cardPhotoPlaceholder" style="font-size: 30px; color: rgba(255,255,255,0.7);"></i>
                        </div>
                        <div class="id-details">
                            <div class="id-field">
                                <div class="id-field-label">NAME</div>
                                <div class="id-field-value" id="cardName">-</div>
                            </div>
                            <div class="id-field">
                                <div class="id-field-label">STUDENT ID</div>
                                <div class="id-field-value" id="cardStudentId">-</div>
                            </div>
                            <div class="id-field">
                                <div class="id-field-label">SECTION</div>
                                <div class="id-field-value" id="cardSection">-</div>
                            </div>
                            <div class="id-field">
                                <div class="id-field-label">BATCH</div>
                                <div class="id-field-value" id="cardBatch">-</div>
                            </div>
                            <div class="id-field">
                                <div class="id-field-label">PROGRAM</div>
                                <div class="id-field-value" id="cardProgram">-</div>
                            </div>
                            <div class="id-field">
                                <div class="id-field-label">SEMESTER</div>
                                <div class="id-field-value" id="cardSemester">-</div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="download-btn" onclick="downloadCard()">
                    <i class="fas fa-download"></i> Download ID Card
                </button>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.location.href = 'dashboard.php';
        }

        function handlePhotoUpload(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const photoPreview = document.getElementById('photoPreview');
                    const cameraIcon = document.getElementById('cameraIcon');
                    
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                    cameraIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        function generateAutomatically() {
            const fullName = document.getElementById('fullName').value;
            const studentId = document.getElementById('studentId').value;
            const section = document.getElementById('section').value;
            const batch = document.getElementById('batch').value;
            const program = document.getElementById('program').value;
            const semester = document.getElementById('semester').value;
            const photoPreview = document.getElementById('photoPreview');
            
            if (!fullName || !studentId || !section || !batch || !program || !semester) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Show loading state
            const autoBtn = document.getElementById('autoGenerateBtn');
            const originalText = autoBtn.innerHTML;
            autoBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
            autoBtn.disabled = true;
            
            // Simulate processing time
            setTimeout(() => {
                // Update card preview
                document.getElementById('cardName').textContent = fullName.toUpperCase();
                document.getElementById('cardStudentId').textContent = studentId;
                document.getElementById('cardSection').textContent = section.toUpperCase();
                document.getElementById('cardBatch').textContent = batch;
                document.getElementById('cardProgram').textContent = program;
                document.getElementById('cardSemester').textContent = semester + (semester == 1 ? 'st' : semester == 2 ? 'nd' : semester == 3 ? 'rd' : 'th') + ' Semester';
                
                // Update photo in card
                const cardPhoto = document.getElementById('cardPhoto');
                const cardPhotoPlaceholder = document.getElementById('cardPhotoPlaceholder');
                
                if (photoPreview.src && photoPreview.style.display !== 'none') {
                    cardPhoto.src = photoPreview.src;
                    cardPhoto.style.display = 'block';
                    cardPhotoPlaceholder.style.display = 'none';
                }
                
                // Show the generated card
                document.getElementById('idCardPreview').style.display = 'block';
                
                // Reset button
                autoBtn.innerHTML = originalText;
                autoBtn.disabled = false;
                
                // Scroll to the card
                document.getElementById('idCardPreview').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Show success message
                alert('ID Card generated successfully!');
            }, 1500);
        }

        function sendAdminRequest() {
            const fullName = document.getElementById('fullName').value;
            const studentId = document.getElementById('studentId').value;
            const section = document.getElementById('section').value;
            const batch = document.getElementById('batch').value;
            const program = document.getElementById('program').value;
            const semester = document.getElementById('semester').value;
            
            if (!fullName || !studentId || !section || !batch || !program || !semester) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Show loading state
            const adminBtn = document.getElementById('adminRequestBtn');
            const originalText = adminBtn.innerHTML;
            adminBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending Request...';
            adminBtn.disabled = true;
            
            // Simulate sending request to admin
            setTimeout(() => {
                // Reset button
                adminBtn.innerHTML = originalText;
                adminBtn.disabled = false;
                
                // Show success message
                alert('Request sent to admin successfully! You will receive your ID card within 2-3 business days via email.');
                
                // Optionally clear the form
                if (confirm('Would you like to clear the form?')) {
                    document.getElementById('idCardForm').reset();
                    document.getElementById('photoPreview').style.display = 'none';
                    document.getElementById('cameraIcon').style.display = 'block';
                }
            }, 2000);
        }

        function downloadCard() {
            // Simulate download functionality
            const studentName = document.getElementById('fullName').value;
            const fileName = `${studentName.replace(/\s+/g, '_')}_ID_Card.pdf`;
            
            // Create a temporary link for download simulation
            const link = document.createElement('a');
            link.href = '#';
            link.download = fileName;
            
            // Show success message
            alert(`ID Card would be downloaded as: ${fileName}`);
        }

        // Auto-fill demo data for testing
        function fillDemoData() {
            document.getElementById('fullName').value = 'John Smith';
            document.getElementById('studentId').value = 'STU2024001';
            document.getElementById('section').value = 'A';
            document.getElementById('batch').value = '2024';
            document.getElementById('program').value = 'BSCS';
            document.getElementById('semester').value = '3';
        }

        // Uncomment the line below to auto-fill demo data for testing
        // fillDemoData();
    </script>
</body>
</html>