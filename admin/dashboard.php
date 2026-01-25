<?php
/**
 * Admin Panel - Dashboard
 */
header('Content-Type: text/html; charset=UTF-8');
session_start();

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/../backend/config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get counts
$experienceCount = 0;
$projectCount = 0;

if ($db) {
    $stmt = $db->query("SELECT COUNT(*) as count FROM experiences");
    $experienceCount = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM projects");
    $projectCount = $stmt->fetch()['count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portfolio Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-icon">⚡</span>
                    <span class="logo-text">Portfolio Admin</span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="experiences.php" class="nav-item">
                    <span class="nav-icon">💼</span>
                    <span class="nav-text">Experience</span>
                </a>
                <a href="projects.php" class="nav-item">
                    <span class="nav-icon">🚀</span>
                    <span class="nav-text">Projects</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <span class="user-role"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <span>🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <div class="header-title">
                    <h1>Dashboard</h1>
                    <p>Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
                </div>
            </header>
            
            <div class="content-body">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card stat-experience">
                        <div class="stat-icon">💼</div>
                        <div class="stat-info">
                            <h3 class="stat-value"><?php echo $experienceCount; ?></h3>
                            <p class="stat-label">Experience</p>
                        </div>
                        <a href="experiences.php" class="stat-link">Kelola →</a>
                    </div>
                    
                    <div class="stat-card stat-project">
                        <div class="stat-icon">🚀</div>
                        <div class="stat-info">
                            <h3 class="stat-value"><?php echo $projectCount; ?></h3>
                            <p class="stat-label">Projects</p>
                        </div>
                        <a href="projects.php" class="stat-link">Kelola →</a>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="section">
                    <h2 class="section-title">Aksi Cepat</h2>
                    <div class="quick-actions">
                        <a href="experiences.php?action=add" class="action-card">
                            <span class="action-icon">➕</span>
                            <span class="action-text">Tambah Experience</span>
                        </a>
                        <a href="projects.php?action=add" class="action-card">
                            <span class="action-icon">➕</span>
                            <span class="action-text">Tambah Project</span>
                        </a>
                    </div>
                </div>
                
                <!-- Info Section -->
                <div class="section">
                    <h2 class="section-title">Panduan Penggunaan</h2>
                    <div class="info-cards">
                        <div class="info-card">
                            <h4>💼 Experience</h4>
                            <p>Kelola pengalaman kerja, posisi, dan tech stack yang Anda gunakan.</p>
                        </div>
                        <div class="info-card">
                            <h4>🚀 Projects</h4>
                            <p>Tambah dan edit proyek-proyek yang sudah Anda kerjakan beserta link demo dan GitHub.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
