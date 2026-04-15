CREATE DATABASE IF NOT EXISTS db_actividades CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_actividades;

CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    created_at DATETIME,
    deleted_at DATETIME DEFAULT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    team_id INT DEFAULT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at DATETIME,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL
);

CREATE TABLE columns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at DATETIME,
    deleted_at DATETIME DEFAULT NULL
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    column_id INT DEFAULT NULL,
    assigned_user_id INT DEFAULT NULL,
    assigned_team_id INT DEFAULT NULL,
    priority ENUM('High','Medium','Low') DEFAULT 'Medium',
    pr_link VARCHAR(255) DEFAULT NULL,
    start_date DATE DEFAULT NULL,
    start_time TIME DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    end_time TIME DEFAULT NULL,
    parent_task_id INT DEFAULT NULL,
    created_by INT NOT NULL,
    created_at DATETIME,
    updated_at DATETIME DEFAULT NULL,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (column_id) REFERENCES columns(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_team_id) REFERENCES teams(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_task_id) REFERENCES tasks(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at DATETIME,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    created_at DATETIME,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
);

CREATE TABLE task_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    created_at DATETIME,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
);

INSERT INTO teams (name, created_at) VALUES ('Equipo General', NOW());
INSERT INTO columns (name, sort_order, created_at) VALUES ('Por hacer', 1, NOW()), ('En progreso', 2, NOW()), ('Finalizado', 3, NOW());

-- Reemplace el hash de contraseña por uno generado con PHP.
-- Ejemplo de contraseña: admin123
-- Ejemplo de hash generado con password_hash('admin123', PASSWORD_DEFAULT):
-- $2y$10$e0NRz0N5XnZOWFPAhXfGe.Nfe7PzF7nXHHmL8cGBuj5N3O3TjL0KS

INSERT INTO users (name, email, password, team_id, role, created_at) VALUES ('Administrador', 'admin@local', '$2y$10$e0NRz0N5XnZOWFPAhXfGe.Nfe7PzF7nXHHmL8cGBuj5N3O3TjL0KS', 1, 'admin', NOW());

/*
Instrucciones:
1. Ejecute este script en MySQL.
2. Si desea cambiar la contraseña del administrador, reemplace el valor hash anterior.
3. Ajuste las credenciales en config/database.php si es necesario.
*/
