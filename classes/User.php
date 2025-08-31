<?php
class User {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function createUser($data) {
        try {
            // Validate email uniqueness
            if ($this->emailExists($data['email'])) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            
            // Handle profile picture upload
            $profilePic = null;
            if (isset($data['profile_pic']) && $data['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $profilePic = $this->uploadProfilePic($data['profile_pic']);
                if (!$profilePic['success']) {
                    return $profilePic;
                }
                $profilePic = $profilePic['filename'];
            }
            
            // Calculate age from date of birth
            $dob = new DateTime($data['dob']);
            $now = new DateTime();
            $age = $now->diff($dob)->y;
            
            $sql = "INSERT INTO users (full_name, email, password, dob, age, profile_pic, level, created_at) 
                    VALUES (:full_name, :email, :password, :dob, :age, :profile_pic, :level, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => $hashedPassword,
                'dob' => $data['dob'],
                'age' => $age,
                'profile_pic' => $profilePic,
                'level' => 'Intermediate'
            ]);
            
            return ['success' => true, 'message' => 'User registered successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function authenticateUser($email, $password) {
        try {
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                return ['success' => true, 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Authentication failed: ' . $e->getMessage()];
        }
    }
    
    public function getUserById($userId) {
        try {
            $sql = "SELECT * FROM users WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function updateUser($userId, $data) {
        try {
            $updates = [];
            $params = ['id' => $userId];
            
            if (isset($data['full_name'])) {
                $updates[] = "full_name = :full_name";
                $params['full_name'] = $data['full_name'];
            }
            
            if (isset($data['level'])) {
                $updates[] = "level = :level";
                $params['level'] = $data['level'];
            }
            
            if (isset($data['profile_pic']) && $data['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->uploadProfilePic($data['profile_pic']);
                if ($uploadResult['success']) {
                    $updates[] = "profile_pic = :profile_pic";
                    $params['profile_pic'] = $uploadResult['filename'];
                }
            }
            
            if (empty($updates)) {
                return ['success' => false, 'message' => 'No data to update'];
            }
            
            $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
        }
    }
    
    private function emailExists($email) {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() > 0;
    }
    
    private function uploadProfilePic($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF are allowed.'];
        }
        
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size too large. Maximum 5MB allowed.'];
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
