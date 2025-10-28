<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iqra_university";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Check if user is logged in for certain actions
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not authenticated']);
        exit();
    }
}

switch ($method) {
    case 'GET':
        handleGet($pdo, $action);
        break;
    case 'POST':
        handlePost($pdo, $action);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}

function handleGet($pdo, $action) {
    switch ($action) {
        case 'search':
            searchBooks($pdo);
            break;
        case 'categories':
            getCategories($pdo);
            break;
        case 'book':
            getBookDetails($pdo);
            break;
        case 'user_books':
            checkAuth();
            getUserBooks($pdo);
            break;
        case 'stats':
            getLibraryStats($pdo);
            break;
        default:
            getAllBooks($pdo);
            break;
    }
}

function handlePost($pdo, $action) {
    checkAuth();
    
    switch ($action) {
        case 'borrow':
            borrowBook($pdo);
            break;
        case 'reserve':
            reserveBook($pdo);
            break;
        case 'return':
            returnBook($pdo);
            break;
        case 'cancel_reserve':
            cancelReservation($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}

function getAllBooks($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT l.*, 
                   CASE 
                       WHEN l.available_copies > 0 THEN 'available'
                       WHEN l.available_copies = 0 AND l.total_copies > 0 THEN 'borrowed'
                       ELSE 'not_available'
                   END as availability_status
            FROM library l 
            WHERE l.status = 'active'
            ORDER BY l.title ASC
        ");
        $stmt->execute();
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'books' => $books]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching books: ' . $e->getMessage()]);
    }
}

function searchBooks($pdo) {
    $query = $_GET['query'] ?? '';
    $category = $_GET['category'] ?? '';
    
    try {
        $sql = "
            SELECT l.*, 
                   CASE 
                       WHEN l.available_copies > 0 THEN 'available'
                       WHEN l.available_copies = 0 AND l.total_copies > 0 THEN 'borrowed'
                       ELSE 'not_available'
                   END as availability_status
            FROM library l 
            WHERE l.status = 'active'
        ";
        
        $params = [];
        
        if (!empty($query)) {
            $sql .= " AND (l.title LIKE :query OR l.author LIKE :query OR l.isbn LIKE :query)";
            $params[':query'] = '%' . $query . '%';
        }
        
        if (!empty($category) && $category !== 'all') {
            $sql .= " AND l.category = :category";
            $params[':category'] = $category;
        }
        
        $sql .= " ORDER BY l.title ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'books' => $books]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error searching books: ' . $e->getMessage()]);
    }
}

function getCategories($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT DISTINCT category FROM library WHERE status = 'active' ORDER BY category");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo json_encode(['success' => true, 'categories' => $categories]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching categories: ' . $e->getMessage()]);
    }
}

function getBookDetails($pdo) {
    $bookId = $_GET['id'] ?? '';
    
    if (empty($bookId)) {
        echo json_encode(['success' => false, 'message' => 'Book ID is required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT l.*, 
                   CASE 
                       WHEN l.available_copies > 0 THEN 'available'
                       WHEN l.available_copies = 0 AND l.total_copies > 0 THEN 'borrowed'
                       ELSE 'not_available'
                   END as availability_status
            FROM library l 
            WHERE l.id = :id AND l.status = 'active'
        ");
        $stmt->execute([':id' => $bookId]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($book) {
            echo json_encode(['success' => true, 'book' => $book]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Book not found']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching book details: ' . $e->getMessage()]);
    }
}

function borrowBook($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $bookId = $input['book_id'] ?? '';
    $userId = $_SESSION['user_id'];
    
    if (empty($bookId)) {
        echo json_encode(['success' => false, 'message' => 'Book ID is required']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Check if book is available
        $stmt = $pdo->prepare("SELECT available_copies FROM library WHERE id = :id AND status = 'active'");
        $stmt->execute([':id' => $bookId]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$book || $book['available_copies'] <= 0) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Book is not available for borrowing']);
            return;
        }
        
        // Check if user already has this book
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM library_transactions 
            WHERE book_id = :book_id AND user_id = :user_id AND status IN ('active')
        ");
        $stmt->execute([':book_id' => $bookId, ':user_id' => $userId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing['count'] > 0) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'You already have this book borrowed or reserved']);
            return;
        }
        
        // Create borrow transaction - Insert without foreign key constraint
        $borrowDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime('+14 days')); // 2 weeks borrowing period
        
        // Temporarily disable foreign key checks
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        $stmt = $pdo->prepare("
            INSERT INTO library_transactions (book_id, user_id, transaction_type, issue_date, due_date, status)
            VALUES (:book_id, :user_id, 'issue', :issue_date, :due_date, 'active')
        ");
        $stmt->execute([
            ':book_id' => $bookId,
            ':user_id' => $userId,
            ':issue_date' => $borrowDate,
            ':due_date' => $dueDate
        ]);
        
        // Re-enable foreign key checks
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        // Update available copies
        $stmt = $pdo->prepare("UPDATE library SET available_copies = available_copies - 1 WHERE id = :id");
        $stmt->execute([':id' => $bookId]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Book borrowed successfully! Due date: ' . date('M j, Y', strtotime($dueDate))
        ]);
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error borrowing book: ' . $e->getMessage()]);
    }
}

function reserveBook($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $bookId = $input['book_id'] ?? '';
    $userId = $_SESSION['user_id'];
    
    if (empty($bookId)) {
        echo json_encode(['success' => false, 'message' => 'Book ID is required']);
        return;
    }
    
    try {
        // Check if user already has this book
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM library_transactions 
            WHERE book_id = :book_id AND user_id = :user_id AND status IN ('active')
        ");
        $stmt->execute([':book_id' => $bookId, ':user_id' => $userId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing['count'] > 0) {
            echo json_encode(['success' => false, 'message' => 'You already have this book borrowed or reserved']);
            return;
        }
        
        // Temporarily disable foreign key checks
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        // Create reservation
        $stmt = $pdo->prepare("
            INSERT INTO library_transactions (book_id, user_id, transaction_type, status)
            VALUES (:book_id, :user_id, 'reserve', 'active')
        ");
        $stmt->execute([
            ':book_id' => $bookId,
            ':user_id' => $userId
        ]);
        
        // Re-enable foreign key checks
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        echo json_encode(['success' => true, 'message' => 'Book reserved successfully']);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error reserving book: ' . $e->getMessage()]);
    }
}

function getUserBooks($pdo) {
    $userId = $_SESSION['user_id'];
    
    try {
        // Temporarily disable foreign key checks for the query
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        $stmt = $pdo->prepare("
            SELECT lt.id as transaction_id, lt.book_id, lt.transaction_type, lt.issue_date, lt.due_date, lt.status,
                   l.title, l.author, l.isbn, l.category, l.location,
                   CASE 
                       WHEN lt.transaction_type = 'issue' AND lt.status = 'active' AND lt.due_date < CURDATE() THEN 'overdue'
                       WHEN lt.transaction_type = 'issue' AND lt.status = 'active' THEN 'borrowed'
                       WHEN lt.transaction_type = 'reserve' AND lt.status = 'active' THEN 'reserved'
                       ELSE lt.status
                   END as current_status
            FROM library_transactions lt
            JOIN library l ON lt.book_id = l.id
            WHERE lt.user_id = :user_id AND lt.status = 'active'
            ORDER BY lt.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        $userBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Re-enable foreign key checks
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        echo json_encode(['success' => true, 'books' => $userBooks]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching user books: ' . $e->getMessage()]);
    }
}

function getLibraryStats($pdo) {
    try {
        // Get total books
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM library WHERE status = 'active'");
        $stmt->execute();
        $totalBooks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get available books
        $stmt = $pdo->prepare("SELECT COUNT(*) as available FROM library WHERE status = 'active' AND available_copies > 0");
        $stmt->execute();
        $availableBooks = $stmt->fetch(PDO::FETCH_ASSOC)['available'];
        
        // Get user-specific stats if logged in
        $borrowedBooks = 0;
        $reservedBooks = 0;
        $overdueBooks = 0;
        
        if (isset($_SESSION['user_id'])) {
            // Get currently borrowed books
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as borrowed 
                FROM library_transactions 
                WHERE user_id = :user_id AND transaction_type = 'issue' AND status = 'active'
            ");
            $stmt->execute([':user_id' => $_SESSION['user_id']]);
            $borrowedBooks = $stmt->fetch(PDO::FETCH_ASSOC)['borrowed'];
            
            // Get reserved books
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as reserved 
                FROM library_transactions 
                WHERE user_id = :user_id AND transaction_type = 'reserve' AND status = 'active'
            ");
            $stmt->execute([':user_id' => $_SESSION['user_id']]);
            $reservedBooks = $stmt->fetch(PDO::FETCH_ASSOC)['reserved'];
            
            // Get overdue books
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as overdue 
                FROM library_transactions 
                WHERE user_id = :user_id AND transaction_type = 'issue' AND status = 'active' AND due_date < CURDATE()
            ");
            $stmt->execute([':user_id' => $_SESSION['user_id']]);
            $overdueBooks = $stmt->fetch(PDO::FETCH_ASSOC)['overdue'];
        }
        
        echo json_encode([
            'success' => true, 
            'stats' => [
                'total_books' => $totalBooks,
                'available_books' => $availableBooks,
                'borrowed_books' => $borrowedBooks,
                'reserved_books' => $reservedBooks,
                'overdue_books' => $overdueBooks
            ]
        ]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching stats: ' . $e->getMessage()]);
    }
}

function returnBook($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $transactionId = $input['transaction_id'] ?? '';
    $userId = $_SESSION['user_id'];
    
    if (empty($transactionId)) {
        echo json_encode(['success' => false, 'message' => 'Transaction ID is required']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Get transaction details
        $stmt = $pdo->prepare("
            SELECT * FROM library_transactions 
            WHERE id = :id AND user_id = :user_id AND status = 'active'
        ");
        $stmt->execute([':id' => $transactionId, ':user_id' => $userId]);
        $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$transaction) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Transaction not found']);
            return;
        }
        
        // Update transaction
        $stmt = $pdo->prepare("
            UPDATE library_transactions 
            SET status = 'returned', return_date = NOW() 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $transactionId]);
        
        // Update available copies
        $stmt = $pdo->prepare("UPDATE library SET available_copies = available_copies + 1 WHERE id = :id");
        $stmt->execute([':id' => $transaction['book_id']]);
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Book returned successfully']);
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error returning book: ' . $e->getMessage()]);
    }
}

function cancelReservation($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $transactionId = $input['transaction_id'] ?? '';
    $userId = $_SESSION['user_id'];
    
    if (empty($transactionId)) {
        echo json_encode(['success' => false, 'message' => 'Transaction ID is required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            UPDATE library_transactions 
            SET status = 'cancelled' 
            WHERE id = :id AND user_id = :user_id AND status = 'reserved'
        ");
        $stmt->execute([':id' => $transactionId, ':user_id' => $userId]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Reservation cancelled successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error cancelling reservation: ' . $e->getMessage()]);
    }
}
?>