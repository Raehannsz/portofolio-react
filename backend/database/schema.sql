-- =========================================
-- Database Schema untuk Portfolio CRUD
-- Database: portofolio
-- =========================================

-- Pastikan menggunakan database yang benar
USE portofolio;

-- =========================================
-- Tabel Users (untuk login admin)
-- =========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Administrator', 'admin@portfolio.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- =========================================
-- Tabel Experiences
-- =========================================
CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    company VARCHAR(200) NOT NULL,
    description TEXT,
    tech_stack JSON,
    year VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample experience data
INSERT INTO experiences (title, company, description, tech_stack, year) VALUES
('Frontend Developer', 'Personal Project', 'Membangun website portofolio interaktif dengan fitur CRUD modern', '["React", "TypeScript", "Tailwind CSS"]', '2024')
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- =========================================
-- Tabel Projects
-- =========================================
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(500),
    tech_stack JSON,
    live_url VARCHAR(500),
    github_url VARCHAR(500),
    year VARCHAR(20) NOT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample project data
INSERT INTO projects (title, description, image, tech_stack, live_url, github_url, year, featured) VALUES
('Interactive Portfolio Website', 'A modern, minimalist portfolio website with smooth animations and interactive CRUD features.', NULL, '["React", "TypeScript", "Tailwind CSS", "Framer Motion"]', NULL, 'https://github.com/yourusername/portfolio', '2024', 1),
('E-Commerce Platform', 'Full-stack e-commerce application with product management, cart functionality, and payment integration.', NULL, '["React", "Node.js", "MongoDB", "Stripe API"]', NULL, 'https://github.com/yourusername/ecommerce', '2024', 1),
('Task Management App', 'Collaborative task management application with real-time updates and team collaboration features.', NULL, '["React", "Firebase", "Tailwind CSS", "React Query"]', NULL, 'https://github.com/yourusername/taskapp', '2023', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- =========================================
-- Indexes untuk optimasi query
-- =========================================
CREATE INDEX IF NOT EXISTS idx_experiences_year ON experiences(year);
CREATE INDEX IF NOT EXISTS idx_projects_year ON projects(year);
CREATE INDEX IF NOT EXISTS idx_projects_featured ON projects(featured);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
