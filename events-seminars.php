<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Redirect admin users to admin dashboard
if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin') {
    header("Location: admin-dashboard.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Student';
$email = $_SESSION['email'] ?? '';

// Database connection
$host = 'localhost';
$dbname = 'iqra_university';
$db_username = 'root';
$db_password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $db_username, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get events with registration status
    $stmt = $pdo->prepare("
        SELECT e.*, 
               er.id as registration_id,
               er.registration_date,
               er.payment_status,
               er.attendance_status,
               u.first_name as organizer_name
        FROM events_seminars e
        LEFT JOIN event_registrations er ON e.id = er.event_id AND er.user_id = ?
        LEFT JOIN users u ON e.organizer_id = u.id
        WHERE e.status IN ('upcoming', 'ongoing')
        ORDER BY e.event_date ASC, e.start_time ASC
    ");
    $stmt->execute([$user_id]);
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $events = [];
    $error_message = "Database connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events & Seminars - EduMate</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            color: #333;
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

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            min-height: 100vh;
        }

        .dashboard-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 30px;
            flex: 1;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .brand-name {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .nav-btn.secondary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .nav-btn.secondary:hover {
            background: rgba(102, 126, 234, 0.2);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 12px;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .user-details h3 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 2px;
        }

        .user-details p {
            font-size: 12px;
            color: #666;
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: #667eea;
        }

        .filters-section {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 12px 45px 12px 15px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            font-size: 14px;
            width: 300px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            font-size: 14px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .event-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .event-type-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-type-seminar { background: rgba(102, 126, 234, 0.1); color: #667eea; }
        .event-type-workshop { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        .event-type-conference { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .event-type-sports { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .event-type-cultural { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
        .event-type-academic { background: rgba(6, 182, 212, 0.1); color: #06b6d4; }
        .event-type-career_fair { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
        .event-type-orientation { background: rgba(132, 204, 22, 0.1); color: #84cc16; }

        .event-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .event-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clap: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .event-detail {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #555;
        }

        .event-detail i {
            color: #667eea;
            width: 16px;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .event-price {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }

        .event-price.free {
            color: #22c55e;
        }

        .register-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }

        .register-btn.registered {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .register-btn.full {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
            cursor: not-allowed;
        }

        .registration-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            margin-top: 10px;
        }

        .status-registered {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .no-events {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-events i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .no-events h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            .dashboard-header {
                padding: 20px;
                flex-direction: column;
                align-items: stretch;
            }

            .header-nav {
                flex-direction: column;
                gap: 15px;
            }

            .nav-buttons {
                justify-content: center;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .search-box input {
                width: 100%;
            }

            .filters-section {
                flex-direction: column;
                align-items: stretch;
            }

            .event-details {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-nav">
                <div class="logo-section">
                    <div class="logo">E</div>
                </div>
                <div class="nav-buttons">
                    <a href="dashboard.php" class="nav-btn secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>

        </div>

        <div class="main-content">
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-calendar-alt"></i>
                    Events & Seminars
                </h1>
                <div class="filters-section">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Search events...">
                        <i class="fas fa-search"></i>
                    </div>
                    <select class="filter-select" id="typeFilter">
                        <option value="">All Types</option>
                        <option value="seminar">Seminar</option>
                        <option value="workshop">Workshop</option>
                        <option value="conference">Conference</option>
                        <option value="sports">Sports</option>
                        <option value="cultural">Cultural</option>
                        <option value="academic">Academic</option>
                        <option value="career_fair">Career Fair</option>
                        <option value="orientation">Orientation</option>
                    </select>
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Events</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                    </select>
                </div>
            </div>

            <?php if (empty($events)): ?>
                <div class="no-events">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Events Available</h3>
                    <p>There are currently no upcoming events or seminars. Check back later for updates!</p>
                </div>
            <?php else: ?>
                <div class="events-grid" id="eventsGrid">
                    <?php foreach ($events as $event): ?>
                        <div class="event-card" 
                             data-type="<?php echo $event['event_type']; ?>" 
                             data-status="<?php echo $event['status']; ?>"
                             data-title="<?php echo strtolower($event['title']); ?>"
                             data-description="<?php echo strtolower($event['description']); ?>">
                            
                            <div class="event-type-badge event-type-<?php echo $event['event_type']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $event['event_type'])); ?>
                            </div>

                            <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>

                            <div class="event-details">
                                <div class="event-detail">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo date('g:i A', strtotime($event['start_time'])); ?> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($event['venue']); ?></span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-users"></i>
                                    <span><?php echo $event['current_registrations']; ?>/<?php echo $event['max_participants'] ?? '∞'; ?> registered</span>
                                </div>
                            </div>

                            <?php if ($event['registration_id']): ?>
                                <div class="registration-status status-registered">
                                    <i class="fas fa-check-circle"></i>
                                    Registered on <?php echo date('M d, Y', strtotime($event['registration_date'])); ?>
                                </div>
                            <?php endif; ?>

                            <div class="event-footer">
                                <div class="event-price <?php echo $event['fee_amount'] == 0 ? 'free' : ''; ?>">
                                    <?php echo $event['fee_amount'] == 0 ? 'Free' : 'Rs. ' . number_format($event['fee_amount']); ?>
                                </div>
                                
                                <?php if ($event['registration_id']): ?>
                                    <button class="register-btn registered" disabled>
                                        <i class="fas fa-check"></i>
                                        Registered
                                    </button>
                                <?php elseif ($event['max_participants'] && $event['current_registrations'] >= $event['max_participants']): ?>
                                    <button class="register-btn full" disabled>
                                        <i class="fas fa-times"></i>
                                        Full
                                    </button>
                                <?php else: ?>
                                    <button class="register-btn" onclick="registerForEvent(<?php echo $event['id']; ?>)">
                                        <i class="fas fa-plus"></i>
                                        Register
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Search and filter functionality
        const searchInput = document.getElementById('searchInput');
        const typeFilter = document.getElementById('typeFilter');
        const statusFilter = document.getElementById('statusFilter');
        const eventsGrid = document.getElementById('eventsGrid');

        function filterEvents() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedType = typeFilter.value;
            const selectedStatus = statusFilter.value;
            const eventCards = document.querySelectorAll('.event-card');

            eventCards.forEach(card => {
                const title = card.dataset.title;
                const description = card.dataset.description;
                const type = card.dataset.type;
                const status = card.dataset.status;

                const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
                const matchesType = !selectedType || type === selectedType;
                const matchesStatus = !selectedStatus || status === selectedStatus;

                if (matchesSearch && matchesType && matchesStatus) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterEvents);
        typeFilter.addEventListener('change', filterEvents);
        statusFilter.addEventListener('change', filterEvents);

        // Event registration function
        function registerForEvent(eventId) {
            if (confirm('Are you sure you want to register for this event?')) {
                fetch('php/student-events-api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'register_event',
                        event_id: eventId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Successfully registered for the event!');
                        location.reload();
                    } else {
                        alert('Registration failed: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred during registration. Please try again.');
                });
            }
        }
    </script>
</body>
</html>