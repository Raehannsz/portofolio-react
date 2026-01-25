<?php
/**
 * Admin Panel - Projects Management
 */
session_start();

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/../backend/config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get all projects
$projects = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM projects ORDER BY year DESC, id DESC");
    $projects = $stmt->fetchAll();
}

// Check if adding new
$showAddModal = isset($_GET['action']) && $_GET['action'] === 'add';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Portfolio Admin</title>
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
                <a href="dashboard.php" class="nav-item">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="experiences.php" class="nav-item">
                    <span class="nav-icon">💼</span>
                    <span class="nav-text">Experience</span>
                </a>
                <a href="projects.php" class="nav-item active">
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
                    <h1>🚀 Projects</h1>
                    <p>Kelola proyek-proyek portfolio Anda</p>
                </div>
                <button class="btn btn-primary" onclick="openModal('add')">
                    <span>➕</span>
                    <span>Tambah Project</span>
                </button>
            </header>
            
            <div class="content-body">
                <!-- Alert Container -->
                <div id="alert-container"></div>
                
                <!-- Projects Grid -->
                <div class="projects-grid">
                    <?php if (empty($projects)): ?>
                        <div class="empty-state full-width">
                            <span class="empty-icon">📭</span>
                            <p>Belum ada data project</p>
                            <button class="btn btn-primary btn-sm" onclick="openModal('add')">Tambah Project</button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($projects as $proj): ?>
                            <div class="project-card" data-id="<?php echo $proj['id']; ?>">
                                <?php if ($proj['featured']): ?>
                                    <span class="featured-badge">⭐ Featured</span>
                                <?php endif; ?>
                                
                                <div class="project-header">
                                    <h3><?php echo htmlspecialchars($proj['title']); ?></h3>
                                    <span class="project-year"><?php echo htmlspecialchars($proj['year']); ?></span>
                                </div>
                                
                                <p class="project-desc"><?php echo htmlspecialchars($proj['description']); ?></p>
                                
                                <div class="project-tech">
                                    <?php 
                                    $techStack = json_decode($proj['tech_stack'], true) ?? [];
                                    foreach ($techStack as $tech): 
                                    ?>
                                        <span class="tech-badge"><?php echo htmlspecialchars($tech); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="project-links">
                                    <?php if ($proj['github_url']): ?>
                                        <a href="<?php echo htmlspecialchars($proj['github_url']); ?>" target="_blank" class="link-btn">
                                            🔗 GitHub
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($proj['live_url']): ?>
                                        <a href="<?php echo htmlspecialchars($proj['live_url']); ?>" target="_blank" class="link-btn">
                                            🌐 Live Demo
                                        </a>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="project-actions">
                                    <button class="btn btn-sm btn-edit" onclick="editProject(<?php echo $proj['id']; ?>)">
                                        ✏️ Edit
                                    </button>
                                    <button class="btn btn-sm btn-delete" onclick="deleteProject(<?php echo $proj['id']; ?>)">
                                        🗑️ Hapus
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div class="modal-overlay" id="project-modal">
        <div class="modal modal-lg">
            <div class="modal-header">
                <h2 id="modal-title">Tambah Project</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form id="project-form" onsubmit="saveProject(event)">
                <input type="hidden" id="project-id" name="id">
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Project Title *</label>
                            <input type="text" id="title" name="title" required placeholder="Interactive Portfolio">
                        </div>
                        <div class="form-group">
                            <label for="year">Year *</label>
                            <input type="text" id="year" name="year" required placeholder="2024">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Deskripsi proyek..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="techStack">Tech Stack (pisahkan dengan koma)</label>
                        <input type="text" id="techStack" name="techStack" placeholder="React, TypeScript, Tailwind CSS">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="githubUrl">GitHub URL</label>
                            <input type="url" id="githubUrl" name="githubUrl" placeholder="https://github.com/...">
                        </div>
                        <div class="form-group">
                            <label for="liveUrl">Live Demo URL</label>
                            <input type="url" id="liveUrl" name="liveUrl" placeholder="https://...">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Image URL</label>
                        <input type="url" id="image" name="image" placeholder="https://... (opsional)">
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="featured" name="featured">
                            <span class="checkmark"></span>
                            <span>⭐ Featured Project</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submit-btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="delete-modal">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus project ini?</p>
                <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-btn" onclick="confirmDelete()">Hapus</button>
            </div>
        </div>
    </div>
    
    <script>
        const API_URL = '../backend/api/projects.php';
        let deleteId = null;
        
        // Show modal on page load if action=add
        <?php if ($showAddModal): ?>
        document.addEventListener('DOMContentLoaded', () => openModal('add'));
        <?php endif; ?>
        
        function openModal(mode, data = null) {
            const modal = document.getElementById('project-modal');
            const title = document.getElementById('modal-title');
            const form = document.getElementById('project-form');
            
            form.reset();
            document.getElementById('project-id').value = '';
            
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Project';
                document.getElementById('project-id').value = data.id;
                document.getElementById('title').value = data.title;
                document.getElementById('description').value = data.description || '';
                document.getElementById('techStack').value = (data.techStack || []).join(', ');
                document.getElementById('year').value = data.year;
                document.getElementById('githubUrl').value = data.githubUrl || '';
                document.getElementById('liveUrl').value = data.liveUrl || '';
                document.getElementById('image').value = data.image || '';
                document.getElementById('featured').checked = data.featured;
            } else {
                title.textContent = 'Tambah Project';
            }
            
            modal.classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('project-modal').classList.remove('active');
        }
        
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.remove('active');
            deleteId = null;
        }
        
        async function editProject(id) {
            try {
                const response = await fetch(`${API_URL}?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    openModal('edit', result.data);
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                showAlert('error', 'Gagal mengambil data');
            }
        }
        
        function deleteProject(id) {
            deleteId = id;
            document.getElementById('delete-modal').classList.add('active');
        }
        
        async function confirmDelete() {
            if (!deleteId) return;
            
            try {
                const response = await fetch(`${API_URL}?id=${deleteId}`, {
                    method: 'DELETE'
                });
                const result = await response.json();
                
                if (result.success) {
                    showAlert('success', 'Project berhasil dihapus');
                    closeDeleteModal();
                    location.reload();
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                showAlert('error', 'Gagal menghapus data');
            }
        }
        
        async function saveProject(e) {
            e.preventDefault();
            
            const id = document.getElementById('project-id').value;
            const techStackInput = document.getElementById('techStack').value;
            const techStack = techStackInput.split(',').map(t => t.trim()).filter(t => t);
            
            const data = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                techStack: techStack,
                year: document.getElementById('year').value,
                githubUrl: document.getElementById('githubUrl').value || null,
                liveUrl: document.getElementById('liveUrl').value || null,
                image: document.getElementById('image').value || null,
                featured: document.getElementById('featured').checked
            };
            
            if (id) {
                data.id = id;
            }
            
            try {
                const response = await fetch(API_URL, {
                    method: id ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert('success', id ? 'Project berhasil diupdate' : 'Project berhasil ditambahkan');
                    closeModal();
                    location.reload();
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                showAlert('error', 'Gagal menyimpan data');
            }
        }
        
        function showAlert(type, message) {
            const container = document.getElementById('alert-container');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.innerHTML = `
                <span class="alert-icon">${type === 'success' ? '✅' : '⚠️'}</span>
                <span>${message}</span>
                <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            container.appendChild(alert);
            
            setTimeout(() => alert.remove(), 5000);
        }
    </script>
    <script src="assets/js/admin.js"></script>
</body>
</html>
