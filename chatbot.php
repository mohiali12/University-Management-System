<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduMate - University Chatbot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .chatbot-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
            height: 600px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chatbot-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .chatbot-header h1 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .chatbot-header p {
            opacity: 0.9;
            font-size: 0.9em;
        }

        .robot-avatar {
            width: 60px;
            height: 60px;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            filter: brightness(0) invert(1);
        }

        .chat-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .welcome-message {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }

        .welcome-message h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .questions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .question-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
        }

        .question-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .question-card i {
            color: #667eea;
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .question-card h3 {
            color: #333;
            font-size: 1em;
            margin-bottom: 8px;
        }

        .question-card p {
            color: #666;
            font-size: 0.85em;
            line-height: 1.4;
        }

        .chat-messages {
            display: none;
        }

        .message {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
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

        .message.bot .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .message.user .message-avatar {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
        }

        .message-content {
            background: white;
            padding: 12px 16px;
            border-radius: 18px;
            max-width: 70%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            line-height: 1.5;
        }

        .message.user .message-content {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            color: white;
        }

        .chat-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #e9ecef;
            display: none;
        }

        .input-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .input-group input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            outline: none;
            font-size: 0.9em;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            border-color: #667eea;
        }

        .send-btn {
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

        .send-btn:hover {
            transform: scale(1.05);
        }

        .back-btn {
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

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .chatbot-container {
                height: 90vh;
                margin: 20px 10px;
            }

            .questions-grid {
                grid-template-columns: 1fr;
            }

            .message-content {
                max-width: 85%;
            }

            .robot-avatar {
                width: 45px;
                height: 45px;
            }
        }
    </style>
</head>
<body>
    <div class="chatbot-container">
        <div class="chatbot-header">
            <button class="back-btn" onclick="goBack()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h1><i class="fas fa-robot"></i> EduMate Assistant</h1>
            <p>Your AI-powered university guide</p>
            <img src="ai-robot-graduation.svg" alt="EduMate Robot" class="robot-avatar">
        </div>

        <div class="chat-area">
            <div class="welcome-message" id="welcomeScreen">
                <h2>👋 Hello! I'm EduMate</h2>
                <p>I'm here to help you with all your university-related questions. Click on any topic below to get started!</p>
                
                <div class="questions-grid">
                    <div class="question-card" onclick="startChat('admissions')">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Admissions & Requirements</h3>
                        <p>Learn about admission process, requirements, deadlines, and application procedures.</p>
                    </div>
                    
                    <div class="question-card" onclick="startChat('courses')">
                        <i class="fas fa-book"></i>
                        <h3>Courses & Programs</h3>
                        <p>Explore available courses, degree programs, and academic offerings.</p>
                    </div>
                    
                    <div class="question-card" onclick="startChat('campus')">
                        <i class="fas fa-university"></i>
                        <h3>Campus Life & Facilities</h3>
                        <p>Discover campus facilities, student life, dormitories, and recreational activities.</p>
                    </div>
                    
                    <div class="question-card" onclick="startChat('fees')">
                        <i class="fas fa-dollar-sign"></i>
                        <h3>Fees & Financial Aid</h3>
                        <p>Get information about tuition fees, scholarships, and financial assistance programs.</p>
                    </div>
                    
                    <div class="question-card" onclick="startChat('services')">
                        <i class="fas fa-cogs"></i>
                        <h3>Student Services</h3>
                        <p>Learn about library services, ID cards, transcripts, and other student services.</p>
                    </div>
                    
                    <div class="question-card" onclick="startChat('contact')">
                        <i class="fas fa-phone"></i>
                        <h3>Contact & Support</h3>
                        <p>Find contact information, office hours, and how to get help when you need it.</p>
                    </div>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages">
                <!-- Chat messages will be dynamically added here -->
            </div>
        </div>

        <div class="chat-input" id="chatInput">
            <div class="input-group">
                <input type="text" id="messageInput" placeholder="Type your message..." onkeypress="handleKeyPress(event)">
                <button class="send-btn" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentTopic = '';
        let chatHistory = [];

        const qaData = {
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

        function startChat(topic) {
            currentTopic = topic;
            document.getElementById('welcomeScreen').style.display = 'none';
            document.getElementById('chatMessages').style.display = 'block';
            document.getElementById('chatInput').style.display = 'block';
            document.querySelector('.back-btn').style.display = 'flex';
            
            chatHistory = [];
            
            // Add welcome message for the topic
            addMessage('bot', `Welcome to ${qaData[topic].title}! Here are some common questions I can help you with:`);
            
            // Add suggested questions
            qaData[topic].questions.forEach((item, index) => {
                setTimeout(() => {
                    addSuggestedQuestion(item.q, index);
                }, (index + 1) * 300);
            });
        }

        function addMessage(sender, message) {
            const messagesContainer = document.getElementById('chatMessages');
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
            
            chatHistory.push({sender, message});
        }

        function addSuggestedQuestion(question, index) {
            const messagesContainer = document.getElementById('chatMessages');
            const questionDiv = document.createElement('div');
            questionDiv.className = 'message bot';
            questionDiv.style.cursor = 'pointer';
            questionDiv.onclick = () => handleSuggestedQuestion(question);
            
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

        function handleSuggestedQuestion(question) {
            addMessage('user', question);
            
            // Find and display answer
            const topicData = qaData[currentTopic];
            const qa = topicData.questions.find(item => item.q === question);
            
            setTimeout(() => {
                if (qa) {
                    addMessage('bot', qa.a);
                } else {
                    addMessage('bot', "I'm sorry, I don't have specific information about that question. Please contact our office for more details.");
                }
            }, 1000);
        }

        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (message) {
                addMessage('user', message);
                input.value = '';
                
                // Simple response logic
                setTimeout(() => {
                    const response = generateResponse(message);
                    addMessage('bot', response);
                }, 1000);
            }
        }

        function generateResponse(message) {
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

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        function goBack() {
            document.getElementById('welcomeScreen').style.display = 'block';
            document.getElementById('chatMessages').style.display = 'none';
            document.getElementById('chatInput').style.display = 'none';
            document.querySelector('.back-btn').style.display = 'none';
            
            // Clear chat messages
            document.getElementById('chatMessages').innerHTML = '';
            currentTopic = '';
            chatHistory = [];
        }
    </script>
</body>
</html>