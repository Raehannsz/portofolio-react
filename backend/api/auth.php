<?php
/**
 * API Endpoint untuk Authentication
 * 
 * POST /api/auth.php - Login
 * GET  /api/auth.php - Check session
 */

session_start();
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    sendError('Database connection failed', 500);
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        checkSession();
        break;
    case 'POST':
        login($db);
        break;
    default:
        sendError('Method not allowed', 405);
}

/**
 * Check if user is logged in
 */
function checkSession() {
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
        sendResponse([
            'success' => true,
            'authenticated' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['user_role']
            ]
        ]);
    } else {
        sendResponse([
            'success' => true,
            'authenticated' => false
        ]);
    }
}

/**
 * Login user
 */
function login($db) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendError('Invalid JSON data');
        }
        
        if (empty($data['email']) || empty($data['password'])) {
            sendError('Email and password are required');
        }
        
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendError('Invalid email or password', 401);
        }
        
        if (!password_verify($data['password'], $user['password'])) {
            sendError('Invalid email or password', 401);
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        sendResponse([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}
?>
