<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - EduMate | Iqra University</title>
    <link rel="icon" type="image/svg+xml" href="edumate-logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <button class="back-button" onclick="window.location.href='login.php'">
                <i class="fas fa-arrow-left"></i>
            </button>
            
            <div class="auth-header">
                <div class="logo" style="margin-bottom: 20px;">
            <img src="Edumate.png" alt="Edumate Logo" style="width: 280px; height: 168px; object-fit: contain;">
        </div>
                <h1 class="auth-title" style="color: #8B5CF6;">Create Account</h1>
            </div>
            
            <div class="success-message" id="successMessage"></div>
            
            <form id="signupForm" onsubmit="handleSignup(event)">
                <div class="form-group">
                    <label class="form-label" for="fullName">
                        <i class="fas fa-user" style="margin-right: 8px; color: #8B5CF6;"></i>
                        Full Name
                    </label>
                    <input type="text" id="fullName" name="fullName" class="form-input" placeholder="Enter your full name" required>
                    <div class="error-message" id="fullNameError">Full name is required</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="studentId">
                        <i class="fas fa-id-card" style="margin-right: 8px; color: #8B5CF6;"></i>
                        ID
                    </label>
                    <input type="text" id="studentId" name="studentId" class="form-input" placeholder="Enter your ID" required>
                    <div class="error-message" id="studentIdError">ID is required</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">
                        <i class="fas fa-envelope" style="margin-right: 8px; color: #8B5CF6;"></i>
                        Email
                    </label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required>
                    <div class="error-message" id="emailError">Email is not valid</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock" style="margin-right: 8px; color: #8B5CF6;"></i>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-input" placeholder="Create a strong password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="passwordToggleIcon"></i>
                        </button>
                    </div>
                    <div class="error-message" id="passwordError">Must contain 8 characters</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirmPassword">
                        <i class="fas fa-lock" style="margin-right: 8px; color: #8B5CF6;"></i>
                        Re-Type Password
                    </label>
                    <div class="input-wrapper">
                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" placeholder="Confirm your password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class="fas fa-eye" id="confirmPasswordToggleIcon"></i>
                        </button>
                    </div>
                    <div class="error-message" id="confirmPasswordError">Must match both password</div>
                </div>
                

                
                <button type="submit" class="auth-button" id="signupButton">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                    Continue
                </button>
            </form>
            
            <div class="auth-link">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>
    
    <script src="js/auth.js"></script>
</body>
</html>