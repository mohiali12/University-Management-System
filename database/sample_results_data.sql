-- =============================================
-- Sample Data for Result System
-- =============================================

USE iqra_university;

-- Insert sample students
INSERT INTO users (email, password, full_name, phone, student_id, date_of_birth, gender, address, city, role, status) VALUES
('ahmed.ali@student.iqra.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmed Ali Khan', '03001234567', 'IU-2021-001', '2000-05-15', 'male', 'House 123, Block A, Gulshan-e-Iqbal', 'Karachi', 'student', 'active'),
('fatima.shah@student.iqra.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatima Shah', '03009876543', 'IU-2021-002', '2001-03-22', 'female', 'Flat 45, Clifton Block 5', 'Karachi', 'student', 'active'),
('hassan.malik@student.iqra.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hassan Malik', '03005555555', 'IU-2021-003', '2000-12-10', 'male', 'House 67, DHA Phase 2', 'Karachi', 'student', 'active'),
('ayesha.ahmed@student.iqra.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ayesha Ahmed', '03007777777', 'IU-2021-004', '2001-08-18', 'female', 'Apartment 12, North Nazimabad', 'Karachi', 'student', 'active'),
('usman.khan@student.iqra.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Usman Khan', '03003333333', 'IU-2021-005', '2000-11-25', 'male', 'House 89, Malir Cantonment', 'Karachi', 'student', 'active');

-- Insert sample departments
INSERT INTO departments (name, code, description, contact_email, contact_phone, office_location, established_year, status) VALUES
('Computer Science', 'CS', 'Department of Computer Science and Information Technology', 'cs@iqra.edu.pk', '021-1111111', 'Block A, 2nd Floor', 2010, 'active'),
('Business Administration', 'BBA', 'Department of Business Administration and Management', 'bba@iqra.edu.pk', '021-2222222', 'Block B, 1st Floor', 2008, 'active'),
('Engineering', 'ENG', 'Department of Engineering Sciences', 'eng@iqra.edu.pk', '021-3333333', 'Block C, 3rd Floor', 2012, 'active');

-- Insert sample programs
INSERT INTO programs (name, code, description, department_id, degree_type, duration_years, total_credit_hours, fee_per_semester, status) VALUES
('Bachelor of Computer Science', 'BSCS', 'Four-year undergraduate program in Computer Science', 1, 'bachelor', 4, 136, 75000.00, 'active'),
('Bachelor of Business Administration', 'BBA', 'Four-year undergraduate program in Business Administration', 2, 'bachelor', 4, 124, 65000.00, 'active'),
('Bachelor of Software Engineering', 'BSE', 'Four-year undergraduate program in Software Engineering', 1, 'bachelor', 4, 140, 80000.00, 'active');

-- Insert sample courses
INSERT INTO courses (name, code, description, credit_hours, department_id, program_id, semester, course_type, status) VALUES
('Programming Fundamentals', 'CS101', 'Introduction to programming concepts using C++', 3, 1, 1, 1, 'core', 'active'),
('Object Oriented Programming', 'CS201', 'Advanced programming concepts using OOP principles', 3, 1, 1, 2, 'core', 'active'),
('Data Structures and Algorithms', 'CS301', 'Implementation and analysis of data structures and algorithms', 3, 1, 1, 3, 'core', 'active'),
('Database Systems', 'CS401', 'Design and implementation of database management systems', 3, 1, 1, 4, 'core', 'active'),
('Web Development', 'CS501', 'Full-stack web development using modern technologies', 3, 1, 1, 5, 'elective', 'active'),
('Business Mathematics', 'BBA101', 'Mathematical concepts for business applications', 3, 2, 2, 1, 'core', 'active'),
('Principles of Management', 'BBA201', 'Fundamental concepts of business management', 3, 2, 2, 2, 'core', 'active'),
('Marketing Management', 'BBA301', 'Strategic marketing concepts and practices', 3, 2, 2, 3, 'core', 'active');

-- Insert student profiles
INSERT INTO student_profiles (user_id, program_id, admission_date, current_semester, cgpa, total_credit_hours, guardian_name, guardian_phone, blood_group, nationality, cnic, status) VALUES
(1, 1, '2021-09-01', 6, 3.45, 90, 'Muhammad Ali Khan', '03001111111', 'B+', 'Pakistani', '42101-1234567-1', 'enrolled'),
(2, 1, '2021-09-01', 6, 3.78, 90, 'Syed Shah', '03002222222', 'A+', 'Pakistani', '42101-2345678-2', 'enrolled'),
(3, 2, '2021-09-01', 6, 3.12, 84, 'Abdul Malik', '03003333333', 'O+', 'Pakistani', '42101-3456789-3', 'enrolled'),
(4, 1, '2021-09-01', 6, 3.89, 90, 'Tariq Ahmed', '03004444444', 'AB+', 'Pakistani', '42101-4567890-4', 'enrolled'),
(5, 3, '2021-09-01', 6, 3.23, 96, 'Imran Khan', '03005555555', 'B-', 'Pakistani', '42101-5678901-5', 'enrolled');

-- Insert sample exams
INSERT INTO exams (course_id, exam_type, exam_date, start_time, end_time, total_marks, passing_marks, room_number, instructions, status) VALUES
(1, 'midterm', '2024-03-15', '09:00:00', '11:00:00', 50, 25, 'Room 101', 'Bring calculator and ID card', 'completed'),
(1, 'final', '2024-05-20', '09:00:00', '12:00:00', 100, 50, 'Room 101', 'Final examination - 3 hours duration', 'completed'),
(2, 'midterm', '2024-03-18', '14:00:00', '16:00:00', 50, 25, 'Room 102', 'Programming exam on computers', 'completed'),
(2, 'final', '2024-05-22', '09:00:00', '12:00:00', 100, 50, 'Room 102', 'Final programming examination', 'completed'),
(3, 'midterm', '2024-03-20', '10:00:00', '12:00:00', 50, 25, 'Room 103', 'Theory and practical questions', 'completed'),
(3, 'final', '2024-05-25', '14:00:00', '17:00:00', 100, 50, 'Room 103', 'Comprehensive final exam', 'completed'),
(4, 'midterm', '2024-03-22', '09:00:00', '11:00:00', 50, 25, 'Room 104', 'Database design questions', 'completed'),
(4, 'final', '2024-05-28', '09:00:00', '12:00:00', 100, 50, 'Room 104', 'Final database examination', 'completed'),
(6, 'midterm', '2024-03-25', '11:00:00', '13:00:00', 50, 25, 'Room 201', 'Mathematical calculations allowed', 'completed'),
(6, 'final', '2024-05-30', '14:00:00', '17:00:00', 100, 50, 'Room 201', 'Final mathematics exam', 'completed');

-- Insert sample exam results
INSERT INTO exam_results (exam_id, student_id, marks_obtained, total_marks, percentage, grade, grade_points, remarks, status) VALUES
-- Ahmed Ali Khan (Student ID: IU-2021-001) - CS Student
(1, 1, 42, 50, 84.00, 'A', 4.0, 'Excellent performance', 'published'),
(2, 1, 78, 100, 78.00, 'B+', 3.5, 'Good understanding of concepts', 'published'),
(3, 1, 38, 50, 76.00, 'B+', 3.5, 'Well done', 'published'),
(4, 1, 72, 100, 72.00, 'B', 3.0, 'Satisfactory performance', 'published'),
(5, 1, 35, 50, 70.00, 'B', 3.0, 'Good effort', 'published'),
(6, 1, 68, 100, 68.00, 'B', 3.0, 'Average performance', 'published'),
(7, 1, 40, 50, 80.00, 'A-', 3.7, 'Very good', 'published'),
(8, 1, 75, 100, 75.00, 'B+', 3.5, 'Good work', 'published'),

-- Fatima Shah (Student ID: IU-2021-002) - CS Student
(1, 2, 45, 50, 90.00, 'A+', 4.0, 'Outstanding performance', 'published'),
(2, 2, 85, 100, 85.00, 'A', 4.0, 'Excellent work', 'published'),
(3, 2, 44, 50, 88.00, 'A', 4.0, 'Excellent', 'published'),
(4, 2, 82, 100, 82.00, 'A-', 3.7, 'Very good performance', 'published'),
(5, 2, 42, 50, 84.00, 'A', 4.0, 'Excellent understanding', 'published'),
(6, 2, 79, 100, 79.00, 'B+', 3.5, 'Good performance', 'published'),
(7, 2, 43, 50, 86.00, 'A', 4.0, 'Excellent work', 'published'),
(8, 2, 81, 100, 81.00, 'A-', 3.7, 'Very good', 'published'),

-- Hassan Malik (Student ID: IU-2021-003) - BBA Student
(9, 3, 32, 50, 64.00, 'C+', 2.5, 'Needs improvement', 'published'),
(10, 3, 58, 100, 58.00, 'C', 2.0, 'Below average', 'published'),

-- Ayesha Ahmed (Student ID: IU-2021-004) - CS Student
(1, 4, 47, 50, 94.00, 'A+', 4.0, 'Exceptional performance', 'published'),
(2, 4, 88, 100, 88.00, 'A', 4.0, 'Excellent work', 'published'),
(3, 4, 46, 50, 92.00, 'A+', 4.0, 'Outstanding', 'published'),
(4, 4, 85, 100, 85.00, 'A', 4.0, 'Excellent performance', 'published'),
(5, 4, 44, 50, 88.00, 'A', 4.0, 'Excellent understanding', 'published'),
(6, 4, 83, 100, 83.00, 'A-', 3.7, 'Very good work', 'published'),
(7, 4, 45, 50, 90.00, 'A+', 4.0, 'Outstanding performance', 'published'),
(8, 4, 87, 100, 87.00, 'A', 4.0, 'Excellent', 'published'),

-- Usman Khan (Student ID: IU-2021-005) - Software Engineering Student
(1, 5, 28, 50, 56.00, 'C', 2.0, 'Needs significant improvement', 'published'),
(2, 5, 52, 100, 52.00, 'C-', 1.7, 'Below expectations', 'published'),
(3, 5, 30, 50, 60.00, 'C', 2.0, 'Marginal performance', 'published'),
(4, 5, 55, 100, 55.00, 'C', 2.0, 'Needs improvement', 'published');

-- Insert enrollments for the students
INSERT INTO enrollments (student_id, course_id, semester, year, enrollment_date, grade, grade_points, marks_obtained, total_marks, status) VALUES
-- Ahmed Ali Khan enrollments
(1, 1, 'Fall 2021', 2021, '2021-09-01', 'B+', 3.5, 120, 150, 'completed'),
(1, 2, 'Spring 2022', 2022, '2022-01-15', 'B', 3.0, 110, 150, 'completed'),
(1, 3, 'Fall 2022', 2022, '2022-09-01', 'B', 3.0, 103, 150, 'completed'),
(1, 4, 'Spring 2023', 2023, '2023-01-15', 'B+', 3.5, 115, 150, 'completed'),

-- Fatima Shah enrollments
(2, 1, 'Fall 2021', 2021, '2021-09-01', 'A', 4.0, 130, 150, 'completed'),
(2, 2, 'Spring 2022', 2022, '2022-01-15', 'A-', 3.7, 126, 150, 'completed'),
(2, 3, 'Fall 2022', 2022, '2022-09-01', 'A', 4.0, 121, 150, 'completed'),
(2, 4, 'Spring 2023', 2023, '2023-01-15', 'A-', 3.7, 124, 150, 'completed'),

-- Hassan Malik enrollments (BBA student)
(3, 6, 'Fall 2021', 2021, '2021-09-01', 'C', 2.0, 90, 150, 'completed'),

-- Ayesha Ahmed enrollments
(4, 1, 'Fall 2021', 2021, '2021-09-01', 'A+', 4.0, 135, 150, 'completed'),
(4, 2, 'Spring 2022', 2022, '2022-01-15', 'A', 4.0, 133, 150, 'completed'),
(4, 3, 'Fall 2022', 2022, '2022-09-01', 'A', 4.0, 127, 150, 'completed'),
(4, 4, 'Spring 2023', 2023, '2023-01-15', 'A', 4.0, 132, 150, 'completed'),

-- Usman Khan enrollments
(5, 1, 'Fall 2021', 2021, '2021-09-01', 'C-', 1.7, 80, 150, 'completed'),
(5, 2, 'Spring 2022', 2022, '2022-01-15', 'C', 2.0, 85, 150, 'completed');