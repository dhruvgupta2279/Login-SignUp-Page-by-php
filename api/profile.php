<?php
session_start();
require_once '../config/database.php';
require_once '../classes/User.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user = new User($pdo);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $field = $_POST['field'] ?? '';
        $value = trim($_POST['value'] ?? '');
        $userId = $_POST['user_id'] ?? 0;
        
        if ($userId != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }
        
        if (empty($field) || empty($value)) {
            echo json_encode(['success' => false, 'message' => 'Field and value are required']);
            exit();
        }
        
        $updateData = [];
        
        switch ($field) {
            case 'name':
                if (strlen($value) < 2) {
                    echo json_encode(['success' => false, 'message' => 'Name must be at least 2 characters long']);
                    exit();
                }
                $updateData['full_name'] = $value;
                break;
                
            case 'level':
                $allowedLevels = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];
                if (!in_array($value, $allowedLevels)) {
                    echo json_encode(['success' => false, 'message' => 'Invalid level']);
                    exit();
                }
                $updateData['level'] = $value;
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid field']);
                exit();
        }
        
        $result = $user->updateUser($userId, $updateData);
        echo json_encode($result);
        break;
        
    case 'upload_pic':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit();
        }
        
        $userId = $_POST['user_id'] ?? 0;
        
        if ($userId != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }
        
        if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
            exit();
        }
        
        $result = $user->updateUser($userId, ['profile_pic' => $_FILES['profile_pic']]);
        
        if ($result['success']) {
            // Get updated user data
            $userData = $user->getUserById($userId);
            $result['profile_pic_url'] = $userData['profile_pic'] ? 'uploads/' . $userData['profile_pic'] : 'assets/images/default-avatar.svg';
        }
        
        echo json_encode($result);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
