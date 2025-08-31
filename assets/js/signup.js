$(document).ready(function() {
    // Profile picture preview
    $('#profilePic').on('change', function() {
        const file = this.files[0];
        if (file) {
            if (file.size > 5 * 1024 * 1024) { // 5MB
                showError('File size must be less than 5MB');
                return;
            }
            
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                showError('Please select a valid image file (JPG, PNG, or GIF)');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#profilePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Form submission
    $('#signupForm').on('submit', function(e) {
        e.preventDefault();
        
        // Client-side validation
        const fullName = $('#fullName').val().trim();
        const email = $('#email').val().trim();
        const password = $('#password').val();
        const rePassword = $('#rePassword').val();
        const dob = $('#dob').val();
        
        // Validation
        if (!fullName) {
            showError('Full name is required');
            return;
        }
        
        if (fullName.length < 2) {
            showError('Full name must be at least 2 characters long');
            return;
        }
        
        if (!email) {
            showError('Email is required');
            return;
        }
        
        if (!isValidEmail(email)) {
            showError('Please enter a valid email address');
            return;
        }
        
        if (!dob) {
            showError('Date of birth is required');
            return;
        }
        
        if (!password) {
            showError('Password is required');
            return;
        }
        
        if (password.length < 8) {
            showError('Password must be at least 8 characters long');
            return;
        }
        
        if (!isValidPassword(password)) {
            showError('Password must contain uppercase, lowercase, number, and special character (!@#$%^&*)');
            return;
        }
        
        if (password !== rePassword) {
            showError('Passwords do not match');
            return;
        }
        
        // Validate age
        const dobDate = new Date(dob);
        const today = new Date();
        const age = today.getFullYear() - dobDate.getFullYear();
        const monthDiff = today.getMonth() - dobDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
            age--;
        }
        
        if (age < 13) {
            showError('You must be at least 13 years old to register');
            return;
        }
        
        // Clear any previous errors
        clearError();
        
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.text('Creating Account...').prop('disabled', true);
        
        // Create FormData for file upload
        const formData = new FormData(this);
        
        // Submit form via AJAX
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showSuccess(response.message);
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 2000);
                } else {
                    showError(response.message || 'Registration failed');
                }
            },
            error: function(xhr, status, error) {
                showError('An error occurred. Please try again.');
                console.error('Registration error:', error);
            },
            complete: function() {
                submitBtn.text(originalText).prop('disabled', false);
            }
        });
    });
    
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function isValidPassword(password) {
        const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
        return passwordRegex.test(password);
    }
    
    function showError(message) {
        clearError();
        $('#errorMessage').text(message).show();
    }
    
    function showSuccess(message) {
        clearError();
        const successDiv = $('<div class="success-message">' + message + '</div>');
        $('.signup-card').append(successDiv);
    }
    
    function clearError() {
        $('#errorMessage').hide();
        $('.success-message').remove();
    }
});
