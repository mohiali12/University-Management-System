-- =============================================
-- Iqra University Management System Database
-- Comprehensive Version with Enhanced Features
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS iqra_university;
USE iqra_university;

-- =============================================
-- 1. USERS TABLE (Enhanced Authentication)
-- =============================================

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    student_id VARCHAR(20),
    employee_id VARCHAR(20) UNIQUE,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Pakistan',
    postal_code VARCHAR(10),
    profile_picture VARCHAR(500),
    role ENUM('student', 'admin', 'faculty', 'staff') DEFAULT 'student',
    status ENUM('active', 'inactive', 'suspended', 'graduated') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    last_login TIMESTAMP NULL,
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student_id (student_id, role),
    INDEX idx_student_id (student_id),
    INDEX idx_role (role)
);

-- =============================================
-- 2. DEPARTMENTS TABLE
-- =============================================

CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    head_of_department_id INT,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(20),
    office_location VARCHAR(255),
    established_year INT,
    budget DECIMAL(15,2) DEFAULT 0.00,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (head_of_department_id) REFERENCES users(id)
);

-- =============================================
-- 3. PROGRAMS TABLE
-- =============================================

CREATE TABLE programs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    department_id INT,
    degree_type ENUM('bachelor', 'master', 'phd', 'diploma', 'certificate') DEFAULT 'bachelor',
    duration_years INT DEFAULT 4,
    total_credit_hours INT DEFAULT 120,
    admission_requirements TEXT,
    fee_per_semester DECIMAL(10,2) DEFAULT 0.00,
    coordinator_id INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (coordinator_id) REFERENCES users(id)
);

-- =============================================
-- 4. COURSES TABLE
-- =============================================

CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    credit_hours INT DEFAULT 3,
    department_id INT,
    program_id INT,
    semester INT DEFAULT 1,
    prerequisites TEXT,
    course_type ENUM('core', 'elective', 'lab', 'project') DEFAULT 'core',
    instructor_id INT,
    max_enrollment INT DEFAULT 50,
    syllabus_path VARCHAR(500),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (program_id) REFERENCES programs(id),
    FOREIGN KEY (instructor_id) REFERENCES users(id)
);

-- =============================================
-- 5. STUDENT PROFILES TABLE
-- =============================================

CREATE TABLE student_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    program_id INT,
    admission_date DATE,
    current_semester INT DEFAULT 1,
    cgpa DECIMAL(3,2) DEFAULT 0.00,
    total_credit_hours INT DEFAULT 0,
    guardian_name VARCHAR(255),
    guardian_phone VARCHAR(20),
    guardian_email VARCHAR(255),
    guardian_relationship VARCHAR(50),
    emergency_contact VARCHAR(255),
    emergency_phone VARCHAR(20),
    blood_group VARCHAR(5),
    nationality VARCHAR(100) DEFAULT 'Pakistani',
    religion VARCHAR(100),
    cnic VARCHAR(20) UNIQUE,
    passport_number VARCHAR(20),
    admission_test_score DECIMAL(5,2),
    scholarship_percentage DECIMAL(5,2) DEFAULT 0.00,
    hostel_required BOOLEAN DEFAULT FALSE,
    transport_required BOOLEAN DEFAULT FALSE,
    medical_conditions TEXT,
    status ENUM('enrolled', 'graduated', 'suspended', 'dropped', 'transferred') DEFAULT 'enrolled',
    graduation_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (program_id) REFERENCES programs(id)
);

-- =============================================
-- 6. FACULTY PROFILES TABLE
-- =============================================

CREATE TABLE faculty_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    department_id INT,
    designation ENUM('lecturer', 'assistant_professor', 'associate_professor', 'professor', 'visiting_faculty') DEFAULT 'lecturer',
    qualification VARCHAR(255),
    specialization VARCHAR(255),
    experience_years INT DEFAULT 0,
    joining_date DATE,
    office_location VARCHAR(255),
    office_hours VARCHAR(255),
    research_interests TEXT,
    publications_count INT DEFAULT 0,
    salary DECIMAL(10,2),
    contract_type ENUM('permanent', 'contract', 'visiting') DEFAULT 'permanent',
    status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- =============================================
-- 7. ENROLLMENTS TABLE
-- =============================================

CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    semester VARCHAR(20),
    year INT,
    enrollment_date DATE,
    grade VARCHAR(5),
    grade_points DECIMAL(3,2),
    marks_obtained DECIMAL(5,2),
    total_marks DECIMAL(5,2) DEFAULT 100.00,
    attendance_percentage DECIMAL(5,2) DEFAULT 0.00,
    status ENUM('enrolled', 'completed', 'dropped', 'failed', 'withdrawn') DEFAULT 'enrolled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    UNIQUE KEY unique_enrollment (student_id, course_id, semester, year)
);

-- =============================================
-- 8. ASSIGNMENTS TABLE
-- =============================================

CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    assignment_type ENUM('homework', 'project', 'quiz', 'lab_report', 'presentation') DEFAULT 'homework',
    total_marks DECIMAL(5,2) DEFAULT 100.00,
    weightage DECIMAL(5,2) DEFAULT 10.00,
    due_date DATETIME,
    submission_format ENUM('online', 'physical', 'both') DEFAULT 'online',
    instructions TEXT,
    attachment_path VARCHAR(500),
    created_by INT,
    status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- =============================================
-- 9. ASSIGNMENT SUBMISSIONS TABLE
-- =============================================

CREATE TABLE assignment_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT,
    student_id INT,
    submission_text TEXT,
    file_path VARCHAR(500),
    submitted_at DATETIME,
    marks_obtained DECIMAL(5,2),
    feedback TEXT,
    status ENUM('submitted', 'graded', 'late', 'missing', 'resubmitted') DEFAULT 'submitted',
    graded_by INT,
    graded_at DATETIME,
    late_penalty DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id),
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (graded_by) REFERENCES users(id)
);

-- =============================================
-- 10. EXAMS TABLE
-- =============================================

CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    exam_type ENUM('midterm', 'final', 'quiz', 'practical') DEFAULT 'midterm',
    title VARCHAR(255) NOT NULL,
    exam_date DATE,
    start_time TIME,
    end_time TIME,
    duration_minutes INT DEFAULT 120,
    total_marks DECIMAL(5,2) DEFAULT 100.00,
    weightage DECIMAL(5,2) DEFAULT 30.00,
    venue VARCHAR(255),
    instructions TEXT,
    status ENUM('scheduled', 'ongoing', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- =============================================
-- 11. EXAM RESULTS TABLE
-- =============================================

CREATE TABLE exam_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT,
    student_id INT,
    marks_obtained DECIMAL(5,2),
    total_marks DECIMAL(5,2),
    percentage DECIMAL(5,2),
    grade VARCHAR(5),
    grade_points DECIMAL(3,2),
    remarks TEXT,
    status ENUM('present', 'absent', 'disqualified') DEFAULT 'present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (student_id) REFERENCES users(id),
    UNIQUE KEY unique_exam_result (exam_id, student_id)
);

-- =============================================
-- 12. ATTENDANCE TABLE
-- =============================================

CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    attendance_date DATE,
    class_type ENUM('lecture', 'lab', 'tutorial') DEFAULT 'lecture',
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
    marked_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (marked_by) REFERENCES users(id),
    UNIQUE KEY unique_attendance (student_id, course_id, attendance_date, class_type)
);

-- =============================================
-- 13. SCHEDULES TABLE
-- =============================================

CREATE TABLE schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    schedule_type ENUM('class', 'lab', 'exam', 'tutorial') DEFAULT 'class',
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'),
    start_time TIME,
    end_time TIME,
    room_number VARCHAR(50),
    building VARCHAR(100),
    semester VARCHAR(20),
    year INT,
    instructor_id INT,
    status ENUM('active', 'inactive', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (instructor_id) REFERENCES users(id)
);

-- =============================================
-- 14. FEES TABLE
-- =============================================

CREATE TABLE fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    fee_type ENUM('tuition', 'exam', 'library', 'lab', 'sports', 'hostel', 'transport', 'fine', 'other') DEFAULT 'tuition',
    semester VARCHAR(20),
    year INT,
    amount DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    net_amount DECIMAL(10,2) NOT NULL,
    due_date DATE,
    paid_amount DECIMAL(10,2) DEFAULT 0.00,
    payment_date DATE,
    payment_method ENUM('cash', 'bank_transfer', 'online', 'cheque', 'card') DEFAULT 'cash',
    transaction_id VARCHAR(100),
    receipt_number VARCHAR(100),
    late_fee DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pending', 'partial', 'paid', 'overdue', 'waived') DEFAULT 'pending',
    processed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (processed_by) REFERENCES users(id)
);

-- =============================================
-- 15. DIGITAL ID CARDS TABLE
-- =============================================

CREATE TABLE digital_id_cards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    card_number VARCHAR(50) UNIQUE,
    qr_code_data TEXT,
    photo_path VARCHAR(500),
    issue_date DATE,
    expiry_date DATE,
    card_type ENUM('student', 'faculty', 'staff') DEFAULT 'student',
    access_level ENUM('basic', 'standard', 'premium') DEFAULT 'basic',
    status ENUM('active', 'expired', 'suspended', 'lost', 'damaged') DEFAULT 'active',
    replacement_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =============================================
-- 16. ADMIT CARDS TABLE
-- =============================================

CREATE TABLE admit_cards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    exam_session VARCHAR(100),
    roll_number VARCHAR(50),
    exam_center VARCHAR(255),
    exam_date DATE,
    reporting_time TIME,
    instructions TEXT,
    subjects TEXT,
    photo_path VARCHAR(500),
    status ENUM('generated', 'downloaded', 'printed', 'cancelled') DEFAULT 'generated',
    generated_date DATE,
    downloaded_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id)
);

-- =============================================
-- 17. LETTER REQUESTS TABLE
-- =============================================

CREATE TABLE letter_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    letter_type ENUM('lor', 'enrollment_certificate', 'noc', 'character_certificate', 'bonafide', 'transcript_request', 'degree_verification', 'other') NOT NULL,
    purpose TEXT,
    additional_details TEXT,
    recipient_name VARCHAR(255),
    recipient_address TEXT,
    urgency ENUM('normal', 'urgent', 'very_urgent') DEFAULT 'normal',
    fee_amount DECIMAL(10,2) DEFAULT 0.00,
    fee_paid BOOLEAN DEFAULT FALSE,
    status ENUM('pending', 'approved', 'rejected', 'completed', 'delivered') DEFAULT 'pending',
    requested_date DATE,
    approved_by INT,
    approval_date DATE,
    completed_date DATE,
    delivery_method ENUM('pickup', 'mail', 'email') DEFAULT 'pickup',
    tracking_number VARCHAR(100),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- =============================================
-- 18. INTERNSHIP REQUESTS TABLE
-- =============================================

CREATE TABLE internship_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    company_name VARCHAR(255),
    company_address TEXT,
    position VARCHAR(255),
    duration_months INT,
    start_date DATE,
    end_date DATE,
    supervisor_name VARCHAR(255),
    supervisor_email VARCHAR(255),
    supervisor_phone VARCHAR(20),
    description TEXT,
    learning_objectives TEXT,
    documents_path VARCHAR(500),
    stipend_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pending', 'approved', 'rejected', 'ongoing', 'completed', 'cancelled') DEFAULT 'pending',
    approved_by INT,
    approval_date DATE,
    completion_certificate_path VARCHAR(500),
    evaluation_score DECIMAL(5,2),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- =============================================
-- 19. TRANSCRIPT REQUESTS TABLE
-- =============================================

CREATE TABLE transcript_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    transcript_type ENUM('official', 'unofficial', 'partial') DEFAULT 'official',
    delivery_method ENUM('pickup', 'mail', 'email', 'courier') DEFAULT 'pickup',
    delivery_address TEXT,
    recipient_name VARCHAR(255),
    recipient_organization VARCHAR(255),
    purpose VARCHAR(255),
    urgency ENUM('normal', 'urgent', 'very_urgent') DEFAULT 'normal',
    fee_amount DECIMAL(10,2) DEFAULT 0.00,
    fee_paid BOOLEAN DEFAULT FALSE,
    copies_requested INT DEFAULT 1,
    status ENUM('pending', 'processing', 'ready', 'delivered', 'cancelled') DEFAULT 'pending',
    processed_by INT,
    processing_date DATE,
    delivery_date DATE,
    tracking_number VARCHAR(100),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (processed_by) REFERENCES users(id)
);

-- =============================================
-- 20. ANNOUNCEMENTS TABLE
-- =============================================

CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    announcement_type ENUM('general', 'academic', 'administrative', 'emergency', 'event') DEFAULT 'general',
    target_audience ENUM('all', 'students', 'faculty', 'staff', 'specific_program', 'specific_department') DEFAULT 'all',
    target_program_id INT NULL,
    target_department_id INT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    publish_date DATETIME,
    expiry_date DATETIME,
    is_published BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    attachment_path VARCHAR(500),
    created_by INT,
    status ENUM('draft', 'published', 'expired', 'archived') DEFAULT 'draft',
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (target_program_id) REFERENCES programs(id),
    FOREIGN KEY (target_department_id) REFERENCES departments(id)
);

-- =============================================
-- 21. EVENTS AND SEMINARS TABLE
-- =============================================

CREATE TABLE events_seminars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_type ENUM('seminar', 'workshop', 'conference', 'sports', 'cultural', 'academic', 'career_fair', 'orientation') DEFAULT 'seminar',
    venue VARCHAR(255),
    event_date DATE,
    start_time TIME,
    end_time TIME,
    organizer_id INT,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(20),
    registration_required BOOLEAN DEFAULT FALSE,
    registration_deadline DATE,
    max_participants INT,
    current_registrations INT DEFAULT 0,
    fee_amount DECIMAL(10,2) DEFAULT 0.00,
    poster_path VARCHAR(500),
    agenda TEXT,
    speakers TEXT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled', 'postponed') DEFAULT 'upcoming',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- =============================================
-- 22. EVENT REGISTRATIONS TABLE
-- =============================================

CREATE TABLE event_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT,
    user_id INT,
    registration_date DATETIME,
    payment_status ENUM('pending', 'paid', 'waived', 'refunded') DEFAULT 'pending',
    attendance_status ENUM('registered', 'attended', 'absent', 'cancelled') DEFAULT 'registered',
    feedback_rating INT DEFAULT 0,
    feedback_comments TEXT,
    certificate_issued BOOLEAN DEFAULT FALSE,
    certificate_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events_seminars(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_registration (event_id, user_id)
);

-- =============================================
-- 23. NOTIFICATIONS TABLE
-- =============================================

CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    notification_type ENUM('info', 'warning', 'success', 'error', 'reminder') DEFAULT 'info',
    category ENUM('academic', 'financial', 'administrative', 'personal', 'system') DEFAULT 'academic',
    is_read BOOLEAN DEFAULT FALSE,
    action_url VARCHAR(500),
    action_text VARCHAR(100),
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =============================================
-- 24. LIBRARY MANAGEMENT TABLE
-- =============================================

CREATE TABLE library_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255),
    publisher VARCHAR(255),
    publication_year INT,
    category VARCHAR(100),
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    location VARCHAR(100),
    price DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('available', 'unavailable', 'damaged', 'lost') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE library_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    book_id INT,
    transaction_type ENUM('issue', 'return', 'renew', 'reserve') DEFAULT 'issue',
    issue_date DATE,
    due_date DATE,
    return_date DATE,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    fine_paid BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'returned', 'overdue', 'lost') DEFAULT 'active',
    processed_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES library_books(id),
    FOREIGN KEY (processed_by) REFERENCES users(id)
);

-- =============================================
-- 25. HOSTEL MANAGEMENT TABLE
-- =============================================

CREATE TABLE hostel_blocks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    gender ENUM('male', 'female', 'mixed') DEFAULT 'male',
    total_rooms INT DEFAULT 0,
    occupied_rooms INT DEFAULT 0,
    warden_id INT,
    contact_phone VARCHAR(20),
    facilities TEXT,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (warden_id) REFERENCES users(id)
);

CREATE TABLE hostel_rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    block_id INT,
    room_number VARCHAR(20),
    room_type ENUM('single', 'double', 'triple', 'quad') DEFAULT 'double',
    capacity INT DEFAULT 2,
    current_occupancy INT DEFAULT 0,
    monthly_fee DECIMAL(10,2) DEFAULT 0.00,
    facilities TEXT,
    status ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (block_id) REFERENCES hostel_blocks(id),
    UNIQUE KEY unique_room (block_id, room_number)
);

CREATE TABLE hostel_allocations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    room_id INT,
    allocation_date DATE,
    checkout_date DATE,
    monthly_fee DECIMAL(10,2),
    security_deposit DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('active', 'checkout', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES hostel_rooms(id)
);

-- =============================================
-- 26. TRANSPORT MANAGEMENT TABLE
-- =============================================

CREATE TABLE transport_routes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    route_name VARCHAR(255) NOT NULL,
    route_code VARCHAR(20) UNIQUE,
    start_location VARCHAR(255),
    end_location VARCHAR(255),
    stops TEXT,
    distance_km DECIMAL(5,2),
    monthly_fee DECIMAL(10,2) DEFAULT 0.00,
    driver_name VARCHAR(255),
    driver_phone VARCHAR(20),
    vehicle_number VARCHAR(20),
    capacity INT DEFAULT 50,
    current_bookings INT DEFAULT 0,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE transport_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    route_id INT,
    pickup_point VARCHAR(255),
    booking_date DATE,
    monthly_fee DECIMAL(10,2),
    status ENUM('active', 'cancelled', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (route_id) REFERENCES transport_routes(id)
);

-- =============================================
-- 27. SYSTEM SETTINGS TABLE
-- =============================================

CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- =============================================
-- 28. AUDIT LOGS TABLE
-- =============================================

CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =============================================
-- INDEXES FOR PERFORMANCE
-- =============================================

-- User indexes
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_student_id ON users(student_id);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_status ON users(status);

-- Enrollment indexes
CREATE INDEX idx_enrollments_student ON enrollments(student_id);
CREATE INDEX idx_enrollments_course ON enrollments(course_id);
CREATE INDEX idx_enrollments_semester ON enrollments(semester, year);

-- Attendance indexes
CREATE INDEX idx_attendance_student ON attendance(student_id);
CREATE INDEX idx_attendance_course ON attendance(course_id);
CREATE INDEX idx_attendance_date ON attendance(attendance_date);

-- Fee indexes
CREATE INDEX idx_fees_student ON fees(student_id);
CREATE INDEX idx_fees_status ON fees(status);
CREATE INDEX idx_fees_due_date ON fees(due_date);

-- Notification indexes
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);
CREATE INDEX idx_notifications_created ON notifications(created_at);

-- =============================================
-- SAMPLE DATA INSERTION
-- =============================================

-- Insert admin user with proper admin ID
INSERT INTO users (email, password, full_name, phone, student_id, role, status, email_verified) VALUES
('admin@iqrauniversity.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', '+92-51-1234567', 'ADMIN-001', 'admin', 'active', TRUE);

-- Insert sample departments
INSERT INTO departments (name, code, description, contact_email, contact_phone, office_location, established_year, status) VALUES
('Computer Science', 'CS', 'Department of Computer Science and Information Technology', 'cs@iqrauniversity.edu.pk', '+92-51-1111111', 'Block A, Room 101', 2010, 'active'),
('Mathematics', 'MATH', 'Department of Mathematics and Statistics', 'math@iqrauniversity.edu.pk', '+92-51-1111112', 'Block B, Room 201', 2008, 'active'),
('English', 'ENG', 'Department of English Language and Literature', 'english@iqrauniversity.edu.pk', '+92-51-1111113', 'Block C, Room 301', 2005, 'active'),
('Business Administration', 'BBA', 'Department of Business Administration', 'bba@iqrauniversity.edu.pk', '+92-51-1111114', 'Block D, Room 401', 2012, 'active');

-- Insert sample programs
INSERT INTO programs (name, code, description, department_id, degree_type, duration_years, total_credit_hours, fee_per_semester, status) VALUES
('Bachelor of Computer Science', 'BSCS', 'Four-year undergraduate program in Computer Science', 1, 'bachelor', 4, 130, 75000.00, 'active'),
('Bachelor of Mathematics', 'BSMATH', 'Four-year undergraduate program in Mathematics', 2, 'bachelor', 4, 120, 65000.00, 'active'),
('Bachelor of English', 'BSENG', 'Four-year undergraduate program in English Literature', 3, 'bachelor', 4, 120, 60000.00, 'active'),
('Bachelor of Business Administration', 'BBA', 'Four-year undergraduate program in Business Administration', 4, 'bachelor', 4, 124, 70000.00, 'active'),
('Master of Computer Science', 'MSCS', 'Two-year graduate program in Computer Science', 1, 'master', 2, 60, 85000.00, 'active');

-- Insert sample faculty user
INSERT INTO users (email, password, full_name, phone, employee_id, date_of_birth, gender, address, role, status, email_verified) VALUES
('dr.ali@iqrauniversity.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Ali Ahmed', '+92-300-1111111', 'FAC001', '1980-03-15', 'male', 'House 456, Street 10, Islamabad', 'faculty', 'active', TRUE);

-- Insert faculty profile
INSERT INTO faculty_profiles (user_id, department_id, designation, qualification, specialization, experience_years, joining_date, office_location, salary, contract_type, status) VALUES
(2, 1, 'assistant_professor', 'PhD Computer Science', 'Artificial Intelligence, Machine Learning', 8, '2020-01-15', 'Block A, Room 105', 150000.00, 'permanent', 'active');

-- Insert sample student user
INSERT INTO users (email, password, full_name, phone, student_id, date_of_birth, gender, address, role, status, email_verified) VALUES
('student@iqrauniversity.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Muhammad Ahmad Khan', '+92-300-1234567', 'IU2024001', '2002-05-15', 'male', 'House 123, Street 5, Islamabad', 'student', 'active', TRUE);

-- Insert student profile
INSERT INTO student_profiles (user_id, program_id, admission_date, current_semester, cgpa, guardian_name, guardian_phone, guardian_email, blood_group, nationality, religion, cnic, status) VALUES
(3, 1, '2024-01-15', 1, 3.45, 'Muhammad Khan', '+92-300-9876543', 'mkhan@email.com', 'B+', 'Pakistani', 'Islam', '12345-6789012-3', 'enrolled');

-- Insert sample courses
INSERT INTO courses (name, code, description, credit_hours, department_id, program_id, semester, course_type, instructor_id, max_enrollment, status) VALUES
('Introduction to Programming', 'CS101', 'Basic programming concepts using C++', 3, 1, 1, 1, 'core', 2, 50, 'active'),
('Calculus I', 'MATH101', 'Differential and Integral Calculus', 3, 2, 1, 1, 'core', 2, 60, 'active'),
('English Composition', 'ENG101', 'Academic writing and communication skills', 3, 3, 1, 1, 'core', 2, 40, 'active'),
('Data Structures', 'CS201', 'Advanced data structures and algorithms', 3, 1, 1, 3, 'core', 2, 45, 'active'),
('Object Oriented Programming', 'CS102', 'OOP concepts using Java', 3, 1, 1, 2, 'core', 2, 50, 'active');

-- Insert sample enrollments
INSERT INTO enrollments (student_id, course_id, semester, year, enrollment_date, grade, grade_points, marks_obtained, total_marks, attendance_percentage, status) VALUES
(3, 1, 'Fall 2024', 2024, '2024-08-15', 'A-', 3.67, 82.0, 100.0, 92.5, 'completed'),
(3, 2, 'Fall 2024', 2024, '2024-08-15', 'A', 4.00, 87.8, 100.0, 95.0, 'completed'),
(3, 3, 'Fall 2024', 2024, '2024-08-15', 'B+', 3.33, 77.7, 100.0, 88.0, 'completed');

-- Insert sample schedules
INSERT INTO schedules (course_id, schedule_type, day_of_week, start_time, end_time, room_number, building, semester, year, instructor_id, status) VALUES
(1, 'class', 'monday', '09:00:00', '10:30:00', 'CS-101', 'Computer Science Block', 'Fall 2024', 2024, 2, 'active'),
(1, 'class', 'wednesday', '09:00:00', '10:30:00', 'CS-101', 'Computer Science Block', 'Fall 2024', 2024, 2, 'active'),
(2, 'class', 'tuesday', '11:00:00', '12:30:00', 'MATH-201', 'Mathematics Block', 'Fall 2024', 2024, 2, 'active'),
(3, 'class', 'thursday', '14:00:00', '15:30:00', 'ENG-301', 'English Block', 'Fall 2024', 2024, 2, 'active');

-- Insert sample digital ID card
INSERT INTO digital_id_cards (user_id, card_number, qr_code_data, issue_date, expiry_date, card_type, status) VALUES
(3, 'IU-ID-2024001', 'IU2024001|Muhammad Ahmad Khan|BSCS|2024', '2024-01-15', '2028-01-15', 'student', 'active');

-- Insert sample fees
INSERT INTO fees (student_id, fee_type, semester, year, amount, net_amount, due_date, status) VALUES
(3, 'tuition', 'Fall 2024', 2024, 75000.00, 75000.00, '2024-08-31', 'paid'),
(3, 'exam', 'Fall 2024', 2024, 5000.00, 5000.00, '2024-10-15', 'pending');

-- Insert sample announcements
INSERT INTO announcements (title, content, announcement_type, target_audience, priority, publish_date, is_published, created_by, status) VALUES
('Semester Registration Open', 'Registration for Spring 2025 semester is now open. Please visit the academic office or use the online portal.', 'academic', 'students', 'high', '2024-11-01 09:00:00', TRUE, 1, 'published'),
('Library Hours Extended', 'Library will remain open until 10 PM during exam week to facilitate student preparation.', 'general', 'all', 'medium', '2024-10-15 08:00:00', TRUE, 1, 'published');

-- Insert sample events
INSERT INTO events_seminars (title, description, event_type, venue, event_date, start_time, end_time, organizer_id, registration_required, max_participants, fee_amount, status, created_by) VALUES
('AI and Machine Learning Workshop', 'Comprehensive hands-on workshop covering AI/ML fundamentals and practical applications', 'workshop', 'Computer Lab 1', '2024-12-15', '09:00:00', '17:00:00', 2, TRUE, 30, 500.00, 'upcoming', 1),
('Annual Sports Day', 'University annual sports competition featuring various indoor and outdoor games', 'sports', 'Sports Ground', '2024-11-20', '08:00:00', '18:00:00', 1, TRUE, 200, 0.00, 'upcoming', 1);

-- Insert sample system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('university_name', 'Iqra University', 'string', 'Official name of the university', TRUE),
('academic_year', '2024-2025', 'string', 'Current academic year', TRUE),
('semester_fee_deadline_days', '30', 'number', 'Number of days before semester starts when fees are due', FALSE),
('max_course_enrollment', '60', 'number', 'Maximum number of students per course', FALSE),
('library_fine_per_day', '10', 'number', 'Fine amount per day for overdue books', FALSE);

-- Insert sample notifications
INSERT INTO notifications (user_id, title, message, notification_type, category, action_url) VALUES
(3, 'Fee Payment Reminder', 'Your exam fee of Rs. 5,000 is due on October 15, 2024. Please make the payment to avoid late fees.', 'reminder', 'financial', '/fees/payment'),
(3, 'New Assignment Posted', 'A new assignment has been posted for CS101 - Introduction to Programming. Due date: September 30, 2024.', 'info', 'academic', '/assignments/view/1');

-- =============================================
-- TRIGGERS FOR AUTOMATIC UPDATES
-- =============================================

DELIMITER //

-- Trigger to update available copies when book is issued
CREATE TRIGGER update_book_copies_after_issue
AFTER INSERT ON library_transactions
FOR EACH ROW
BEGIN
    IF NEW.transaction_type = 'issue' THEN
        UPDATE library_books 
        SET available_copies = available_copies - 1 
        WHERE id = NEW.book_id;
    END IF;
END//

-- Trigger to update available copies when book is returned
CREATE TRIGGER update_book_copies_after_return
AFTER UPDATE ON library_transactions
FOR EACH ROW
BEGIN
    IF OLD.status != 'returned' AND NEW.status = 'returned' THEN
        UPDATE library_books 
        SET available_copies = available_copies + 1 
        WHERE id = NEW.book_id;
    END IF;
END//

-- Trigger to update room occupancy when student is allocated
CREATE TRIGGER update_room_occupancy_after_allocation
AFTER INSERT ON hostel_allocations
FOR EACH ROW
BEGIN
    UPDATE hostel_rooms 
    SET current_occupancy = current_occupancy + 1,
        status = CASE 
            WHEN current_occupancy + 1 >= capacity THEN 'occupied'
            ELSE status
        END
    WHERE id = NEW.room_id;
END//

-- Trigger to update room occupancy when student checks out
CREATE TRIGGER update_room_occupancy_after_checkout
AFTER UPDATE ON hostel_allocations
FOR EACH ROW
BEGIN
    IF OLD.status != 'checkout' AND NEW.status = 'checkout' THEN
        UPDATE hostel_rooms 
        SET current_occupancy = current_occupancy - 1,
            status = CASE 
                WHEN current_occupancy - 1 = 0 THEN 'available'
                ELSE status
            END
        WHERE id = NEW.room_id;
    END IF;
END//

DELIMITER ;

-- =============================================
-- VIEWS FOR COMMON QUERIES
-- =============================================

-- Student performance view
CREATE VIEW student_performance_view AS
SELECT 
    u.id as student_id,
    u.full_name,
    u.student_id as student_number,
    sp.program_id,
    p.name as program_name,
    sp.current_semester,
    sp.cgpa,
    sp.total_credit_hours,
    COUNT(e.id) as total_courses,
    AVG(e.grade_points) as semester_gpa
FROM users u
JOIN student_profiles sp ON u.id = sp.user_id
JOIN programs p ON sp.program_id = p.id
LEFT JOIN enrollments e ON u.id = e.student_id
WHERE u.role = 'student'
GROUP BY u.id, sp.program_id;

-- Course enrollment summary view
CREATE VIEW course_enrollment_summary AS
SELECT 
    c.id as course_id,
    c.name as course_name,
    c.code as course_code,
    c.credit_hours,
    c.max_enrollment,
    COUNT(e.id) as current_enrollment,
    (c.max_enrollment - COUNT(e.id)) as available_seats,
    u.full_name as instructor_name
FROM courses c
LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'enrolled'
LEFT JOIN users u ON c.instructor_id = u.id
WHERE c.status = 'active'
GROUP BY c.id;

-- Fee summary view
CREATE VIEW fee_summary_view AS
SELECT 
    u.id as student_id,
    u.full_name,
    u.student_id as student_number,
    SUM(f.net_amount) as total_fees,
    SUM(f.paid_amount) as total_paid,
    SUM(f.net_amount - f.paid_amount) as outstanding_amount,
    COUNT(CASE WHEN f.status = 'overdue' THEN 1 END) as overdue_count
FROM users u
JOIN fees f ON u.id = f.student_id
WHERE u.role = 'student'
GROUP BY u.id;

-- =============================================
-- END OF DATABASE SCHEMA
-- =============================================