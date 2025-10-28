<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Redirect admin users to admin dashboard
if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin' || 
    isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: admin-dashboard.php');
    exit();
}

// Get user information
$userName = $_SESSION['full_name'] ?? $_SESSION['name'] ?? 'Student';
$userEmail = $_SESSION['email'] ?? '';
$studentId = $_SESSION['student_id'] ?? '';
$userRole = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EduMate | Iqra University</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-image: url('chak-shehzad.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            color: #1e293b;
            line-height: 1.6;
            font-size: 16px;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            opacity: 0;
            animation: fadeInPage 0.8s ease-out forwards;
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
        
        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInFromBottom {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .dashboard-container {
            min-height: 100vh;
            background: transparent;
            position: relative;
            overflow-x: hidden;
        }
        
        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .dashboard-header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 
                0 1px 3px rgba(0, 0, 0, 0.1),
                0 1px 2px rgba(0, 0, 0, 0.06);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideInFromTop 0.8s ease-out;
            min-height: 72px;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 16px 24px;
            flex: 1;
        }
        
        .header-nav {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .top-nav-buttons {
            display: flex;
            gap: 4px;
            background: rgba(255, 255, 255, 0.9);
            padding: 6px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            font-size: 11px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            min-width: 50px;
            max-width: 65px;
        }
        
        .nav-btn i {
            font-size: 16px;
            margin-bottom: 1px;
        }
        
        .nav-btn:hover {
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }
        
        .nav-btn.active {
            color: #ffffff;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .nav-btn.active:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .logo {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.2);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }
        
        .logo:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.3);
        }
        
        .header-content {
            display: flex;
            flex-direction: column;
        }
        
        .header-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            letter-spacing: -0.025em;
            display: flex;
            align-items: baseline;
            gap: 4px;
        }
        
        .brand-name {
            background: linear-gradient(135deg, #8B5CF6, #3B82F6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .brand-accent {
            background: linear-gradient(135deg, #06B6D4, #0891B2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .brand-subtitle {
            font-size: 18px;
            color: #64748b;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .header-subtitle {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
            justify-content: flex-end;
        }
        
        .top-nav {
            background: rgba(255, 255, 255, 0.9);
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            display: flex;
            gap: 8px;
            align-items: center;
            margin: 0 auto;
            max-width: fit-content;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .top-nav-item {
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            min-width: 80px;
            justify-content: center;
        }
        
        .top-nav-item:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
        
        .top-nav-item.active {
            background: #3b82f6;
            color: white;
        }
        
        .top-nav-item i {
            font-size: 18px;
            position: relative;
            z-index: 1;
        }
        
        .top-nav-item span {
            position: relative;
            z-index: 1;
        }
        
        .notification-btn {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748b;
            font-size: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 2px 4px rgba(0, 0, 0, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        .notification-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .notification-btn:hover::before {
            opacity: 1;
        }
        
        .notification-btn:hover {
            color: white;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 
                0 10px 25px rgba(59, 130, 246, 0.4),
                0 4px 10px rgba(59, 130, 246, 0.3);
        }
        
        .notification-btn i {
            position: relative;
            z-index: 1;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .user-profile:hover {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }
        
        .user-avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: transform 0.6s;
        }
        
        .user-profile:hover .user-avatar::before {
            transform: rotate(45deg) translate(50%, 50%);
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-right: 12px;
        }
        
        .user-info h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.2;
        }
        
        .user-info p {
            margin: 0;
            font-size: 12px;
            color: #64748b;
            font-weight: 400;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1px;
            line-height: 1.2;
        }
        
        .user-role {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            opacity: 0.8;
            line-height: 1.2;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            letter-spacing: 0.025em;
            min-width: auto;
            width: auto;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            background: linear-gradient(135deg, #dc2626, #b91c1c);
        }
        
        .main-content {
            padding: 32px 24px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 4px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.4), transparent);
            border-radius: 2px;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }
        
        .modules-section {
            margin-top: 60px;
            animation: slideInFromBottom 0.8s ease-out 0.4s both;
        }
        
        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            animation: slideInFromBottom 0.8s ease-out 0.2s both;
        }
        
        .section-title::before {
            content: '';
            width: 4px;
            height: 32px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 2px;
            animation: scaleIn 0.6s ease-out 0.6s both;
        }
        
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.3), transparent);
            margin-left: auto;
        }
        
        .modules-container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            padding: 0 16px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .module-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 28px 24px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            animation: scaleIn 0.6s ease-out forwards;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .module-card:nth-child(1) { animation-delay: 0.1s; }
        .module-card:nth-child(2) { animation-delay: 0.2s; }
        .module-card:nth-child(3) { animation-delay: 0.3s; }
        .module-card:nth-child(4) { animation-delay: 0.4s; }
        .module-card:nth-child(5) { animation-delay: 0.5s; }
        .module-card:nth-child(6) { animation-delay: 0.6s; }
        .module-card:nth-child(7) { animation-delay: 0.7s; }
        .module-card:nth-child(8) { animation-delay: 0.8s; }
        .module-card:nth-child(9) { animation-delay: 0.9s; }
        
        .module-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--card-gradient);
            border-radius: 24px 24px 0 0;
        }
        
        .module-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.02) 0%, rgba(147, 51, 234, 0.02) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 24px;
        }
        
        .module-card:hover {
            transform: translateY(-12px) rotateX(5deg);
            box-shadow: 
                0 8px 16px rgba(0, 0, 0, 0.1),
                0 20px 40px rgba(0, 0, 0, 0.12),
                0 40px 80px rgba(0, 0, 0, 0.08);
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .module-card:hover::after {
            opacity: 1;
        }
        
        .module-icon {
            width: 88px;
            height: 88px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 36px;
            color: white;
            box-shadow: 
                0 8px 16px rgba(0, 0, 0, 0.15),
                0 4px 8px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .module-icon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg) translate(-100%, -100%);
            transition: transform 0.6s ease;
        }
        
        .module-card:hover .module-icon {
            transform: scale(1.1) rotateY(10deg);
            box-shadow: 
                0 12px 24px rgba(0, 0, 0, 0.2),
                0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .module-card:hover .module-icon::before {
            transform: rotate(45deg) translate(100%, 100%);
        }
        
        .module-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            letter-spacing: -0.025em;
            line-height: 1.3;
        }
        
        .module-description {
            font-size: 15px;
            color: #475569;
            line-height: 1.6;
            font-weight: 400;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 12px 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-around;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 1000;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 12px;
            transition: all 0.3s ease;
            min-width: 60px;
        }
        
        .nav-item.active {
            color: #4F46E5;
            background: rgba(79, 70, 229, 0.1);
        }
        
        .nav-item:hover {
            color: #4F46E5;
            background: rgba(79, 70, 229, 0.05);
            transform: translateY(-2px);
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
        
        .top-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 12px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }
        
        .top-nav-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .top-nav-item:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #1e293b;
            transform: translateY(-1px);
        }
        
        .top-nav-item i {
            font-size: 14px;
        }
        
        .card-content {
            color: #64748b;
            line-height: 1.6;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 16px;
        }
        
        .stat-item {
            text-align: center;
            padding: 16px;
            background: #f8fafc;
            border-radius: 12px;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #8B5CF6;
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .announcement-item {
            padding: 16px;
            border-left: 4px solid #8B5CF6;
            background: #f8fafc;
            border-radius: 0 8px 8px 0;
            margin-bottom: 12px;
        }
        
        .announcement-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }
        
        .announcement-content {
            color: #64748b;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                min-height: auto;
                padding: 16px 0;
            }
            
            .header-left, .header-actions {
                padding: 8px 16px;
                width: 100%;
                justify-content: space-between;
            }
            
            .header-nav {
                width: 100%;
                padding: 8px 16px;
            }
            
            .top-nav-buttons {
                width: 100%;
                justify-content: space-around;
                padding: 12px 8px;
            }
            
            .nav-btn {
                min-width: 50px;
                padding: 8px 12px;
                font-size: 11px;
            }
            
            .nav-btn i {
                font-size: 16px;
            }
            
            .header-title {
                font-size: 20px;
            }
            
            .header-subtitle {
                font-size: 13px;
            }
            
            .top-nav {
                padding: 8px 16px;
                gap: 6px;
            }
            
            .top-nav-item {
                padding: 8px 12px;
                font-size: 13px;
                min-width: 60px;
            }
            
            .user-profile {
                padding: 6px 12px;
                gap: 8px;
            }
            
            .user-avatar {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
            
            .user-info h3 {
                font-size: 13px;
            }
            
            .user-info p {
                font-size: 11px;
            }
            
            .main-content {
                padding: 24px 16px;
            }
            
            .dashboard-stats {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-bottom: 24px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .modules-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 0 8px;
            }
            
            .module-card {
                padding: 24px 20px;
                min-height: 180px;
            }
        }
        
        @media (max-width: 480px) {
            .header-left, .header-actions {
                padding: 8px 12px;
            }
            
            .header-title {
                font-size: 18px;
            }
            
            .top-nav {
                padding: 6px 12px;
                gap: 4px;
            }
            
            .top-nav-item {
                padding: 6px 10px;
                font-size: 12px;
                min-width: 50px;
            }
            
            .main-content {
                padding: 16px 12px;
            }
            
            .stat-card {
                padding: 16px;
            }
            
            .module-card {
                padding: 20px 16px;
                min-height: 160px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="logo">
                    <img src="Edumate.png" alt="Edumate Logo" style="width: 280px; height: 168px; object-fit: contain;">
                </div>
                <div class="header-content">
                    <h1 class="header-title">
                      
                        <span class="brand-subtitle"></span>
                    </h1>
                    
                </div>
            </div>
            
            <div class="header-nav">
                <nav class="top-nav-buttons">
                    <a href="dashboard.php" class="nav-btn active">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="courses.php" class="nav-btn">
                            <i class="fas fa-book"></i>
                            <span>Courses</span>
                        </a>
                    <a href="schedule-management.php" class="nav-btn">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                    <a href="result.php" class="nav-btn">
                        <i class="fas fa-chart-bar"></i>
                        <span>Result</span>
                    </a>
                    <a href="profile.php" class="nav-btn">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </nav>
            </div>
            
            <div class="header-actions">
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                    <span class="user-role"><?php echo ucfirst(htmlspecialchars($userRole)); ?></span>
                </div>
                <button class="logout-btn" onclick="window.location.href='php/logout.php'">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <div class="main-content">

            
            <div class="modules-section">
                <h2 class="section-title">Quick Access</h2>
                <div class="modules-grid">
                    <a href="admission-guidance.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="module-title">Admission Guidance</h3>
                        <p class="module-description">Get comprehensive guidance for university admissions and applications</p>
                    </a>
                    
                    <a href="performance-monitoring.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="module-title">Student Performance Monitoring</h3>
                        <p class="module-description">Track and analyze student academic performance with detailed analytics</p>
                    </a>
                    
                    <a href="letter-request.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #06b6d4, #0891b2);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="module-title">Letter Request</h3>
                        <p class="module-description">Request official letters and documents from the university administration</p>
                    </a>
                    
                    <a href="schedule-management.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #10b981, #059669);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3 class="module-title">Schedule Management</h3>
                        <p class="module-description">Manage and organize class schedules, events, and academic calendar</p>
                    </a>
                    
                    <a href="digital-id-card.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #f59e0b, #d97706);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3 class="module-title">Student Card</h3>
                        <p class="module-description">Generate and manage student cards with QR codes and verification</p>
                    </a>
                    
                    <a href="admit-card.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #ef4444, #dc2626);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <h3 class="module-title">Admit Card</h3>
                        <p class="module-description">Download and print admit cards for examinations and academic assessments</p>
                    </a>
                    
                    <a href="internship-request.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #14b8a6, #0d9488);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #14b8a6, #0d9488);">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3 class="module-title">Internship Request</h3>
                        <p class="module-description">Apply for internships and manage internship applications and approvals</p>
                    </a>
                    
                    <a href="events-seminars.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #6366f1, #4f46e5);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="module-title">Events & Seminars</h3>
                        <p class="module-description">View upcoming events, seminars, and important university announcements</p>
                    </a>
                    
                    <a href="transcript-request.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #84cc16, #65a30d);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #84cc16, #65a30d);">
                            <i class="fas fa-scroll"></i>
                        </div>
                        <h3 class="module-title">Transcript Request</h3>
                        <p class="module-description">Request official academic transcripts and certificates for external use</p>
                    </a>
                    
                    <a href="library.php" class="module-card" style="--card-gradient: linear-gradient(135deg, #8b5a2b, #6b4423);">
                        <div class="module-icon" style="background: linear-gradient(135deg, #8b5a2b, #6b4423);">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="module-title">Library</h3>
                        <p class="module-description">Browse books, manage borrowings, and access digital library resources</p>
                    </a>
                </div>
            </div>

         </div>
    </div>
    
    <script>
        // Check if user is logged in
        document.addEventListener('DOMContentLoaded', function() {
            // User information is now handled by PHP session
            const userName = '<?php echo addslashes($userName); ?>';
            const studentId = '<?php echo addslashes($studentId); ?>';
            
            // Update avatar with initials from the full name
            const userAvatarElement = document.getElementById('userAvatar');
            if (userAvatarElement && userName) {
                const initials = userName.split(' ')
                    .map(name => name.charAt(0).toUpperCase())
                    .join('')
                    .substring(0, 2);
                userAvatarElement.textContent = initials;
            }
        });
        
        function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                // Redirect to logout handler
                window.location.href = 'php/logout.php';
            }
        }
    </script>
</body>
</html>