-- =============================================
-- Simple Sample Data for Result System
-- =============================================

USE iqra_university;

-- Insert sample exams (using existing course IDs)
INSERT INTO exams (course_id, exam_type, title, exam_date, start_time, end_time, total_marks, venue, instructions, status) VALUES
(1, 'midterm', 'Programming Fundamentals Midterm', '2024-03-15', '09:00:00', '11:00:00', 50, 'Room 101', 'Bring calculator and ID card', 'completed'),
(1, 'final', 'Programming Fundamentals Final', '2024-05-20', '09:00:00', '12:00:00', 100, 'Room 101', 'Final examination - 3 hours duration', 'completed'),
(2, 'midterm', 'OOP Midterm Exam', '2024-03-18', '14:00:00', '16:00:00', 50, 'Room 102', 'Programming exam on computers', 'completed'),
(2, 'final', 'OOP Final Exam', '2024-05-22', '09:00:00', '12:00:00', 100, 'Room 102', 'Final programming examination', 'completed'),
(3, 'midterm', 'Data Structures Midterm', '2024-03-20', '10:00:00', '12:00:00', 50, 'Room 103', 'Theory and practical questions', 'completed'),
(3, 'final', 'Data Structures Final', '2024-05-25', '14:00:00', '17:00:00', 100, 'Room 103', 'Comprehensive final exam', 'completed');

-- Get existing student IDs
-- We'll use the existing users with role='student'

-- Insert sample exam results for existing students
-- Assuming student IDs 1, 2, 3 exist (we'll check first)

INSERT INTO exam_results (exam_id, student_id, marks_obtained, total_marks, percentage, grade, grade_points, remarks, status) VALUES
-- Student 1 results
(1, 1, 42, 50, 84.00, 'A', 4.0, 'Excellent performance', 'present'),
(2, 1, 78, 100, 78.00, 'B+', 3.5, 'Good understanding of concepts', 'present'),
(3, 1, 38, 50, 76.00, 'B+', 3.5, 'Well done', 'present'),
(4, 1, 72, 100, 72.00, 'B', 3.0, 'Satisfactory performance', 'present'),
(5, 1, 35, 50, 70.00, 'B', 3.0, 'Good effort', 'present'),
(6, 1, 68, 100, 68.00, 'B', 3.0, 'Average performance', 'present'),

-- Student 2 results
(1, 2, 45, 50, 90.00, 'A+', 4.0, 'Outstanding performance', 'present'),
(2, 2, 85, 100, 85.00, 'A', 4.0, 'Excellent work', 'present'),
(3, 2, 44, 50, 88.00, 'A', 4.0, 'Excellent', 'present'),
(4, 2, 82, 100, 82.00, 'A-', 3.7, 'Very good performance', 'present'),
(5, 2, 42, 50, 84.00, 'A', 4.0, 'Excellent understanding', 'present'),
(6, 2, 79, 100, 79.00, 'B+', 3.5, 'Good performance', 'present'),

-- Student 3 results
(1, 3, 28, 50, 56.00, 'C', 2.0, 'Needs significant improvement', 'present'),
(2, 3, 52, 100, 52.00, 'C-', 1.7, 'Below expectations', 'present'),
(3, 3, 30, 50, 60.00, 'C', 2.0, 'Marginal performance', 'present'),
(4, 3, 55, 100, 55.00, 'C', 2.0, 'Needs improvement', 'present');