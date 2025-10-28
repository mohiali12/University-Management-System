// Authentication and form validation JavaScript

// Toggle password visibility
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(inputId + 'ToggleIcon');
    
    // Check if elements exist before manipulating them
    if (!passwordInput || !toggleIcon) {
        console.error('Password input or toggle icon not found for:', inputId);
        return;
    }
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Handle account type change (function kept for compatibility but not used)
function handleAccountTypeChange() {
    // This function is no longer needed since we removed account type selection
    // Keeping it to avoid any JavaScript errors if referenced elsewhere
    console.log('Account type change handler called but no longer needed');
}

// Validate email format
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Validate student ID format (including admin IDs)
function validateStudentId(studentId) {
    // Accept various ID formats:
    // 1. Traditional format: XX-XXXX-XXXX
    // 2. Admin format: ADMIN-XXX
    // 3. Simple numeric format: 12345, 10445, etc. (4-10 digits)
    // 4. Alphanumeric format: ABC123, XYZ456, etc.
    const traditionalFormat = /^[A-Z]{2,4}-\d{4}-\d{4}$/;
    const adminFormat = /^ADMIN-\d{3}$/;
    const numericFormat = /^\d{4,10}$/;
    const alphanumericFormat = /^[A-Z0-9]{4,15}$/i;
    
    return traditionalFormat.test(studentId) || 
           adminFormat.test(studentId) || 
           numericFormat.test(studentId) || 
           alphanumericFormat.test(studentId);
}

// Validate password strength
function validatePassword(password) {
    return password.length >= 8;
}

// Show error message
function showError(inputId, message) {
    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(inputId + 'Error');
    
    // Check if elements exist before manipulating them
    if (!input || !errorElement) {
        console.error('Input or error element not found for:', inputId);
        return;
    }
    
    input.classList.add('error');
    errorElement.textContent = message;
    errorElement.classList.add('show');
}

// Hide error message
function hideError(inputId) {
    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(inputId + 'Error');
    
    // Check if elements exist before manipulating them
    if (!input || !errorElement) {
        console.error('Input or error element not found for:', inputId);
        return;
    }
    
    input.classList.remove('error');
    errorElement.classList.remove('show');
}

// Show success message
function showSuccess(message) {
    const successElement = document.getElementById('successMessage');
    
    // Check if element exists before manipulating it
    if (!successElement) {
        console.error('Success message element not found');
        return;
    }
    
    successElement.textContent = message;
    successElement.classList.add('show');
    
    setTimeout(() => {
        successElement.classList.remove('show');
    }, 5000);
}

// Handle login form submission
function handleLogin(event) {
    event.preventDefault();
    
    const studentId = document.getElementById('studentId').value.trim();
    const password = document.getElementById('password').value;
    const loginButton = document.getElementById('loginButton');
    
    // Reset previous errors
    hideError('studentId');
    hideError('password');
    
    let isValid = true;
    
    // Validate student ID
    if (!studentId) {
        showError('studentId', 'ID is required');
        isValid = false;
    } else if (!validateStudentId(studentId)) {
        showError('studentId', 'Please enter a valid ID');
        isValid = false;
    }
    
    // Validate password
    if (!password) {
        showError('password', 'Password is required');
        isValid = false;
    } else if (password.length < 6) {
        showError('password', 'Password must be at least 6 characters');
        isValid = false;
    }
    
    if (!isValid) {
        return;
    }
    
    // Disable button and show loading
    loginButton.disabled = true;
    loginButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>Signing in...';
    
    // Prepare form data
    const formData = new FormData();
    formData.append('action', 'login');
    formData.append('studentId', studentId);
    formData.append('password', password);
    
    // Send login request
    fetch('php/auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Store user data for dashboard display
            // In a real app, this would come from the server response
            // For demo, we'll preserve any existing stored name or use a default
            const existingName = localStorage.getItem('studentName');
            if (!existingName) {
                // If no name is stored, set a default based on student ID
                // In a real app, this would come from the server
                localStorage.setItem('studentName', 'Student User');
            }
            localStorage.setItem('studentId', studentId);
            
            showSuccess('Login successful! Redirecting to dashboard...');
            setTimeout(() => {
                window.location.href = data.redirectUrl || 'dashboard.php';
            }, 2000);
        } else {
            if (data.field === 'studentId') {
                showError('studentId', data.message);
            } else if (data.field === 'password') {
                showError('password', data.message);
            } else {
                showError('password', data.message || 'Login failed. Please try again.');
            }
        }
    })
    .catch(error => {
        console.error('Login error:', error);
        showError('password', 'Network error. Please try again.');
    })
    .finally(() => {
        // Re-enable button
        loginButton.disabled = false;
        loginButton.innerHTML = '<i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Log In';
    });
}

// Handle signup form submission
function handleSignup(event) {
    event.preventDefault();
    
    const fullName = document.getElementById('fullName').value.trim();
    const studentId = document.getElementById('studentId').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const accountType = 'user'; // Default to user account type since we removed the selection
    const signupButton = document.getElementById('signupButton');
    
    // Reset previous errors
    hideError('fullName');
    hideError('studentId');
    hideError('email');
    hideError('password');
    hideError('confirmPassword');
    
    let isValid = true;
    
    // Validate full name
    if (!fullName) {
        showError('fullName', 'Full name is required');
        isValid = false;
    } else if (fullName.length < 2) {
        showError('fullName', 'Please enter a valid full name');
        isValid = false;
    }
    
    // Validate student ID (always required now since we only create user accounts)
    if (!studentId) {
        showError('studentId', 'ID is required');
        isValid = false;
    } else if (!validateStudentId(studentId)) {
        showError('studentId', 'Please enter a valid ID format');
        isValid = false;
    }
    
    // Validate email
    if (!email) {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate password
    if (!password) {
        showError('password', 'Password is required');
        isValid = false;
    } else if (!validatePassword(password)) {
        showError('password', 'Password must contain at least 8 characters');
        isValid = false;
    }
    
    // Validate confirm password
    if (!confirmPassword) {
        showError('confirmPassword', 'Please confirm your password');
        isValid = false;
    } else if (password !== confirmPassword) {
        showError('confirmPassword', 'Passwords do not match');
        isValid = false;
    }
    
    if (!isValid) {
        return;
    }
    
    // Disable button and show loading
    signupButton.disabled = true;
    signupButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>Creating Account...';
    
    // Prepare data for API call
    const formData = new FormData();
    formData.append('action', 'signup');
    formData.append('fullName', fullName);
    formData.append('studentId', studentId);
    formData.append('email', email);
    formData.append('password', password);
    formData.append('accountType', accountType);
    
    // Send registration request to server
    fetch('php/auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Account created successfully! Redirecting to login...');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 2000);
        } else {
            if (data.field) {
                showError(data.field, data.message);
            } else {
                showError('email', data.message || 'Registration failed. Please try again.');
            }
        }
    })
    .catch(error => {
        console.error('Registration error:', error);
        showError('email', 'Network error. Please try again.');
    })
    .finally(() => {
        // Re-enable button
        signupButton.disabled = false;
        signupButton.innerHTML = '<i class="fas fa-user-plus" style="margin-right: 8px;"></i>Continue';
    });
}

// Show forgot password modal/alert
function showForgotPassword() {
    alert('Please contact the university administration to reset your password.\n\nEmail: admin@iqra.edu.pk\nPhone: +92-21-111-264-264');
}

// Real-time validation for better UX
document.addEventListener('DOMContentLoaded', function() {
    // Add account type change listeners
    const accountTypeRadios = document.querySelectorAll('input[name="accountType"]');
    accountTypeRadios.forEach(radio => {
        radio.addEventListener('change', handleAccountTypeChange);
    });
    
    // Initialize account type display
    if (accountTypeRadios.length > 0) {
        handleAccountTypeChange();
    }
    
    // Add real-time validation listeners
    const studentIdInput = document.getElementById('studentId');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    
    if (studentIdInput) {
        studentIdInput.addEventListener('blur', function() {
            if (this.value.trim() && !validateStudentId(this.value.trim())) {
                showError('studentId', 'Please enter a valid ID');
            } else if (this.value.trim()) {
                hideError('studentId');
            }
        });
    }
    
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value.trim() && !validateEmail(this.value.trim())) {
                showError('email', 'Please enter a valid email address');
            } else if (this.value.trim()) {
                hideError('email');
            }
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            if (this.value && !validatePassword(this.value)) {
                showError('password', 'Password must contain at least 8 characters');
            } else if (this.value) {
                hideError('password');
            }
        });
    }
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            const password = document.getElementById('password').value;
            if (this.value && this.value !== password) {
                showError('confirmPassword', 'Passwords do not match');
            } else if (this.value) {
                hideError('confirmPassword');
            }
        });
    }
});

// Prevent form submission on Enter key for better UX
document.addEventListener('keypress', function(event) {
    if (event.key === 'Enter' && event.target.tagName !== 'BUTTON') {
        event.preventDefault();
        const form = event.target.closest('form');
        if (form) {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.click();
            }
        }
    }
});