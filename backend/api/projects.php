<?php
/**
 * API Endpoint untuk Project CRUD
 * 
 * GET    /api/projects.php      - Ambil semua projects
 * GET    /api/projects.php?id=1 - Ambil project berdasarkan ID
 * POST   /api/projects.php      - Tambah project baru
 * PUT    /api/projects.php      - Update project
 * DELETE /api/projects.php?id=1 - Hapus project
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
        getProjects($db);
        break;
    case 'POST':
        createProject($db);
        break;
    case 'PUT':
        updateProject($db);
        break;
    case 'DELETE':
        deleteProject($db);
        break;
    default:
        sendError('Method not allowed', 405);
}

/**
 * GET - Ambil semua projects atau berdasarkan ID
 */
function getProjects($db) {
    try {
        if (isset($_GET['id'])) {
            $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $project = $stmt->fetch();
            
            if ($project) {
                $project['techStack'] = json_decode($project['tech_stack'], true) ?? [];
                $project['liveUrl'] = $project['live_url'];
                $project['githubUrl'] = $project['github_url'];
                $project['featured'] = (bool)$project['featured'];
                unset($project['tech_stack'], $project['live_url'], $project['github_url']);
                sendResponse(['success' => true, 'data' => $project]);
            } else {
                sendError('Project not found', 404);
            }
        } else {
            // Filter by featured if specified
            if (isset($_GET['featured'])) {
                $stmt = $db->prepare("SELECT * FROM projects WHERE featured = ? ORDER BY year DESC, id DESC");
                $stmt->execute([$_GET['featured'] === 'true' ? 1 : 0]);
            } else {
                $stmt = $db->query("SELECT * FROM projects ORDER BY year DESC, id DESC");
            }
            
            $projects = $stmt->fetchAll();
            
            // Format response
            $formatted = array_map(function($proj) {
                return [
                    'id' => (string)$proj['id'],
                    'title' => $proj['title'],
                    'description' => $proj['description'],
                    'image' => $proj['image'],
                    'techStack' => json_decode($proj['tech_stack'], true) ?? [],
                    'liveUrl' => $proj['live_url'],
                    'githubUrl' => $proj['github_url'],
                    'year' => $proj['year'],
                    'featured' => (bool)$proj['featured']
                ];
            }, $projects);
            
            sendResponse(['success' => true, 'data' => $formatted]);
        }
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * POST - Tambah project baru
 */
function createProject($db) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendError('Invalid JSON data');
        }
        
        // Validasi required fields
        $required = ['title', 'year'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                sendError("Field '$field' is required");
            }
        }
        
        $techStack = isset($data['techStack']) ? json_encode($data['techStack']) : '[]';
        
        $stmt = $db->prepare("
            INSERT INTO projects (title, description, image, tech_stack, live_url, github_url, year, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['image'] ?? null,
            $techStack,
            $data['liveUrl'] ?? null,
            $data['githubUrl'] ?? null,
            $data['year'],
            isset($data['featured']) && $data['featured'] ? 1 : 0
        ]);
        
        $newId = $db->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Project created successfully',
            'data' => [
                'id' => (string)$newId,
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'image' => $data['image'] ?? null,
                'techStack' => $data['techStack'] ?? [],
                'liveUrl' => $data['liveUrl'] ?? null,
                'githubUrl' => $data['githubUrl'] ?? null,
                'year' => $data['year'],
                'featured' => isset($data['featured']) && $data['featured']
            ]
        ], 201);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * PUT - Update project
 */
function updateProject($db) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['id'])) {
            sendError('Invalid data or missing ID');
        }
        
        // Check if project exists
        $stmt = $db->prepare("SELECT id FROM projects WHERE id = ?");
        $stmt->execute([$data['id']]);
        if (!$stmt->fetch()) {
            sendError('Project not found', 404);
        }
        
        $techStack = isset($data['techStack']) ? json_encode($data['techStack']) : '[]';
        
        $stmt = $db->prepare("
            UPDATE projects 
            SET title = ?, description = ?, image = ?, tech_stack = ?, 
                live_url = ?, github_url = ?, year = ?, featured = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['image'] ?? null,
            $techStack,
            $data['liveUrl'] ?? null,
            $data['githubUrl'] ?? null,
            $data['year'],
            isset($data['featured']) && $data['featured'] ? 1 : 0,
            $data['id']
        ]);
        
        sendResponse([
            'success' => true,
            'message' => 'Project updated successfully',
            'data' => $data
        ]);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}

/**
 * DELETE - Hapus project
 */
function deleteProject($db) {
    try {
        if (!isset($_GET['id'])) {
            sendError('ID is required');
        }
        
        $id = $_GET['id'];
        
        // Check if project exists
        $stmt = $db->prepare("SELECT id FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            sendError('Project not found', 404);
        }
        
        $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        
        sendResponse([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);
    } catch (PDOException $e) {
        sendError('Database error: ' . $e->getMessage(), 500);
    }
}
?>
