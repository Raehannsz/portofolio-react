<?php
/**
 * Admin Panel - Experience Management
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

// Get all experiences
$experiences = [];
if ($db) {
    $stmt = $db->query("SELECT * FROM experiences ORDER BY year DESC, id DESC");
    $experiences = $stmt->fetchAll();
}

// Check if adding new
$showAddModal = isset($_GET['action']) && $_GET['action'] === 'add';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience - Portfolio Admin</title>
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
                <a href="experiences.php" class="nav-item active">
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
                    <h1>💼 Experience</h1>
                    <p>Kelola pengalaman kerja dan skill Anda</p>
                </div>
                <button class="btn btn-primary" onclick="openModal('add')">
                    <span>➕</span>
                    <span>Tambah Experience</span>
                </button>
            </header>
            
            <div class="content-body">
                <!-- Alert Container -->
                <div id="alert-container"></div>
                
                <!-- Experience Table -->
                <div class="table-container">
                    <table class="data-table" id="experience-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Company</th>
                                <th>Description</th>
                                <th>Tech Stack</th>
                                <th>Year</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($experiences)): ?>
                                <tr class="empty-row">
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <span class="empty-icon">📭</span>
                                            <p>Belum ada data experience</p>
                                            <button class="btn btn-primary btn-sm" onclick="openModal('add')">Tambah Experience</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($experiences as $exp): ?>
                                    <tr data-id="<?php echo $exp['id']; ?>">
                                        <td class="title-cell"><?php echo htmlspecialchars($exp['title']); ?></td>
                                        <td><?php echo htmlspecialchars($exp['company']); ?></td>
                                        <td class="desc-cell"><?php echo htmlspecialchars($exp['description']); ?></td>
                                        <td class="tech-cell">
                                            <?php 
                                            $techStack = json_decode($exp['tech_stack'], true) ?? [];
                                            foreach ($techStack as $tech): 
                                            ?>
                                                <span class="tech-badge"><?php echo htmlspecialchars($tech); ?></span>
                                            <?php endforeach; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($exp['year']); ?></td>
                                        <td class="actions-cell">
                                            <button class="btn btn-icon btn-edit" onclick="editExperience(<?php echo $exp['id']; ?>)" title="Edit">
                                                ✏️
                                            </button>
                                            <button class="btn btn-icon btn-delete" onclick="deleteExperience(<?php echo $exp['id']; ?>)" title="Hapus">
                                                🗑️
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div class="modal-overlay" id="experience-modal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modal-title">Tambah Experience</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form id="experience-form" onsubmit="saveExperience(event)">
                <input type="hidden" id="experience-id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="title">Job Title *</label>
                        <input type="text" id="title" name="title" required placeholder="Frontend Developer">
                    </div>
                    <div class="form-group">
                        <label for="company">Company *</label>
                        <input type="text" id="company" name="company" required placeholder="PT Contoh Indonesia">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Deskripsi pekerjaan..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="techStack">Tech Stack (pisahkan dengan koma)</label>
                        <input type="text" id="techStack" name="techStack" placeholder="React, TypeScript, Tailwind CSS">
                    </div>
                    <div class="form-group">
                        <label for="year">Year *</label>
                        <input type="text" id="year" name="year" required placeholder="2024">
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
                <p>Apakah Anda yakin ingin menghapus experience ini?</p>
                <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-btn" onclick="confirmDelete()">Hapus</button>
            </div>
        </div>
    </div>
    
    <script>
        const API_URL = '../backend/api/experiences.php';
        let deleteId = null;
        
        // Show modal on page load if action=add
        <?php if ($showAddModal): ?>
        document.addEventListener('DOMContentLoaded', () => openModal('add'));
        <?php endif; ?>
        
        function openModal(mode, data = null) {
            const modal = document.getElementById('experience-modal');
            const title = document.getElementById('modal-title');
            const form = document.getElementById('experience-form');
            
            form.reset();
            document.getElementById('experience-id').value = '';
            
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Experience';
                document.getElementById('experience-id').value = data.id;
                document.getElementById('title').value = data.title;
                document.getElementById('company').value = data.company;
                document.getElementById('description').value = data.description || '';
                document.getElementById('techStack').value = (data.techStack || []).join(', ');
                document.getElementById('year').value = data.year;
            } else {
                title.textContent = 'Tambah Experience';
            }
            
            modal.classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('experience-modal').classList.remove('active');
        }
        
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.remove('active');
            deleteId = null;
        }
        
        async function editExperience(id) {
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
        
        function deleteExperience(id) {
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
                    showAlert('success', 'Experience berhasil dihapus');
                    closeDeleteModal();
                    location.reload();
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                showAlert('error', 'Gagal menghapus data');
            }
        }
        
        async function saveExperience(e) {
            e.preventDefault();
            
            const id = document.getElementById('experience-id').value;
            const techStackInput = document.getElementById('techStack').value;
            const techStack = techStackInput.split(',').map(t => t.trim()).filter(t => t);
            
            const data = {
                title: document.getElementById('title').value,
                company: document.getElementById('company').value,
                description: document.getElementById('description').value,
                techStack: techStack,
                year: document.getElementById('year').value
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
                    showAlert('success', id ? 'Experience berhasil diupdate' : 'Experience berhasil ditambahkan');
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
