<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User not authenticated']);
    exit();
}

// Check if user is a student (not admin)
if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied for admin users']);
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'iqra_university';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'register_event':
        registerForEvent($pdo, $_SESSION['user_id'], $input);
        break;
    
    case 'unregister_event':
        unregisterFromEvent($pdo, $_SESSION['user_id'], $input);
        break;
    
    case 'get_my_events':
        getMyEvents($pdo, $_SESSION['user_id']);
        break;
    
    case 'get_event_details':
        getEventDetails($pdo, $input);
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function registerForEvent($pdo, $user_id, $input) {
    $event_id = $input['event_id'] ?? null;
    
    if (!$event_id) {
        echo json_encode(['success' => false, 'message' => 'Event ID is required']);
        return;
    }
    
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Check if event exists and is available for registration
        $stmt = $pdo->prepare("
            SELECT id, title, max_participants, current_registrations, fee_amount, 
                   registration_deadline, event_date, status
            FROM events_seminars 
            WHERE id = ? AND status IN ('upcoming', 'ongoing')
        ");
        $stmt->execute([$event_id]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$event) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Event not found or not available for registration']);
            return;
        }
        
        // Check if registration deadline has passed
        if ($event['registration_deadline'] && strtotime($event['registration_deadline']) < time()) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Registration deadline has passed']);
            return;
        }
        
        // Check if event is full
        if ($event['max_participants'] && $event['current_registrations'] >= $event['max_participants']) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Event is full']);
            return;
        }
        
        // Check if user is already registered
        $stmt = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND user_id = ?");
        $stmt->execute([$event_id, $user_id]);
        if ($stmt->fetch()) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'You are already registered for this event']);
            return;
        }
        
        // Register the user
        $stmt = $pdo->prepare("
            INSERT INTO event_registrations (event_id, user_id, registration_date, payment_status, attendance_status)
            VALUES (?, ?, NOW(), ?, 'registered')
        ");
        $payment_status = $event['fee_amount'] > 0 ? 'pending' : 'waived';
        $stmt->execute([$event_id, $user_id, $payment_status]);
        
        // Update current registrations count
        $stmt = $pdo->prepare("
            UPDATE events_seminars 
            SET current_registrations = current_registrations + 1 
            WHERE id = ?
        ");
        $stmt->execute([$event_id]);
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Successfully registered for the event',
            'payment_required' => $event['fee_amount'] > 0,
            'fee_amount' => $event['fee_amount']
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
    }
}

function unregisterFromEvent($pdo, $user_id, $input) {
    $event_id = $input['event_id'] ?? null;
    
    if (!$event_id) {
        echo json_encode(['success' => false, 'message' => 'Event ID is required']);
        return;
    }
    
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Check if user is registered for this event
        $stmt = $pdo->prepare("
            SELECT er.id, e.event_date, e.title
            FROM event_registrations er
            JOIN events_seminars e ON er.event_id = e.id
            WHERE er.event_id = ? AND er.user_id = ?
        ");
        $stmt->execute([$event_id, $user_id]);
        $registration = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$registration) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'You are not registered for this event']);
            return;
        }
        
        // Check if event is too close (within 24 hours)
        if (strtotime($registration['event_date']) - time() < 86400) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Cannot unregister within 24 hours of the event']);
            return;
        }
        
        // Remove registration
        $stmt = $pdo->prepare("DELETE FROM event_registrations WHERE id = ?");
        $stmt->execute([$registration['id']]);
        
        // Update current registrations count
        $stmt = $pdo->prepare("
            UPDATE events_seminars 
            SET current_registrations = GREATEST(0, current_registrations - 1) 
            WHERE id = ?
        ");
        $stmt->execute([$event_id]);
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Successfully unregistered from the event']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Unregistration failed: ' . $e->getMessage()]);
    }
}

function getMyEvents($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, er.registration_date, er.payment_status, er.attendance_status,
                   u.first_name as organizer_name
            FROM events_seminars e
            JOIN event_registrations er ON e.id = er.event_id
            LEFT JOIN users u ON e.organizer_id = u.id
            WHERE er.user_id = ?
            ORDER BY e.event_date ASC, e.start_time ASC
        ");
        $stmt->execute([$user_id]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'events' => $events]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to fetch events: ' . $e->getMessage()]);
    }
}

function getEventDetails($pdo, $input) {
    $event_id = $input['event_id'] ?? null;
    
    if (!$event_id) {
        echo json_encode(['success' => false, 'message' => 'Event ID is required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, u.first_name as organizer_name, u.last_name as organizer_lastname,
                   u.email as organizer_email
            FROM events_seminars e
            LEFT JOIN users u ON e.organizer_id = u.id
            WHERE e.id = ?
        ");
        $stmt->execute([$event_id]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$event) {
            echo json_encode(['success' => false, 'message' => 'Event not found']);
            return;
        }
        
        // Get recent registrations for this event
        $stmt = $pdo->prepare("
            SELECT u.first_name, u.last_name, er.registration_date
            FROM event_registrations er
            JOIN users u ON er.user_id = u.id
            WHERE er.event_id = ?
            ORDER BY er.registration_date DESC
            LIMIT 10
        ");
        $stmt->execute([$event_id]);
        $recent_registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true, 
            'event' => $event,
            'recent_registrations' => $recent_registrations
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to fetch event details: ' . $e->getMessage()]);
    }
}
?>