<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Post.php';
require_once '../classes/User.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$post = new Post($pdo);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $content = trim($_POST['content'] ?? '');
        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Post content is required']);
            exit();
        }
        
        $result = $post->createPost($_SESSION['user_id'], [
            'content' => $content,
            'image' => $_FILES['image'] ?? null
        ]);
        
        if ($result['success']) {
            // Get the newly created post with user info
            $user = new User($pdo);
            $userData = $user->getUserById($_SESSION['user_id']);
            
            $postHtml = '<div class="post-card" data-post-id="' . $result['post_id'] . '">
                <div class="post-header">
                    <div class="post-user">
                        <img src="' . ($userData['profile_pic'] ? 'uploads/' . $userData['profile_pic'] : 'assets/images/default-avatar.svg') . '" alt="Profile Picture" class="post-user-pic">
                        <span class="post-text">' . htmlspecialchars($content) . '</span>
                    </div>
                    <button class="delete-post" onclick="deletePost(' . $result['post_id'] . ')">×</button>
                </div>
                <div class="post-date">Posted on - ' . date('d M Y') . '</div>';

            if (!empty($result['image'])) {
                $postHtml .= '<div class="post-image">'
                    . '<img src="uploads/' . htmlspecialchars($result['image']) . '" alt="Post Image">'
                    . '</div>';
            }

            $postHtml .= '<div class="post-reactions">'
                . '<button class="reaction-btn like-btn" onclick="toggleLike(' . $result['post_id'] . ')">'
                . '👍 Like <span class="like-count">0</span>'
                . '</button>'
                . '<button class="reaction-btn dislike-btn" onclick="toggleDislike(' . $result['post_id'] . ')">'
                . '👎 Dislike <span class="dislike-count">0</span>'
                . '</button>'
                . '</div>'
                . '</div>';
            
            echo json_encode([
                'success' => true, 
                'message' => 'Post created successfully',
                'post_html' => $postHtml
            ]);
        } else {
            echo json_encode($result);
        }
        break;
        
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $postId = $_POST['post_id'] ?? 0;
        if (!$postId) {
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit();
        }
        
        $result = $post->deletePost($postId, $_SESSION['user_id']);
        echo json_encode($result);
        break;
        
    case 'like':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $postId = $_POST['post_id'] ?? 0;
        if (!$postId) {
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit();
        }
        
        $result = $post->toggleLike($postId, $_SESSION['user_id']);
        echo json_encode($result);
        break;
        
    case 'dislike':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $postId = $_POST['post_id'] ?? 0;
        if (!$postId) {
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit();
        }
        
        $result = $post->toggleDislike($postId, $_SESSION['user_id']);
        echo json_encode($result);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
