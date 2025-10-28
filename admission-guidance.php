<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Admission Guidance - Iqra University</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 20px rgba(25, 118, 210, 0.3);
        }

        .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) translateX(-5px);
        }

        .header h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .content {
            padding: 40px;
        }

        .page {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .page.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page h2 {
            color: #4f46e5;
            font-size: 1.8em;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page h3 {
            color: #6366f1;
            font-size: 1.3em;
            margin: 25px 0 15px 0;
            padding-left: 20px;
            border-left: 4px solid #4f46e5;
        }

        .page p, .page li {
            line-height: 1.7;
            margin-bottom: 15px;
            color: #374151;
        }

        .page ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .highlight {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border-left: 5px solid #ff9800;
            box-shadow: 0 2px 10px rgba(255, 152, 0, 0.1);
        }

        .info-box {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border-left: 5px solid #1976d2;
            box-shadow: 0 2px 10px rgba(25, 118, 210, 0.1);
        }

        .navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .nav-btn {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            min-width: 120px;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(33, 150, 243, 0.3);
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
            background: linear-gradient(135deg, #42a5f5 0%, #2196f3 100%);
        }

        .nav-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .page-indicator {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #d1d5db;
            transition: all 0.3s ease;
        }

        .dot.active {
            background: #4f46e5;
            transform: scale(1.2);
        }

        .step-number {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2em;
        }

        .ai-robot-image {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 120px;
            height: auto;
            z-index: 1000;
            opacity: 0.8;
            transition: all 0.3s ease;
            cursor: pointer;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .ai-robot-image:hover {
            opacity: 1;
            transform: scale(1.05);
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.3));
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .content {
                padding: 20px;
            }
            
            .navigation {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-btn {
                width: 100%;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 1.8em;
            }

            .ai-robot-image {
                width: 80px;
                bottom: 15px;
                right: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
            <h1>University Admission Guidance</h1>
            <p>Complete guide to Iqra University Islamabad admission process</p>
        </div>

        <div class="content">
            <!-- Page 1: Educational Qualifications & Requirements -->
            <div class="page active" id="page1">
                <h2>
                    <div class="step-number">1</div>
                    Educational Qualifications & Requirements
                </h2>
                
                <h3><i class="fas fa-graduation-cap"></i> Undergraduate/Bachelor's Programs</h3>
                <div class="info-box">
                    <p><strong>Required Qualification:</strong> Intermediate (FSc, ICom, ICS, etc.) or equivalent with a 2nd division or equivalent grade.</p>
                    <p><strong>Minimum Requirement:</strong> At least 2nd division in your previous qualification.</p>
                </div>

                <h3><i class="fas fa-certificate"></i> A-Levels Students</h3>
                <div class="highlight">
                    <p><strong>Course Requirement:</strong> You need to have completed at least three full credit courses.</p>
                    <p><strong>Important:</strong> All O & A level students are required to submit an equivalence certificate (from IBCC) within one month after admission.</p>
                </div>

                <h3><i class="fas fa-book"></i> Subject Requirements</h3>
                <ul>
                    <li><strong>Computing & Engineering:</strong> May require mathematics, physics or other prerequisites</li>
                    <li><strong>Program-Specific:</strong> Always check specific program requirements for your chosen discipline</li>
                    <li><strong>Verification:</strong> Required courses vary according to the chosen discipline</li>
                </ul>

                <h3><i class="fas fa-exchange-alt"></i> Transfer Students ("Standing Admissions")</h3>
                <div class="info-box">
                    <p>If you have studied previously at another HEC recognized institution, you can apply for transfer.</p>
                    <p><strong>Required Documents:</strong> Submit transcripts, syllabi/courses etc. to determine equivalency of credit hours.</p>
                </div>

                <div class="highlight">
                    <h4><i class="fas fa-chart-line"></i> Minimum Marks/Grades</h4>
                    <ul>
                        <li>Typically minimum 2nd division in Intermediate or equivalent</li>
                        <li>For scholarships: At least 45% marks in previous qualification</li>
                        <li>No subject should be less than 40% for scholarship eligibility</li>
                    </ul>
                </div>
            </div>

            <!-- Page 2: Admission Procedure -->
            <div class="page" id="page2">
                <h2>
                    <div class="step-number">2</div>
                    Admission Procedure Step-by-Step
                </h2>

                <h3><i class="fas fa-bell"></i> Step 1: Check for Announcements</h3>
                <p>University announces admission opening for each semester (Fall or Spring). Regularly check Iqra University website or the Chak Shahzad campus page for updates.</p>

                <h3><i class="fas fa-file-alt"></i> Step 2: Download/Fill Application</h3>
                <div class="info-box">
                    <p>Complete the admission form (online or in person) and attach required documents:</p>
                    <ul>
                        <li>Previous academic certificates</li>
                        <li>Copy of CNIC or Form-B</li>
                        <li>Equivalence certificate (if needed)</li>
                        <li>Recent photographs</li>
                    </ul>
                </div>

                <h3><i class="fas fa-credit-card"></i> Step 3: Pay Application Fee</h3>
                <p>Submit the non-refundable application or processing fee as specified by the university.</p>

                <h3><i class="fas fa-clipboard-check"></i> Step 4: Admission Test & Interview</h3>
                <div class="highlight">
                    <p><strong>Admission Test Areas:</strong></p>
                    <ul>
                        <li>English proficiency</li>
                        <li>Quantitative/logical reasoning</li>
                        <li>Domain-specific knowledge (program dependent)</li>
                    </ul>
                    <p><strong>Note:</strong> Some programs might waive certain parts based on merit or previous performance.</p>
                </div>

                <h3><i class="fas fa-trophy"></i> Step 5: Selection & Merit</h3>
                <p>Merit list is based on combined criteria:</p>
                <ul>
                    <li>Previous academic performance</li>
                    <li>Admission test scores</li>
                    <li>Program-specific requirements</li>
                </ul>

                <h3><i class="fas fa-envelope"></i> Step 6: Offer Letter & Fee Payment</h3>
                <div class="info-box">
                    <p>If selected, you'll receive an offer letter. Pay semester fees (tuition + other charges) by the due date to confirm your seat.</p>
                </div>

                <h3><i class="fas fa-user-graduate"></i> Step 7: Orientation/Registration</h3>
                <p>After fee payment: Attend orientation, complete course registration, and collect your student ID.</p>
            </div>

            <!-- Page 3: Academic Calendar & Financial Aid -->
            <div class="page" id="page3">
                <h2>
                    <div class="step-number">3</div>
                    Academic Calendar & Financial Aid
                </h2>

                <h3><i class="fas fa-calendar-alt"></i> Key Dates & Academic Calendar</h3>
                <div class="info-box">
                    <p><strong>Semester System:</strong> Fall, Spring, Summer</p>
                    <p><strong>Example Timeline (2025):</strong></p>
                    <ul>
                        <li>Spring semester: Started February 17, 2025</li>
                        <li>Summer semester: Classes commenced July 21, 2025</li>
                        <li>Final exams: Mid-September</li>
                    </ul>
                    <p><strong>Important:</strong> Always check the academic calendar on the official website for withdrawal deadlines and registration dates.</p>
                </div>

                <h3><i class="fas fa-scholarship"></i> Scholarship & Financial Aid Options</h3>
                
                <h4><i class="fas fa-medal"></i> Merit-Based Scholarships</h4>
                <div class="highlight">
                    <ul>
                        <li>Based on previous academic marks and IU admission test performance</li>
                        <li>Different slabs: >50-60%, >60-70%, etc.</li>
                        <li>Usually applies to first semester for many programs</li>
                    </ul>
                </div>

                <h4><i class="fas fa-chart-line"></i> Continuing Scholarships</h4>
                <p>After 1st semester, students with high GPA can get percentage fee waivers:</p>
                <ul>
                    <li>GPA 3.5+: Partial fee waiver</li>
                    <li>GPA 3.75+: Higher percentage waiver</li>
                    <li>GPA 4.0: Up to 60% off tuition for a semester</li>
                </ul>

                <h4><i class="fas fa-star"></i> Talent-Based Scholarships</h4>
                <div class="info-box">
                    <p>For students with medals/awards at regional/national/international levels. Must pass assessments and meet minimum academic criteria (45% or CGPA 2.0).</p>
                </div>

                <h4><i class="fas fa-hand-holding-heart"></i> Need-Based Financial Assistance</h4>
                <p>Financial Assistance Committee reviews applications with proof of financial need. Up to 100% tuition fee waiver may be granted in qualifying cases.</p>

                <h4><i class="fas fa-users"></i> Loyalty/Sibling/Alumni Scholarships</h4>
                <p>Discounts available for alumni families or multiple siblings studying at the university.</p>

                <div class="highlight">
                    <h4><i class="fas fa-exclamation-triangle"></i> Important Considerations</h4>
                    <ul>
                        <li><strong>Program Requirements:</strong> Check if your chosen program requires specific subjects</li>
                        <li><strong>Budget Planning:</strong> Calculate total costs including non-tuition expenses</li>
                        <li><strong>Deadlines:</strong> Missing dates may delay admission to next semester</li>
                        <li><strong>Equivalence Certificate:</strong> Get IBCC equivalence early for O/A levels</li>
                        <li><strong>Test Preparation:</strong> Review English, Math, and logical reasoning</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="navigation">
            <button class="nav-btn" id="prevBtn" onclick="changePage(-1)" disabled>
                <i class="fas fa-chevron-left"></i>
                Previous
            </button>
            
            <div class="page-indicator">
                <div class="dot active" data-page="1"></div>
                <div class="dot" data-page="2"></div>
                <div class="dot" data-page="3"></div>
            </div>
            
            <button class="nav-btn" id="nextBtn" onclick="changePage(1)">
                Next
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const totalPages = 3;

        function changePage(direction) {
            const newPage = currentPage + direction;
            
            if (newPage >= 1 && newPage <= totalPages) {
                // Hide current page
                document.getElementById(`page${currentPage}`).classList.remove('active');
                document.querySelector(`.dot[data-page="${currentPage}"]`).classList.remove('active');
                
                // Show new page
                currentPage = newPage;
                document.getElementById(`page${currentPage}`).classList.add('active');
                document.querySelector(`.dot[data-page="${currentPage}"]`).classList.add('active');
                
                // Update navigation buttons
                updateNavButtons();
            }
        }

        function updateNavButtons() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;
            
            if (currentPage === totalPages) {
                nextBtn.innerHTML = '<i class="fas fa-check"></i> Complete';
            } else {
                nextBtn.innerHTML = 'Next <i class="fas fa-chevron-right"></i>';
            }
        }

        // Initialize
        updateNavButtons();

        // Add click handlers for dots
        document.querySelectorAll('.dot').forEach(dot => {
            dot.addEventListener('click', function() {
                const targetPage = parseInt(this.dataset.page);
                const direction = targetPage - currentPage;
                
                if (direction !== 0) {
                    changePage(direction);
                }
            });
        });
    </script>

    <!-- AI Robot Image -->
    <img src="ai-robot-graduation.svg" alt="AI Graduation Assistant" class="ai-robot-image" title="AI Admission Guidance Assistant" onclick="openChatbot()">

    <!-- Chatbot Modal -->
    <div id="chatbotModal" class="chatbot-modal">
        <div class="chatbot-modal-content">
            <div class="chatbot-header">
                <button class="back-btn" onclick="goBackInModal()" style="display: none;">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h1><i class="fas fa-robot"></i> EduMate Assistant</h1>
                <p>Your AI-powered university guide</p>
                <button class="close-btn" onclick="closeChatbot()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="chatbot-body">
                <div class="welcome-message" id="welcomeScreenModal">
                    <h2>👋 Hello! I'm EduMate</h2>
                    <p>I'm here to help you with all your university-related questions. Click on any topic below to get started!</p>
                    
                    <div class="questions-grid">
                        <div class="question-card" onclick="startChatInModal('admissions')">
                            <i class="fas fa-graduation-cap"></i>
                            <h3>Admissions & Requirements</h3>
                            <p>Learn about admission process, requirements, deadlines, and application procedures.</p>
                        </div>
                        
                        <div class="question-card" onclick="startChatInModal('courses')">
                            <i class="fas fa-book"></i>
                            <h3>Courses & Programs</h3>
                            <p>Explore available courses, degree programs, and academic offerings.</p>
                        </div>
                        
                        <div class="question-card" onclick="startChatInModal('campus')">
                            <i class="fas fa-university"></i>
                            <h3>Campus Life & Facilities</h3>
                            <p>Discover campus facilities, student life, dormitories, and recreational activities.</p>
                        </div>
                        
                        <div class="question-card" onclick="startChatInModal('fees')">
                            <i class="fas fa-dollar-sign"></i>
                            <h3>Fees & Financial Aid</h3>
                            <p>Get information about tuition fees, scholarships, and financial assistance programs.</p>
                        </div>
                        
                        <div class="question-card" onclick="startChatInModal('services')">
                            <i class="fas fa-cogs"></i>
                            <h3>Student Services</h3>
                            <p>Learn about library services, ID cards, transcripts, and other student services.</p>
                        </div>
                        
                        <div class="question-card" onclick="startChatInModal('contact')">
                            <i class="fas fa-phone"></i>
                            <h3>Contact & Support</h3>
                            <p>Find contact information, office hours, and how to get help when you need it.</p>
                        </div>
                    </div>
                </div>

                <div class="chat-messages" id="chatMessagesModal" style="display: none;">
                    <!-- Chat messages will be dynamically added here -->
                </div>
            </div>

            <div class="chat-input" id="chatInputModal" style="display: none;">
                <div class="input-group">
                    <input type="text" id="messageInputModal" placeholder="Type your message..." onkeypress="handleKeyPressModal(event)">
                    <button class="send-btn" onclick="sendMessageModal()">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .chatbot-modal {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(3px);
            overflow-y: auto;
            overflow-x: hidden;
            padding: 20px 0;
            box-sizing: border-box;
        }

        .chatbot-modal-content {
            background: white;
            margin: 0 auto;
            border-radius: 15px;
            width: 95%;
            max-width: 700px;
            min-height: 500px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            animation: modalSlideIn 0.3s ease-out;
            position: relative;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .chatbot-modal .chatbot-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .chatbot-modal .chatbot-header h1 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .chatbot-modal .chatbot-header p {
            opacity: 0.9;
            font-size: 0.9em;
        }

        .close-btn {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .chatbot-modal .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .chatbot-modal .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .chatbot-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            overflow-x: hidden;
            background: #f8f9fa;
            min-height: 300px;
            max-height: calc(90vh - 120px);
        }

        .chatbot-modal .chat-messages {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px 0;
            max-height: calc(100% - 60px);
            scroll-behavior: smooth;
        }

        .chatbot-modal .welcome-message {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        .chatbot-modal .welcome-message h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .chatbot-modal .questions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .chatbot-modal .question-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
        }

        .chatbot-modal .question-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .chatbot-modal .question-card i {
            color: #667eea;
            font-size: 1.2em;
            margin-bottom: 8px;
        }

        .chatbot-modal .question-card h3 {
            color: #333;
            font-size: 0.95em;
            margin-bottom: 6px;
        }

        .chatbot-modal .question-card p {
            color: #666;
            font-size: 0.8em;
            line-height: 1.4;
        }

        .chatbot-modal .message {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .chatbot-modal .message.user {
            flex-direction: row-reverse;
        }

        .chatbot-modal .message-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8em;
            color: white;
            flex-shrink: 0;
        }

        .chatbot-modal .message.bot .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .chatbot-modal .message.user .message-avatar {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
        }

        .chatbot-modal .message-content {
            background: white;
            padding: 12px 16px;
            border-radius: 18px;
            max-width: 70%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            line-height: 1.5;
            font-size: 0.9em;
        }

        .chatbot-modal .message.user .message-content {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            color: white;
        }

        .chatbot-modal .chat-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .chatbot-modal .input-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chatbot-modal .input-group input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            outline: none;
            font-size: 0.9em;
            transition: border-color 0.3s ease;
        }

        .chatbot-modal .input-group input:focus {
            border-color: #667eea;
        }

        .chatbot-modal .send-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .chatbot-modal .send-btn:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .chatbot-modal {
                padding: 10px 0;
            }

            .chatbot-modal-content {
                width: 98%;
                min-height: 400px;
                max-height: 95vh;
                margin: 0 auto;
                border-radius: 10px;
            }

            .chatbot-body {
                padding: 15px;
                min-height: 250px;
                max-height: calc(95vh - 100px);
            }

            .chatbot-modal .questions-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .chatbot-modal .message-content {
                max-width: 85%;
                font-size: 0.85em;
            }

            .chatbot-modal .chatbot-header {
                padding: 15px;
            }

            .chatbot-modal .chatbot-header h1 {
                font-size: 1.2em;
            }
        }
    </style>

    <script>
        let currentTopicModal = '';
        let chatHistoryModal = [];

        const qaDataModal = {
            admissions: {
                title: "Admissions & Requirements",
                questions: [
                    {
                        q: "What are the admission requirements?",
                        a: "For undergraduate programs, you need: 1) High school diploma or equivalent, 2) Minimum GPA of 3.0, 3) SAT/ACT scores, 4) English proficiency test (for international students), 5) Personal statement, 6) Letters of recommendation."
                    },
                    {
                        q: "When is the application deadline?",
                        a: "Application deadlines vary by program: Fall semester - May 1st, Spring semester - November 1st, Summer semester - March 1st. Early admission deadline is December 15th for fall semester."
                    },
                    {
                        q: "How do I apply online?",
                        a: "Visit our admissions portal at university.edu/apply. Create an account, complete the online application, upload required documents, pay the application fee ($50), and submit before the deadline."
                    },
                    {
                        q: "What documents do I need?",
                        a: "Required documents: 1) Official transcripts, 2) Standardized test scores, 3) Personal statement (500-750 words), 4) Two letters of recommendation, 5) Copy of passport (international students), 6) Financial documents."
                    }
                ]
            },
            courses: {
                title: "Courses & Programs",
                questions: [
                    {
                        q: "What degree programs are available?",
                        a: "We offer: Bachelor's degrees in 25+ fields including Computer Science, Business, Engineering, Arts, Sciences. Master's programs in 15+ specializations. PhD programs in research-focused areas. Professional certificates and continuing education."
                    },
                    {
                        q: "How many credits do I need to graduate?",
                        a: "Credit requirements: Bachelor's degree - 120 credits (typically 4 years), Master's degree - 30-36 credits (1.5-2 years), Associate degree - 60 credits (2 years). Each course is usually 3-4 credits."
                    },
                    {
                        q: "Can I change my major?",
                        a: "Yes! You can change your major by: 1) Meeting with your academic advisor, 2) Completing a change of major form, 3) Meeting prerequisites for the new major, 4) Getting approval from the new department. Best done before junior year."
                    },
                    {
                        q: "Are online courses available?",
                        a: "Yes, we offer: Fully online degree programs, hybrid courses (online + in-person), evening and weekend classes, summer intensive courses, and flexible scheduling options for working students."
                    }
                ]
            },
            campus: {
                title: "Campus Life & Facilities",
                questions: [
                    {
                        q: "What facilities are available on campus?",
                        a: "Campus facilities include: Modern library with 24/7 study areas, State-of-the-art laboratories, Fitness center and sports facilities, Student center with dining options, Computer labs, Art studios, Performance halls, and Medical center."
                    },
                    {
                        q: "Is housing available?",
                        a: "Yes! Housing options: Traditional dormitories (shared rooms), Suite-style apartments, Graduate housing, Family housing for married students. All include utilities, internet, and meal plan options. Apply early as spaces fill quickly."
                    },
                    {
                        q: "What student organizations exist?",
                        a: "100+ student organizations: Academic clubs, Cultural associations, Sports teams, Volunteer groups, Professional societies, Greek life, Student government, Arts and music groups, Religious organizations, and Special interest clubs."
                    },
                    {
                        q: "How is campus security?",
                        a: "Campus security features: 24/7 security patrol, Emergency call boxes throughout campus, Well-lit pathways, ID card access to buildings, Safety escort service, Emergency notification system, and Regular safety training programs."
                    }
                ]
            },
            fees: {
                title: "Fees & Financial Aid",
                questions: [
                    {
                        q: "What are the tuition fees?",
                        a: "Annual tuition (2024-25): In-state undergraduate - $12,000, Out-of-state undergraduate - $28,000, Graduate programs - $15,000-$25,000, International students - $30,000. Additional fees: Housing $8,000-$12,000, Meal plans $4,000-$6,000."
                    },
                    {
                        q: "What financial aid is available?",
                        a: "Financial aid options: Merit-based scholarships, Need-based grants, Federal student loans, Work-study programs, Graduate assistantships, Emergency financial assistance, Payment plans, and External scholarship opportunities."
                    },
                    {
                        q: "How do I apply for scholarships?",
                        a: "Scholarship application process: 1) Complete FAFSA form, 2) Submit scholarship application by March 1st, 3) Maintain minimum 3.0 GPA, 4) Write scholarship essays, 5) Provide letters of recommendation, 6) Meet specific criteria for each scholarship."
                    },
                    {
                        q: "Can I get a payment plan?",
                        a: "Yes! Payment plan options: Monthly payment plans (no interest), Semester payment plans, Employer tuition assistance, Military benefits, Veteran education benefits, and International student payment options."
                    }
                ]
            },
            services: {
                title: "Student Services",
                questions: [
                    {
                        q: "How do I get a student ID card?",
                        a: "Get your student ID: Visit the Student Services office in the main building, Bring photo identification and enrollment verification, Photo will be taken on-site, Card is issued immediately, Replacement fee is $15 if lost."
                    },
                    {
                        q: "How can I request transcripts?",
                        a: "Transcript requests: Order online through student portal, Visit Registrar's office in person, Allow 3-5 business days for processing, Official transcripts cost $10 each, Unofficial transcripts are free, Rush service available for $25."
                    },
                    {
                        q: "What library services are available?",
                        a: "Library services: Book borrowing and renewals, Research assistance, Computer and printing access, Study rooms and group spaces, Interlibrary loans, Online databases, Tutoring services, and 24/7 study areas during finals."
                    },
                    {
                        q: "Is there academic support?",
                        a: "Academic support includes: Free tutoring center, Writing center assistance, Math help lab, Study skills workshops, Academic coaching, Disability services, Career counseling, and Mental health resources."
                    }
                ]
            },
            contact: {
                title: "Contact & Support",
                questions: [
                    {
                        q: "What are the office hours?",
                        a: "Office hours: Admissions Office - Mon-Fri 8AM-5PM, Registrar - Mon-Fri 9AM-4PM, Financial Aid - Mon-Fri 8AM-5PM, Student Services - Mon-Fri 8AM-6PM, Library - Mon-Thu 7AM-11PM, Fri-Sun 9AM-9PM."
                    },
                    {
                        q: "How can I contact the university?",
                        a: "Contact information: Main phone: (555) 123-4567, Admissions: admissions@university.edu, Student Services: services@university.edu, Emergency: (555) 911-HELP, Address: 123 University Ave, City, State 12345."
                    },
                    {
                        q: "Where can I get technical support?",
                        a: "IT Support: Help desk in library basement, Email: ithelp@university.edu, Phone: (555) 123-TECH, Online chat available 24/7, Password reset portal, Software downloads, and Equipment troubleshooting."
                    },
                    {
                        q: "Who do I contact for emergencies?",
                        a: "Emergency contacts: Campus Security: (555) 911-HELP, Medical emergencies: Call 911 then campus security, Mental health crisis: Counseling center (555) 123-CARE, After hours: Campus security dispatcher, Emergency notification system via text/email."
                    }
                ]
            }
        };

        function openChatbot() {
            console.log('Opening chatbot...');
            const modal = document.getElementById('chatbotModal');
            if (modal) {
                modal.style.display = 'block';
                // Remove the overflow hidden to allow page scrolling
                // document.body.style.overflow = 'hidden';
                console.log('Chatbot modal opened successfully');
            } else {
                console.error('Chatbot modal not found');
            }
        }

        function closeChatbot() {
            console.log('Closing chatbot...');
            const modal = document.getElementById('chatbotModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
                goBackInModal();
                console.log('Chatbot modal closed successfully');
            }
        }

        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure body overflow is reset on page load
            document.body.style.overflow = '';
            
            window.onclick = function(event) {
                const modal = document.getElementById('chatbotModal');
                if (event.target === modal) {
                    closeChatbot();
                }
            }
            
            // Add escape key listener
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    const modal = document.getElementById('chatbotModal');
                    if (modal && modal.style.display === 'block') {
                        closeChatbot();
                    }
                }
            });
        });

        function startChatInModal(topic) {
            currentTopicModal = topic;
            document.getElementById('welcomeScreenModal').style.display = 'none';
            document.getElementById('chatMessagesModal').style.display = 'block';
            document.getElementById('chatInputModal').style.display = 'block';
            document.querySelector('.chatbot-modal .back-btn').style.display = 'flex';
            
            chatHistoryModal = [];
            
            // Clear previous messages
            document.getElementById('chatMessagesModal').innerHTML = '';
            
            // Add welcome message for the topic
            addMessageModal('bot', `Welcome to ${qaDataModal[topic].title}! Here are some common questions I can help you with:`);
            
            // Add suggested questions
            qaDataModal[topic].questions.forEach((item, index) => {
                setTimeout(() => {
                    addSuggestedQuestionModal(item.q, index);
                }, (index + 1) * 300);
            });
        }

        function addMessageModal(sender, message) {
            const messagesContainer = document.getElementById('chatMessagesModal');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}`;
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    ${sender === 'bot' ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>'}
                </div>
                <div class="message-content">${message}</div>
            `;
            
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            
            chatHistoryModal.push({sender, message});
        }

        function addSuggestedQuestionModal(question, index) {
            const messagesContainer = document.getElementById('chatMessagesModal');
            const questionDiv = document.createElement('div');
            questionDiv.className = 'message bot';
            questionDiv.style.cursor = 'pointer';
            questionDiv.onclick = () => handleSuggestedQuestionModal(question);
            
            questionDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="message-content" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    💡 ${question}
                </div>
            `;
            
            messagesContainer.appendChild(questionDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function handleSuggestedQuestionModal(question) {
            addMessageModal('user', question);
            
            // Find and display answer
            const topicData = qaDataModal[currentTopicModal];
            const qa = topicData.questions.find(item => item.q === question);
            
            setTimeout(() => {
                if (qa) {
                    addMessageModal('bot', qa.a);
                } else {
                    addMessageModal('bot', "I'm sorry, I don't have specific information about that question. Please contact our office for more details.");
                }
            }, 1000);
        }

        function sendMessageModal() {
            const input = document.getElementById('messageInputModal');
            const message = input.value.trim();
            
            if (message) {
                addMessageModal('user', message);
                input.value = '';
                
                // Simple response logic
                setTimeout(() => {
                    const response = generateResponseModal(message);
                    addMessageModal('bot', response);
                }, 1000);
            }
        }

        function generateResponseModal(message) {
            const lowerMessage = message.toLowerCase();
            
            // Simple keyword matching
            if (lowerMessage.includes('thank') || lowerMessage.includes('thanks')) {
                return "You're welcome! Is there anything else I can help you with?";
            } else if (lowerMessage.includes('hello') || lowerMessage.includes('hi')) {
                return "Hello! How can I assist you today?";
            } else if (lowerMessage.includes('help')) {
                return "I'm here to help! You can ask me about admissions, courses, campus life, fees, student services, or contact information. What would you like to know?";
            } else {
                return "That's a great question! For detailed information about this topic, I recommend contacting our office directly or checking our website. You can also try asking about our main topics: admissions, courses, campus life, fees, services, or contact information.";
            }
        }

        function handleKeyPressModal(event) {
            if (event.key === 'Enter') {
                sendMessageModal();
            }
        }

        function goBackInModal() {
            document.getElementById('welcomeScreenModal').style.display = 'block';
            document.getElementById('chatMessagesModal').style.display = 'none';
            document.getElementById('chatInputModal').style.display = 'none';
            document.querySelector('.chatbot-modal .back-btn').style.display = 'none';
            
            // Clear chat messages
            document.getElementById('chatMessagesModal').innerHTML = '';
            currentTopicModal = '';
            chatHistoryModal = [];
        }
    </script>
</body>
</html>