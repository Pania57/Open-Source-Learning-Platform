-- Create default admin user
-- Password: admin123 (you should change this after first login)

USE elearning_core;

INSERT INTO users (name, email, password, role, status) 
VALUES (
    'Admin User',
    'admin@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'admin',
    'active'
);

-- Note: The password hash above is for 'admin123'
-- To create your own password hash, you can use PHP:
-- echo password_hash('your_password', PASSWORD_DEFAULT);

