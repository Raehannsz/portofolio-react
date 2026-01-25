<?php
/**
 * API Endpoint untuk Experience CRUD
 * 
 * GET    /api/experiences.php      - Ambil semua experiences
 * GET    /api/experiences.php?id=1 - Ambil experience berdasarkan ID
 * POST   /api/experiences.php      - Tambah experience baru
 * PUT    /api/experiences.php      - Update experience
 * DELETE /api/experiences.php?id=1 - Hapus experience
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    sendError('Database connection failed', 500);
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getExperiences($db);
        break;
    case 'POST':
        createExperience($db);
        break;
    case 'PUT':
        updateExperience($db);
        break;
    case 'DELETE':
        deleteExperience($db);
        break;
    default:
        sendError('Method not allowed', 405);
}

/**
 * GET - Ambil semua experiences atau berdasarkan ID
 */
function getExperiences($db) {
    try {
        if (isset($_GET['id'])) {
            $stmt = $db->prepare("SELECT * FROM experiences WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $experience = $stmt->fetch();
            
            if ($experience) {
                $experience['techStack'] = json_decode($experience['tech_stack'], true) ?? [];
                unset($experience['tech_stack']);
                sendResponse(['success' => true, 'data' => $experience]);
            } else {
                sendError('Experience not found', 404);
            }
        } else {
            $stmt = $db->query("SELECT * FROM experiences ORDER BY year DESC, id DESC");
            $experiences = $stmt->fetchAll();
            
            // Format response
            $formatted = array_map(function($exp) {
                return [
                    'id' => (string)$exp['id'],
                    'title' => $exp['title'],
                    'company' => $exp['company'],
                    'description' => $exp['description'],
                    'techStack' => json_decode($exp['tech_stack'], true) ?? [],
                    'year' => $exp['year']
                ];
            }, $experiences);
            
            sendResponse(['success' => true, 'data' => $formatted]);
        }
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * POST - Tambah experience baru
 */
function createExperience($db) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendError('Invalid JSON data');
        }
        
        // Validasi required fields
        $required = ['title', 'company', 'year'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                sendError("Field '$field' is required");
            }
        }
        
        $techStack = isset($data['techStack']) ? json_encode($data['techStack']) : '[]';
        
        $stmt = $db->prepare("
            INSERT INTO experiences (title, company, description, tech_stack, year) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['title'],
            $data['company'],
            $data['description'] ?? '',
            $techStack,
            $data['year']
        ]);
        
        $newId = $db->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Experience created successfully',
            'data' => [
                'id' => (string)$newId,
                'title' => $data['title'],
                'company' => $data['company'],
                'description' => $data['description'] ?? '',
                'techStack' => $data['techStack'] ?? [],
                'year' => $data['year']
            ]
        ], 201);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * PUT - Update experience
 */
function updateExperience($db) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['id'])) {
            sendError('Invalid data or missing ID');
        }
        
        // Check if experience exists
        $stmt = $db->prepare("SELECT id FROM experiences WHERE id = ?");
        $stmt->execute([$data['id']]);
        if (!$stmt->fetch()) {
            sendError('Experience not found', 404);
        }
        
        $techStack = isset($data['techStack']) ? json_encode($data['techStack']) : '[]';
        
        $stmt = $db->prepare("
            UPDATE experiences 
            SET title = ?, company = ?, description = ?, tech_stack = ?, year = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $data['title'],
            $data['company'],
            $data['description'] ?? '',
            $techStack,
            $data['year'],
            $data['id']
        ]);
        
        sendResponse([
            'success' => true,
            'message' => 'Experience updated successfully',
            'data' => $data
        ]);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * DELETE - Hapus experience
 */
function deleteExperience($db) {
    try {
        if (!isset($_GET['id'])) {
            sendError('ID is required');
        }
        
        $id = $_GET['id'];
        
        // Check if experience exists
        $stmt = $db->prepare("SELECT id FROM experiences WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            sendError('Experience not found', 404);
        }
        
        $stmt = $db->prepare("DELETE FROM experiences WHERE id = ?");
        $stmt->execute([$id]);
        
        sendResponse([
            'success' => true,
            'message' => 'Experience deleted successfully'
        ]);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}
?>
