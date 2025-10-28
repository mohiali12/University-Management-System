<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduMate | Iqra University</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <button class="back-button" onclick="window.location.href='index.php'">
                <i class="fas fa-arrow-left"></i>
            </button>
            
            <div class="auth-header">
                <div class="logo" style="margin-bottom: 20px;">
            <img src="Edumate.png" alt="Edumate Logo" style="width: 280px; height: 168px; object-fit: contain;">
        </div>
                <h1 class="auth-title">Welcome Back!</h1>
                <p style="color: #6b7280; font-size: 16px;">Sign in to continue!</p>
            </div>
            
            <div class="success-message" id="successMessage"></div>
            
            <form id="loginForm" onsubmit="handleLogin(event)" action="javascript:void(0);">
                <div class="form-group">
                    <label class="form-label" for="studentId">
                        <i class="fas fa-id-card" style="margin-right: 8px; color: #8B5CF6;"></i>
                        ID
                    </label>
                    <input type="text" id="studentId" name="studentId" class="form-input" placeholder="Enter your ID" required>
                    <div class="error-message" id="studentIdError">Please enter a valid ID</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock" style="margin-right: 8px; color: #8B5CF6;"></i>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="passwordToggleIcon"></i>
                        </button>
                    </div>
                    <div class="error-message" id="passwordError">Password is not valid</div>
                </div>
                
                <button type="submit" class="auth-button" id="loginButton">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    Log In
                </button>
            </form>
            
            <div class="auth-link">
                <a href="#" onclick="showForgotPassword()">Forgot password?</a>
            </div>
            
            <div class="auth-link">
                Don't have an account? <a href="signup.php">Sign up</a>
            </div>
        </div>
    </div>
    
    <script src="js/auth.js"></script>
</body>
</html>