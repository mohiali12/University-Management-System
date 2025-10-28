<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get user information
$userName = $_SESSION['full_name'] ?? $_SESSION['name'] ?? 'Student';
$studentId = $_SESSION['student_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library - EduMate</title>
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
            max-width: 100%;
            width: 100%;
            margin: 0;
            padding: 0 20px;
            background: rgba(240, 242, 245, 0.1);
            backdrop-filter: blur(10px);
            min-height: 100vh;
            position: relative;
        }

        .header {
            background: transparent;
            padding: 15px 25px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: none;
        }

        .main-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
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
            display: none;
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



        .content {
            padding: 20px;
            width: 100%;
            max-width: none;
        }

        .search-section {
            margin-bottom: 30px;
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: none;
            border-radius: 12px;
            background: #e2e8f0;
            font-size: 16px;
            color: #2d3748;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            background: #cbd5e0;
            transform: translateY(-1px);
        }

        .search-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #667eea;
            font-size: 18px;
            cursor: pointer;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-tab {
            padding: 8px 16px;
            background: #e2e8f0;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .books-section {
            margin-top: 30px;
            width: 100%;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .books-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .book-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            width: 100%;
        }

        .book-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .book-info {
            display: flex;
            gap: 15px;
        }

        .book-cover {
            width: 60px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }

        .book-details {
            flex: 1;
        }

        .book-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .book-author {
            font-size: 14px;
            color: #718096;
            margin-bottom: 5px;
        }

        .book-category {
            font-size: 12px;
            color: #667eea;
            background: #e6f3ff;
            padding: 2px 8px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .book-status {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-available {
            background: #d4edda;
            color: #155724;
        }

        .status-borrowed {
            background: #f8d7da;
            color: #721c24;
        }

        .status-reserved {
            background: #fff3cd;
            color: #856404;
        }

        .book-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .my-books-section {
            margin-bottom: 30px;
        }

        .borrowed-book {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .due-date {
            font-size: 12px;
            color: #e53e3e;
            font-weight: 500;
        }

        .due-soon {
            color: #d69e2e;
        }

        .due-ok {
            color: #38a169;
        }

        .stats-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 15px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 12px;
            color: #718096;
            text-transform: uppercase;
        }

        .borrowed-books-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .borrowed-book-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 10px;
            background: #f8fafc;
        }

        .borrowed-book-info {
            flex: 1;
        }

        .borrowed-book-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .borrowed-book-author {
            font-size: 14px;
            color: #718096;
            margin-bottom: 5px;
        }

        .borrowed-book-details {
            font-size: 12px;
            color: #667eea;
        }

        .return-btn {
            background: #e53e3e;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .return-btn:hover {
            background: #c53030;
        }

        .return-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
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
        </div>

        <div class="content">
            <h1 class="main-title">Library</h1>
            
            <!-- Search Section -->
            <div class="search-section">
                <div class="search-box">
                    <input type="text" class="search-input" id="searchInput" placeholder="Search books, authors, or subjects...">
                    <button class="search-btn" onclick="searchBooks()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterBooks('all')">All</button>
                    <button class="filter-tab" onclick="filterBooks('available')">Available</button>
                    <button class="filter-tab" onclick="filterBooks('borrowed')">My Books</button>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <select id="categoryFilter" class="search-input" style="width: auto; padding: 10px;" onchange="searchBooks()">
                        <option value="all">All Categories</option>
                    </select>
                </div>
            </div>

            <!-- Library Stats -->
            <div class="stats-section">
                <h3 class="section-title">My Library Stats</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number" id="booksRead">12</div>
                        <div class="stat-label">Books Read</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="currentlyBorrowed">3</div>
                        <div class="stat-label">Currently Borrowed</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="reservedBooks">1</div>
                        <div class="stat-label">Reserved</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="overdueBooks">0</div>
                        <div class="stat-label">Overdue</div>
                    </div>
                </div>
            </div>

            <!-- My Borrowed Books -->
            <div class="borrowed-books-section" id="borrowedBooksSection" style="display: none;">
                <h3 class="section-title">My Borrowed Books</h3>
                <div class="borrowed-books-container" id="borrowedBooksContainer">
                    <!-- Borrowed books will be populated by JavaScript -->
                </div>
            </div>

            <!-- Available Books -->
            <div class="books-section" id="availableBooksSection">
                <h3 class="section-title">Available Books</h3>
                <div class="books-grid" id="booksGrid">
                    <!-- Books will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Library data and state
        let allBooks = [];
        let filteredBooks = [];
        let currentCategory = 'all';
        let userBooks = [];
        let categories = [];
        let currentFilter = 'all';

        // API Functions
        async function fetchBooks(query = '', category = '') {
            try {
                let url = 'php/library-api.php?action=search';
                if (query) url += `&query=${encodeURIComponent(query)}`;
                if (category && category !== 'all') url += `&category=${encodeURIComponent(category)}`;
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    allBooks = data.books;
                    filteredBooks = data.books;
                    displayBooks();
                    updateStats();
                } else {
                    console.error('Error fetching books:', data.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function fetchCategories() {
            try {
                const response = await fetch('php/library-api.php?action=categories');
                const data = await response.json();
                
                if (data.success) {
                    categories = data.categories;
                    populateCategoryFilter();
                }
            } catch (error) {
                console.error('Error fetching categories:', error);
            }
        }

        async function fetchStats() {
            try {
                const response = await fetch('php/library-api.php?action=stats');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('booksRead').textContent = data.stats.total_books || 0;
                    document.getElementById('currentlyBorrowed').textContent = data.stats.borrowed_books || 0;
                    document.getElementById('reservedBooks').textContent = data.stats.reserved_books || 0;
                    document.getElementById('overdueBooks').textContent = data.stats.overdue_books || 0;
                }
            } catch (error) {
                console.error('Error fetching stats:', error);
            }
        }

        async function fetchUserBooks() {
            try {
                const response = await fetch('php/library-api.php?action=user_books');
                const data = await response.json();
                
                if (data.success) {
                    userBooks = data.books;
                    displayBorrowedBooks();
                } else {
                    console.error('Error fetching user books:', data.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function displayBorrowedBooks() {
            const container = document.getElementById('borrowedBooksContainer');
            const section = document.getElementById('borrowedBooksSection');
            
            if (!userBooks || userBooks.length === 0) {
                section.style.display = 'none';
                return;
            }
            
            section.style.display = 'block';
            
            container.innerHTML = userBooks.map(book => `
                <div class="borrowed-book-item">
                    <div class="borrowed-book-info">
                        <div class="borrowed-book-title">${book.title}</div>
                        <div class="borrowed-book-author">by ${book.author}</div>
                        <div class="borrowed-book-details">
                            ${book.current_status === 'borrowed' ? 'Borrowed' : 
                              book.current_status === 'overdue' ? 'Overdue' : 
                              book.current_status === 'reserved' ? 'Reserved' : book.current_status}
                            ${book.due_date ? ' • Due: ' + new Date(book.due_date).toLocaleDateString() : ''}
                            ${book.category ? ' • ' + book.category : ''}
                        </div>
                    </div>
                    ${book.current_status === 'borrowed' || book.current_status === 'overdue' ? 
                        `<button class="return-btn" onclick="returnBook(${book.transaction_id})">Return</button>` : 
                        ''}
                </div>
            `).join('');
        }

        async function borrowBook(bookId) {
            try {
                const response = await fetch('php/library-api.php?action=borrow', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ book_id: bookId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Book borrowed successfully! Due date: ' + new Date(data.due_date).toLocaleDateString());
                    fetchBooks(); // Refresh the books list
                    fetchStats(); // Update stats
                    fetchUserBooks(); // Update borrowed books list
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while borrowing the book');
            }
        }

        async function reserveBook(bookId) {
            try {
                const response = await fetch('php/library-api.php?action=reserve', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ book_id: bookId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Book reserved successfully! You will be notified when it becomes available.');
                    fetchBooks(); // Refresh the books list
                    fetchUserBooks(); // Update borrowed books list
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while reserving the book');
            }
        }

        async function returnBook(transactionId) {
            if (!confirm('Are you sure you want to return this book?')) {
                return;
            }
            
            try {
                const response = await fetch('php/library-api.php?action=return', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ transaction_id: transactionId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Book returned successfully!');
                    fetchBooks(); // Refresh the books list
                    fetchStats(); // Update stats
                    fetchUserBooks(); // Update borrowed books list
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while returning the book');
            }
        }

        function populateCategoryFilter() {
            const categoryFilter = document.getElementById('categoryFilter');
            categoryFilter.innerHTML = '<option value="all">All Categories</option>';
            
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category;
                option.textContent = category;
                categoryFilter.appendChild(option);
            });
        }

        // Sample book data
        const books = [
            {
                id: 1,
                title: "Clean Code",
                author: "Robert C. Martin",
                category: "Programming",
                status: "available",
                cover: "fas fa-code"
            },
            {
                id: 2,
                title: "Design Patterns",
                author: "Gang of Four",
                category: "Software Engineering",
                status: "available",
                cover: "fas fa-cogs"
            },
            {
                id: 3,
                title: "Database Systems",
                author: "Ramez Elmasri",
                category: "Database",
                status: "borrowed",
                cover: "fas fa-database"
            },
            {
                id: 4,
                title: "Computer Networks",
                author: "Andrew S. Tanenbaum",
                category: "Networking",
                status: "available",
                cover: "fas fa-network-wired"
            },
            {
                id: 5,
                title: "Operating Systems",
                author: "Abraham Silberschatz",
                category: "Systems",
                status: "reserved",
                cover: "fas fa-desktop"
            },
            {
                id: 6,
                title: "Artificial Intelligence",
                author: "Stuart Russell",
                category: "AI/ML",
                status: "available",
                cover: "fas fa-robot"
            }
        ];

        function goBack() {
            window.location.href = 'dashboard.php';
        }

        function filterBooks(filter) {
            currentFilter = filter;
            
            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');

            // Show/hide sections based on filter
            const myBooksSection = document.getElementById('myBooksSection');
            const availableBooksSection = document.getElementById('availableBooksSection');

            if (filter === 'borrowed') {
                myBooksSection.style.display = 'block';
                availableBooksSection.style.display = 'none';
            } else {
                myBooksSection.style.display = 'none';
                availableBooksSection.style.display = 'block';
                displayBooks(filter);
            }
        }

        function displayBooks() {
            const booksGrid = document.getElementById('booksGrid');
            booksGrid.innerHTML = '';

            const booksToShow = currentFilter === 'all' ? filteredBooks : 
                               filteredBooks.filter(book => book.availability_status === currentFilter);

            if (booksToShow.length === 0) {
                booksGrid.innerHTML = '<div class="no-books">No books found matching your criteria.</div>';
                return;
            }

            booksToShow.forEach(book => {
                const bookCard = document.createElement('div');
                bookCard.className = 'book-card';
                
                const statusClass = book.availability_status === 'available' ? 'available' : 
                                  book.availability_status === 'borrowed' ? 'borrowed' : 'not_available';
                
                const statusText = book.availability_status === 'available' ? 'Available' :
                                 book.availability_status === 'borrowed' ? 'Borrowed' : 'Not Available';
                
                let actionButton = '';
                if (book.availability_status === 'available') {
                    actionButton = `<button class="action-btn borrow-btn" onclick="borrowBook(${book.id})">Borrow</button>`;
                } else if (book.availability_status === 'borrowed') {
                    actionButton = `<button class="action-btn reserve-btn" onclick="reserveBook(${book.id})">Reserve</button>`;
                } else {
                    actionButton = `<button class="action-btn disabled-btn" disabled>Not Available</button>`;
                }

                bookCard.innerHTML = `
                    <div class="book-info">
                        <h3 class="book-title">${book.title}</h3>
                        <p class="book-author">by ${book.author}</p>
                        <p class="book-category">${book.category}</p>
                        <p class="book-isbn">ISBN: ${book.isbn || 'N/A'}</p>
                        <p class="book-location">Location: ${book.location || 'N/A'}</p>
                        <p class="book-description">${book.description || 'No description available.'}</p>
                        <p class="book-copies">Available: ${book.available_copies}/${book.total_copies}</p>
                    </div>
                    <div class="book-actions">
                        <span class="book-status ${statusClass}">${statusText}</span>
                        ${actionButton}
                    </div>
                `;
                
                booksGrid.appendChild(bookCard);
            });
        }

        function getBookActions(book) {
            switch (book.status) {
                case 'available':
                    return `
                        <button class="action-btn btn-primary" onclick="borrowBook(${book.id})">Borrow</button>
                        <button class="action-btn btn-secondary" onclick="reserveBook(${book.id})">Reserve</button>
                    `;
                case 'borrowed':
                    return `<button class="action-btn btn-secondary" onclick="reserveBook(${book.id})">Reserve</button>`;
                case 'reserved':
                    return `<button class="action-btn btn-secondary" disabled>Reserved</button>`;
                default:
                    return '';
            }
        }

        function searchBooks() {
            const searchTerm = document.getElementById('searchInput').value;
            const category = document.getElementById('categoryFilter').value;
            
            fetchBooks(searchTerm, category);
        }

        function updateStats() {
            fetchStats();
        }

        async function borrowBook(bookId) {
            try {
                const response = await fetch('php/library-api.php?action=borrow', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ book_id: bookId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Book borrowed successfully! Due date: ' + new Date(data.due_date).toLocaleDateString());
                    // Refresh the books list and stats
                    fetchBooks();
                    fetchStats();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error borrowing book:', error);
                alert('Error borrowing book. Please try again.');
            }
        }

        async function reserveBook(bookId) {
            try {
                const response = await fetch('php/library-api.php?action=reserve', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ book_id: bookId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Book reserved successfully! You will be notified when it becomes available.');
                    // Refresh the books list and stats
                    fetchBooks();
                    fetchStats();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error reserving book:', error);
                alert('Error reserving book. Please try again.');
            }
        }

        function renewBook(bookId) {
            alert(`Book renewed successfully! New due date: ${new Date(Date.now() + 14 * 24 * 60 * 60 * 1000).toLocaleDateString()}`);
        }

        function returnBook(bookId) {
            alert(`Book return initiated. Please return the physical book to the library.`);
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            fetchCategories();
            fetchBooks();
            fetchStats();
            fetchUserBooks(); // Load user's borrowed books
            
            // Add search on enter key
            document.getElementById('searchInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchBooks();
                }
            });
        });
    </script>
</body>
</html>