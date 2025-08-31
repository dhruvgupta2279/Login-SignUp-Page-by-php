<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'classes/Post.php';

$user = new User($pdo);
$post = new Post($pdo);

$userData = $user->getUserById($_SESSION['user_id']);
$userPosts = $post->getPostsByUserId($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Network</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Left Column - Profile Section -->
        <div class="profile-section">
            <h1 class="dashboard-title">Social Network</h1>
            
            <div class="profile-card">
                <div class="profile-picture-container">
                    <div class="profile-picture">
                        <img src="<?php echo $userData['profile_pic'] ? 'uploads/' . $userData['profile_pic'] : 'assets/images/default-avatar.svg'; ?>" alt="Profile Picture" id="profilePicImg">
                    </div>
                    <button type="button" class="profile-pic-edit" aria-label="Edit profile picture">
                        ✏️
                    </button>
                    <input type="file" id="profilePicInput" accept="image/*" style="display: none;">
                </div>
                
                <div class="profile-info">
                    <h3 class="profile-name">
                        <?php echo htmlspecialchars($userData['full_name']); ?>
                    </h3>
                    
                    <p class="profile-email"><?php echo htmlspecialchars($userData['email']); ?></p>
                    
                    <div class="profile-level" data-field="level" data-user-id="<?php echo $_SESSION['user_id']; ?>">
                        <span class="level-text"><?php echo htmlspecialchars($userData['level'] ?? 'Intermediate'); ?></span>
                        <span class="edit-icon">✏️</span>
                    </div>
                    
                    <button class="btn btn-link" onclick="shareProfile()">Share Profile</button>
                    <button class="btn btn-link logout-link" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Posts Section -->
        <div class="posts-section">
            
            <div class="add-post-card">
                <div class="add-post-title">Add Post</div>
                <form id="addPostForm" enctype="multipart/form-data">
                    <div class="post-content">
                        <textarea id="postContent" name="content" placeholder="What's on your mind?" required></textarea>
                    </div>
                    
                    <div class="post-image-section" id="imagePreviewSection" style="display: none;">
                        <div class="image-preview">
                            <img id="imagePreview" src="" alt="Post Image">
                            <button type="button" class="remove-image" onclick="removeImage()">×</button>
                        </div>
                    </div>
                    
                    <div class="post-actions">
                        <button type="submit" class="btn btn-primary">Post</button>
                        <button type="button" class="btn btn-link" onclick="document.getElementById('postImage').click()">
                            <span class="icon">📷</span> Add Image
                        </button>
                    </div>
                    
                    <input type="file" id="postImage" name="image" accept="image/*" style="display: none;">
                </form>
            </div>
            
            <div class="posts-feed" id="postsFeed">
                <?php foreach ($userPosts as $postData): ?>
                <div class="post-card" data-post-id="<?php echo $postData['id']; ?>">
                    <div class="post-header">
                        <div class="post-user">
                            <img src="<?php echo $userData['profile_pic'] ? 'uploads/' . $userData['profile_pic'] : 'assets/images/default-avatar.svg'; ?>" alt="Profile Picture" class="post-user-pic">
                            <span class="post-text"><?php echo htmlspecialchars($postData['content']); ?></span>
                        </div>
                        <button class="delete-post" onclick="deletePost(<?php echo $postData['id']; ?>)">×</button>
                    </div>
                    
                    <div class="post-date">
                        Posted on - <?php echo date('d M Y', strtotime($postData['created_at'])); ?>
                    </div>
                    
                    <?php if ($postData['image']): ?>
                    <div class="post-image">
                        <img src="uploads/<?php echo htmlspecialchars($postData['image']); ?>" alt="Post Image">
                    </div>
                    <?php endif; ?>
                    
                    <div class="post-reactions">
                        <button class="reaction-btn like-btn <?php echo $postData['user_liked'] ? 'active' : ''; ?>" onclick="toggleLike(<?php echo $postData['id']; ?>)">
                            👍 Like <span class="like-count"><?php echo $postData['likes_count']; ?></span>
                        </button>
                        <button class="reaction-btn dislike-btn <?php echo $postData['user_disliked'] ? 'active' : ''; ?>" onclick="toggleDislike(<?php echo $postData['id']; ?>)">
                            👎 Dislike <span class="dislike-count"><?php echo $postData['dislikes_count']; ?></span>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>
