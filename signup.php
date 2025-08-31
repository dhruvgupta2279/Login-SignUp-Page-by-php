<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Social Network</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1 class="main-title">Join Social Network</h1>
        
        <div class="signup-card">
            <form id="signupForm" method="POST" action="auth/signup.php" enctype="multipart/form-data">
                <div class="profile-pic-section">
                    <div class="profile-pic-preview">
                        <img id="profilePreview" src="assets/images/default-avatar.svg" alt="Profile Picture">
                    </div>
                    <input type="file" id="profilePic" name="profile_pic" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('profilePic').click()">
                        Upload Profile Pic
                    </button>
                </div>
                
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" placeholder="John Doe" required>
                </div>
                
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <small class="password-hint">Use A-Z, a-z, 0-9, !@#$%^&* in password</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="rePassword">Re-Password</label>
                        <input type="password" id="rePassword" name="re_password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Sign Up</button>
                
                <div id="errorMessage" class="error-message" style="display: none;"></div>
            </form>
        </div>
    </div>

    <script src="assets/js/signup.js"></script>
</body>
</html>
