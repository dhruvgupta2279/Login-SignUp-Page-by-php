$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        // Client-side validation
        const email = $('#email').val().trim();
        const password = $('#password').val();
        
        if (!email) {
            showError('Email is required');
            return;
        }
        
        if (!isValidEmail(email)) {
            showError('Please enter a valid email address');
            return;
        }
        
        if (!password) {
            showError('Password is required');
            return;
        }
        
        // Clear any previous errors
        clearError();
        
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.text('Logging in...').prop('disabled', true);
        
        // Submit form via AJAX
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showSuccess('Login successful! Redirecting...');
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 1000);
                } else {
                    showError(response.message || 'Login failed');
                }
            },
            error: function(xhr, status, error) {
                showError('An error occurred. Please try again.');
                console.error('Login error:', error);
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
    
    function showError(message) {
        clearError();
        const errorDiv = $('<div class="error-message">' + message + '</div>');
        $('.login-card').append(errorDiv);
    }
    
    function showSuccess(message) {
        clearError();
        const successDiv = $('<div class="success-message">' + message + '</div>');
        $('.login-card').append(successDiv);
    }
    
    function clearError() {
        $('.error-message, .success-message').remove();
    }
});
