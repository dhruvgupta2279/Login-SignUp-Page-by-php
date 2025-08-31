<?php
session_start();
require_once '../config/database.php';
require_once '../classes/User.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Server-side validation
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$rePassword = $_POST['re_password'] ?? '';
$dob = $_POST['dob'] ?? '';

// Validation
if (empty($fullName) || empty($email) || empty($password) || empty($rePassword) || empty($dob)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
    exit();
}

if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Password must contain uppercase, lowercase, number, and special character']);
    exit();
}

if ($password !== $rePassword) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
    exit();
}

// Validate date of birth
$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
if (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
    echo json_encode(['success' => false, 'message' => 'Invalid date of birth']);
    exit();
}

// Check if user is at least 13 years old
$now = new DateTime();
$age = $now->diff($dobDate)->y;
if ($age < 13) {
    echo json_encode(['success' => false, 'message' => 'You must be at least 13 years old to register']);
    exit();
}

try {
    $user = new User($pdo);
    $result = $user->createUser([
        'full_name' => $fullName,
        'email' => $email,
        'password' => $password,
        'dob' => $dob,
        'profile_pic' => $_FILES['profile_pic'] ?? null
    ]);

    if ($result['success']) {
        echo json_encode(['success' => true, 'message' => 'Registration successful! Please login.', 'redirect' => 'index.php']);
    } else {
        echo json_encode($result);
    }
} catch (Exception $e) {
    error_log("Signup error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
}
?>
