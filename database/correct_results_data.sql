-- =============================================
-- Correct Sample Data for Result System
-- =============================================

USE iqra_university;

-- Insert sample exam results for existing students (IDs: 6, 7, 8, 9, 10)
INSERT INTO exam_results (exam_id, student_id, marks_obtained, total_marks, percentage, grade, grade_points, remarks, status) VALUES
-- Mohsin Ali (ID: 6, Student ID: 110490) results
(1, 6, 42, 50, 84.00, 'A', 4.0, 'Excellent performance', 'present'),
(2, 6, 78, 100, 78.00, 'B+', 3.5, 'Good understanding of concepts', 'present'),
(3, 6, 38, 50, 76.00, 'B+', 3.5, 'Well done', 'present'),
(4, 6, 72, 100, 72.00, 'B', 3.0, 'Satisfactory performance', 'present'),
(5, 6, 35, 50, 70.00, 'B', 3.0, 'Good effort', 'present'),
(6, 6, 68, 100, 68.00, 'B', 3.0, 'Average performance', 'present'),

-- Ahmed Ali Khan (ID: 7, Student ID: IU-2021-001) results
(1, 7, 45, 50, 90.00, 'A+', 4.0, 'Outstanding performance', 'present'),
(2, 7, 85, 100, 85.00, 'A', 4.0, 'Excellent work', 'present'),
(3, 7, 44, 50, 88.00, 'A', 4.0, 'Excellent', 'present'),
(4, 7, 82, 100, 82.00, 'A-', 3.7, 'Very good performance', 'present'),
(5, 7, 42, 50, 84.00, 'A', 4.0, 'Excellent understanding', 'present'),
(6, 7, 79, 100, 79.00, 'B+', 3.5, 'Good performance', 'present'),

-- Fatima Shah (ID: 8, Student ID: IU-2021-002) results
(1, 8, 47, 50, 94.00, 'A+', 4.0, 'Exceptional performance', 'present'),
(2, 8, 88, 100, 88.00, 'A', 4.0, 'Excellent work', 'present'),
(3, 8, 46, 50, 92.00, 'A+', 4.0, 'Outstanding', 'present'),
(4, 8, 85, 100, 85.00, 'A', 4.0, 'Excellent performance', 'present'),
(5, 8, 44, 50, 88.00, 'A', 4.0, 'Excellent understanding', 'present'),
(6, 8, 83, 100, 83.00, 'A-', 3.7, 'Very good work', 'present'),

-- Hassan Malik (ID: 9, Student ID: IU-2021-003) results
(1, 9, 28, 50, 56.00, 'C', 2.0, 'Needs significant improvement', 'present'),
(2, 9, 52, 100, 52.00, 'C-', 1.7, 'Below expectations', 'present'),
(3, 9, 30, 50, 60.00, 'C', 2.0, 'Marginal performance', 'present'),
(4, 9, 55, 100, 55.00, 'C', 2.0, 'Needs improvement', 'present'),

-- Ayesha Ahmed (ID: 10, Student ID: IU-2021-004) results
(1, 10, 43, 50, 86.00, 'A', 4.0, 'Excellent work', 'present'),
(2, 10, 81, 100, 81.00, 'A-', 3.7, 'Very good', 'present'),
(3, 10, 40, 50, 80.00, 'A-', 3.7, 'Very good performance', 'present'),
(4, 10, 75, 100, 75.00, 'B+', 3.5, 'Good work', 'present');