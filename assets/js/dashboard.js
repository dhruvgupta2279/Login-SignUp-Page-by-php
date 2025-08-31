$(document).ready(function() {
    // Profile picture upload functionality
    $('#profilePicInput').on('change', function() {
        const file = this.files[0];
        if (file) {
            // Validate file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or GIF)');
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#profilePicImg').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
            
            // Upload the file
            uploadProfilePicture(file);
        }
    });
    
    // Profile editing functionality for level only
    $('.profile-level').on('click', function(e) {
        console.log('Profile level clicked!'); // Debug log
        const field = $(this).data('field');
        const userId = $(this).data('user-id');
        
        console.log('Field:', field, 'User ID:', userId); // Debug log
        
        // Handle level editing with predefined options
        const currentValue = $(this).text().trim();
        const allowedLevels = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];
        const levelOptions = allowedLevels.map(level => 
            level === currentValue ? `* ${level}` : level
        ).join('\n');
        
        const newValue = prompt(`Select your level:\n\n${levelOptions}\n\nEnter the level name exactly as shown:`, currentValue);
        
        if (newValue && newValue.trim() !== currentValue) {
            console.log('Updating profile field:', field, 'to:', newValue); // Debug log
            updateProfileField(field, newValue.trim(), userId, $(this));
        }
    });

    // Edit button click for profile picture (inside image container)
    $('.profile-pic-edit').on('click', function(e) {
        e.stopPropagation();
        $('#profilePicInput').click();
    });
    
    // Post image preview
    $('#postImage').on('change', function() {
        const file = this.files[0];
        if (file) {
            if (file.size > 10 * 1024 * 1024) { // 10MB
                alert('File size must be less than 10MB');
                return;
            }
            
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or GIF)');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
                $('#imagePreviewSection').show();
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Remove image
    window.removeImage = function() {
        $('#postImage').val('');
        $('#imagePreviewSection').hide();
    };
    
    // Add post form submission
    $('#addPostForm').on('submit', function(e) {
        e.preventDefault();
        
        const content = $('#postContent').val().trim();
        if (!content) {
            alert('Please enter post content');
            return;
        }
        
        const formData = new FormData(this);
        formData.append('action', 'create');
        
        $.ajax({
            url: 'api/posts.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Add new post to the top of the feed
                    $('#postsFeed').prepend(response.post_html);
                    
                    // Clear form
                    $('#postContent').val('');
                    removeImage();
                    
                    showNotification('Post created successfully!', 'success');
                } else {
                    showNotification(response.message || 'Failed to create post', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('An error occurred. Please try again.', 'error');
                console.error('Post creation error:', error);
            }
        });
    });
    
    // Share profile function
    window.shareProfile = function() {
        const profileUrl = window.location.href;
        if (navigator.share) {
            navigator.share({
                title: 'Check out my profile!',
                url: profileUrl
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(profileUrl).then(function() {
                showNotification('Profile URL copied to clipboard!', 'success');
            });
        }
    };
    
    // Logout function
    window.logout = function() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = 'auth/logout.php';
        }
    };
    
    // Delete post function
    window.deletePost = function(postId) {
        if (confirm('Are you sure you want to delete this post?')) {
            $.ajax({
                url: 'api/posts.php',
                type: 'POST',
                data: {
                    action: 'delete',
                    post_id: postId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $(`.post-card[data-post-id="${postId}"]`).fadeOut(300, function() {
                            $(this).remove();
                        });
                        showNotification('Post deleted successfully!', 'success');
                    } else {
                        showNotification(response.message || 'Failed to delete post', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotification('An error occurred. Please try again.', 'error');
                    console.error('Post deletion error:', error);
                }
            });
        }
    };
    
    // Toggle like function
    window.toggleLike = function(postId) {
        $.ajax({
            url: 'api/posts.php',
            type: 'POST',
            data: {
                action: 'like',
                post_id: postId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const postCard = $(`.post-card[data-post-id="${postId}"]`);
                    const likeBtn = postCard.find('.like-btn');
                    const dislikeBtn = postCard.find('.dislike-btn');
                    const likeCount = postCard.find('.like-count');
                    const dislikeCount = postCard.find('.dislike-count');
                    
                    // Update counts
                    likeCount.text(response.likes_count);
                    dislikeCount.text(response.dislikes_count);
                    
                    // Update button states
                    if (response.user_liked) {
                        likeBtn.addClass('active');
                        dislikeBtn.removeClass('active');
                    } else {
                        likeBtn.removeClass('active');
                    }
                } else {
                    showNotification(response.message || 'Failed to update like', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('An error occurred. Please try again.', 'error');
                console.error('Like toggle error:', error);
            }
        });
    };
    
    // Toggle dislike function
    window.toggleDislike = function(postId) {
        $.ajax({
            url: 'api/posts.php',
            type: 'POST',
            data: {
                action: 'dislike',
                post_id: postId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const postCard = $(`.post-card[data-post-id="${postId}"]`);
                    const likeBtn = postCard.find('.like-btn');
                    const dislikeBtn = postCard.find('.dislike-btn');
                    const likeCount = postCard.find('.like-count');
                    const dislikeCount = postCard.find('.dislike-count');
                    
                    // Update counts
                    likeCount.text(response.likes_count);
                    dislikeCount.text(response.dislikes_count);
                    
                    // Update button states
                    if (response.user_disliked) {
                        dislikeBtn.addClass('active');
                        likeBtn.removeClass('active');
                    } else {
                        dislikeBtn.removeClass('active');
                    }
                } else {
                    showNotification(response.message || 'Failed to update dislike', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('An error occurred. Please try again.', 'error');
                console.error('Dislike toggle error:', error);
            }
        });
    };
    
    function updateProfileField(field, value, userId, element) {
        $.ajax({
            url: 'api/profile.php',
            type: 'POST',
            data: {
                action: 'update',
                field: field,
                value: value,
                user_id: userId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    if (field === 'level') {
                        // For level field, preserve the pencil icon
                        element.html('<span class="level-text">' + value + '</span><span class="edit-icon">✏️</span>');
                    } else {
                        // For other fields, just update the text
                        element.text(value);
                    }
                    showNotification('Profile updated successfully!', 'success');
                } else {
                    showNotification(response.message || 'Failed to update profile', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('An error occurred. Please try again.', 'error');
                console.error('Profile update error:', error);
            }
        });
    }
    
    function uploadProfilePicture(file) {
        const formData = new FormData();
        formData.append('action', 'upload_pic');
        formData.append('profile_pic', file);
        formData.append('user_id', $('.profile-level').data('user-id'));
        
        $.ajax({
            url: 'api/profile.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update all profile pictures on the page
                    $('.profile-picture img, .post-user-pic').attr('src', response.profile_pic_url);
                    showNotification('Profile picture updated successfully!', 'success');
                } else {
                    // Revert the preview if upload failed
                    location.reload();
                    showNotification(response.message || 'Failed to upload profile picture', 'error');
                }
            },
            error: function(xhr, status, error) {
                // Revert the preview if upload failed
                location.reload();
                showNotification('An error occurred. Please try again.', 'error');
                console.error('Profile picture upload error:', error);
            }
        });
    }
    
    function showNotification(message, type) {
        const notification = $(`<div class="notification ${type}">${message}</div>`);
        $('body').append(notification);
        
        notification.fadeIn(300).delay(3000).fadeOut(300, function() {
            $(this).remove();
        });
    }
});

// Add notification styles
$('<style>')
    .prop('type', 'text/css')
    .html(`
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            display: none;
        }
        .notification.success {
            background-color: #28a745;
        }
        .notification.error {
            background-color: #dc3545;
        }
    `)
    .appendTo('head');
