-- =============================================
-- Student Performance Table
-- For storing individual performance records
-- =============================================

USE iqra_university;

CREATE TABLE IF NOT EXISTS student_performance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    gpa DECIMAL(3,2) DEFAULT NULL,
    cgpa DECIMAL(3,2) DEFAULT NULL,
    percentage DECIMAL(5,2) DEFAULT NULL,
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id),
    UNIQUE KEY unique_student_semester (student_id, semester),
    INDEX idx_student_id (student_id),
    INDEX idx_semester (semester)
);