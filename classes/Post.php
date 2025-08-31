<?php
class Post {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function createPost($userId, $data) {
        try {
            $image = null;
            if (isset($data['image']) && $data['image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->uploadPostImage($data['image']);
                if (!$uploadResult['success']) {
                    return $uploadResult;
                }
                $image = $uploadResult['filename'];
            }
            
            $sql = "INSERT INTO posts (user_id, content, image, created_at) VALUES (:user_id, :content, :image, NOW())";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'user_id' => $userId,
                'content' => $data['content'],
                'image' => $image
            ]);
            
            $postId = $this->pdo->lastInsertId();
            return [
                'success' => true,
                'post_id' => $postId,
                'image' => $image,
                'message' => 'Post created successfully'
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create post: ' . $e->getMessage()];
        }
    }
    
    public function getPostsByUserId($userId) {
        try {
            $sql = "SELECT p.*, 
                           COUNT(DISTINCT l.id) as likes_count,
                           COUNT(DISTINCT d.id) as dislikes_count,
                           MAX(CASE WHEN l.user_id = :user_id THEN 1 ELSE 0 END) as user_liked,
                           MAX(CASE WHEN d.user_id = :user_id THEN 1 ELSE 0 END) as user_disliked
                    FROM posts p
                    LEFT JOIN likes l ON p.id = l.post_id
                    LEFT JOIN dislikes d ON p.id = d.post_id
                    WHERE p.user_id = :user_id
                    GROUP BY p.id
                    ORDER BY p.created_at DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function deletePost($postId, $userId) {
        try {
            // Check if post belongs to user
            $sql = "SELECT * FROM posts WHERE id = :post_id AND user_id = :user_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
            $post = $stmt->fetch();
            
            if (!$post) {
                return ['success' => false, 'message' => 'Post not found or unauthorized'];
            }
            
            // Delete likes and dislikes first
            $this->pdo->prepare("DELETE FROM likes WHERE post_id = ?")->execute([$postId]);
            $this->pdo->prepare("DELETE FROM dislikes WHERE post_id = ?")->execute([$postId]);
            
            // Delete the post
            $sql = "DELETE FROM posts WHERE id = :post_id AND user_id = :user_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
            
            // Delete image file if exists
            if ($post['image']) {
                $imagePath = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $post['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            return ['success' => true, 'message' => 'Post deleted successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete post: ' . $e->getMessage()];
        }
    }
    
    public function toggleLike($postId, $userId) {
        try {
            // Check if user already liked
            $sql = "SELECT * FROM likes WHERE post_id = :post_id AND user_id = :user_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
            $existingLike = $stmt->fetch();
            
            if ($existingLike) {
                // Remove like
                $sql = "DELETE FROM likes WHERE post_id = :post_id AND user_id = :user_id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
                $action = 'removed';
            } else {
                // Add like and remove dislike if exists
                $this->pdo->prepare("DELETE FROM dislikes WHERE post_id = ? AND user_id = ?")->execute([$postId, $userId]);
                
                $sql = "INSERT INTO likes (post_id, user_id, created_at) VALUES (:post_id, :user_id, NOW())";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
                $action = 'added';
            }
            
            // Get updated counts
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $stmt->execute([$postId]);
            $likesCount = $stmt->fetchColumn();
            
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM dislikes WHERE post_id = ?");
            $stmt->execute([$postId]);
            $dislikesCount = $stmt->fetchColumn();
            
            return [
                'success' => true,
                'action' => $action,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
                'user_liked' => $action === 'added'
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to toggle like: ' . $e->getMessage()];
        }
    }
    
    public function toggleDislike($postId, $userId) {
        try {
            // Check if user already disliked
            $sql = "SELECT * FROM dislikes WHERE post_id = :post_id AND user_id = :user_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
            $existingDislike = $stmt->fetch();
            
            if ($existingDislike) {
                // Remove dislike
                $sql = "DELETE FROM dislikes WHERE post_id = :post_id AND user_id = :user_id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
                $action = 'removed';
            } else {
                // Add dislike and remove like if exists
                $this->pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?")->execute([$postId, $userId]);
                
                $sql = "INSERT INTO dislikes (post_id, user_id, created_at) VALUES (:post_id, :user_id, NOW())";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
                $action = 'added';
            }
            
            // Get updated counts
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $stmt->execute([$postId]);
            $likesCount = $stmt->fetchColumn();
            
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM dislikes WHERE post_id = ?");
            $stmt->execute([$postId]);
            $dislikesCount = $stmt->fetchColumn();
            
            return [
                'success' => true,
                'action' => $action,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
                'user_disliked' => $action === 'added'
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to toggle dislike: ' . $e->getMessage()];
        }
    }
    
    private function uploadPostImage($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF are allowed.'];
        }
        
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size too large. Maximum 10MB allowed.'];
        }
        
        $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', $file['name']);
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'Failed to upload file'];
        }
    }
}
?>
