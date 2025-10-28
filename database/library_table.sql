-- =============================================
-- Library Management System Tables
-- For Iqra University Management System
-- =============================================

USE iqra_university;

-- =============================================
-- LIBRARY TABLE - Books Management
-- =============================================

CREATE TABLE IF NOT EXISTS library (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    category ENUM('Computer Science', 'Software Engineering', 'Programming', 'Database', 'Web Development', 'Mobile Development', 'AI/ML', 'Cybersecurity', 'Data Structures', 'Algorithms') NOT NULL,
    publisher VARCHAR(255),
    publication_year INT,
    edition VARCHAR(50),
    pages INT,
    language VARCHAR(50) DEFAULT 'English',
    description TEXT,
    location VARCHAR(100), -- Shelf location in library
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    status ENUM('active', 'inactive', 'damaged', 'lost') DEFAULT 'active',
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_category (category),
    INDEX idx_isbn (isbn)
);

-- =============================================
-- LIBRARY TRANSACTIONS TABLE - Borrowing Records
-- =============================================

CREATE TABLE IF NOT EXISTS library_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    user_id INT NOT NULL,
    transaction_type ENUM('borrow', 'return', 'reserve', 'cancel_reserve') NOT NULL,
    borrow_date TIMESTAMP NULL,
    due_date TIMESTAMP NULL,
    return_date TIMESTAMP NULL,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('active', 'returned', 'overdue', 'reserved', 'cancelled') DEFAULT 'active',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES library(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id),
    INDEX idx_book_id (book_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
);

-- =============================================
-- INSERT SAMPLE BOOKS DATA
-- Computer Science and Software Engineering Books
-- =============================================

INSERT INTO library (title, author, isbn, category, publisher, publication_year, edition, pages, description, location, total_copies, available_copies) VALUES

-- Computer Science Books
('Introduction to Algorithms', 'Thomas H. Cormen, Charles E. Leiserson', '9780262033848', 'Algorithms', 'MIT Press', 2009, '3rd Edition', 1312, 'Comprehensive introduction to algorithms and data structures', 'CS-A1-001', 3, 3),
('Computer Networks', 'Andrew S. Tanenbaum', '9780132126953', 'Computer Science', 'Pearson', 2010, '5th Edition', 960, 'Comprehensive guide to computer networking concepts', 'CS-A1-002', 2, 2),
('Operating System Concepts', 'Abraham Silberschatz, Peter Galvin', '9781118063330', 'Computer Science', 'Wiley', 2012, '9th Edition', 944, 'Fundamental concepts of operating systems', 'CS-A1-003', 2, 1),
('Database System Concepts', 'Abraham Silberschatz, Henry Korth', '9780073523323', 'Database', 'McGraw-Hill', 2010, '6th Edition', 1376, 'Comprehensive database management systems guide', 'CS-A2-001', 2, 2),
('Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', '9780136042594', 'AI/ML', 'Pearson', 2009, '3rd Edition', 1152, 'Comprehensive introduction to artificial intelligence', 'CS-A2-002', 2, 1),

-- Software Engineering Books
('Software Engineering: A Practitioner\'s Approach', 'Roger Pressman', '9780078022128', 'Software Engineering', 'McGraw-Hill', 2014, '8th Edition', 976, 'Comprehensive software engineering methodology', 'SE-B1-001', 3, 2),
('Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', '9780132350884', 'Software Engineering', 'Prentice Hall', 2008, '1st Edition', 464, 'Best practices for writing clean, maintainable code', 'SE-B1-002', 2, 2),
('Design Patterns: Elements of Reusable Object-Oriented Software', 'Erich Gamma, Richard Helm', '9780201633610', 'Software Engineering', 'Addison-Wesley', 1994, '1st Edition', 395, 'Classic design patterns in object-oriented programming', 'SE-B1-003', 2, 1),
('The Mythical Man-Month', 'Frederick P. Brooks Jr.', '9780201835953', 'Software Engineering', 'Addison-Wesley', 1995, '2nd Edition', 322, 'Essays on software engineering and project management', 'SE-B2-001', 2, 2),
('Refactoring: Improving the Design of Existing Code', 'Martin Fowler', '9780201485677', 'Software Engineering', 'Addison-Wesley', 1999, '1st Edition', 431, 'Techniques for improving code structure and design', 'SE-B2-002', 2, 1),

-- Programming Books
('The C Programming Language', 'Brian Kernighan, Dennis Ritchie', '9780131103627', 'Programming', 'Prentice Hall', 1988, '2nd Edition', 272, 'Classic introduction to C programming', 'PR-C1-001', 3, 3),
('Effective Java', 'Joshua Bloch', '9780134685991', 'Programming', 'Addison-Wesley', 2017, '3rd Edition', 416, 'Best practices for Java programming', 'PR-C1-002', 2, 2),
('Python Crash Course', 'Eric Matthes', '9781593279288', 'Programming', 'No Starch Press', 2019, '2nd Edition', 544, 'Hands-on introduction to Python programming', 'PR-C1-003', 3, 2),
('JavaScript: The Good Parts', 'Douglas Crockford', '9780596517748', 'Programming', 'O\'Reilly Media', 2008, '1st Edition', 176, 'Essential JavaScript programming concepts', 'PR-C2-001', 2, 1),
('Head First Design Patterns', 'Eric Freeman, Elisabeth Robson', '9780596007126', 'Programming', 'O\'Reilly Media', 2004, '1st Edition', 694, 'Design patterns explained with examples', 'PR-C2-002', 2, 2),

-- Web Development Books
('HTML and CSS: Design and Build Websites', 'Jon Duckett', '9781118008188', 'Web Development', 'Wiley', 2011, '1st Edition', 490, 'Introduction to HTML and CSS for web development', 'WD-D1-001', 2, 2),
('Learning React: Modern Patterns for Developing React Apps', 'Alex Banks, Eve Porcello', '9781492051718', 'Web Development', 'O\'Reilly Media', 2020, '2nd Edition', 310, 'Modern React development patterns and practices', 'WD-D1-002', 2, 1),
('Node.js Design Patterns', 'Mario Casciaro, Luciano Mammino', '9781785885587', 'Web Development', 'Packt Publishing', 2020, '3rd Edition', 664, 'Advanced Node.js development patterns', 'WD-D1-003', 2, 2),

-- Mobile Development Books
('Android Programming: The Big Nerd Ranch Guide', 'Bill Phillips, Chris Stewart', '9780135245125', 'Mobile Development', 'Big Nerd Ranch Guides', 2019, '4th Edition', 688, 'Comprehensive Android app development guide', 'MD-E1-001', 2, 1),
('iOS Programming: The Big Nerd Ranch Guide', 'Christian Keur, Aaron Hillegass', '9780135264027', 'Mobile Development', 'Big Nerd Ranch Guides', 2020, '7th Edition', 608, 'Complete iOS app development guide', 'MD-E1-002', 2, 2),

-- Cybersecurity Books
('The Web Application Hacker\'s Handbook', 'Dafydd Stuttard, Marcus Pinto', '9781118026472', 'Cybersecurity', 'Wiley', 2011, '2nd Edition', 912, 'Comprehensive web application security testing', 'CY-F1-001', 2, 1),
('Computer Security: Principles and Practice', 'William Stallings, Lawrie Brown', '9780133773927', 'Cybersecurity', 'Pearson', 2014, '3rd Edition', 816, 'Fundamental computer security principles', 'CY-F1-002', 2, 2),

-- Data Structures Books
('Data Structures and Algorithms in Java', 'Robert Lafore', '9780672324536', 'Data Structures', 'Sams Publishing', 2002, '2nd Edition', 800, 'Data structures implementation in Java', 'DS-G1-001', 2, 2),
('Cracking the Coding Interview', 'Gayle Laakmann McDowell', '9780984782857', 'Data Structures', 'CareerCup', 2015, '6th Edition', 687, 'Programming interview preparation with data structures', 'DS-G1-002', 3, 1);