<?php
/**
 * Script to create an admin user
 * Run this file once: http://localhost/ler/create_admin.php
 * Then delete this file for security!
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

// Default admin credentials (change these!)
$adminName = 'Admin';
$adminEmail = 'admin@example.com';
$adminPassword = 'admin123'; // CHANGE THIS PASSWORD!

$pdo = get_db_connection();

// Check if admin already exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND role = "admin"');
$stmt->execute(['email' => $adminEmail]);
$existing = $stmt->fetch();

if ($existing) {
    echo "<h2>Admin user already exists!</h2>";
    echo "<p>Email: {$adminEmail}</p>";
    echo "<p>If you forgot the password, you can reset it in the database or delete this user and run this script again.</p>";
} else {
    // Create admin user
    $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare(
        'INSERT INTO users (name, email, password, role, status) 
         VALUES (:name, :email, :password, :role, :status)'
    );
    
    $success = $stmt->execute([
        'name'     => $adminName,
        'email'    => $adminEmail,
        'password' => $hash,
        'role'     => 'admin',
        'status'   => 'active',
    ]);
    
    if ($success) {
        echo "<h2>Admin user created successfully!</h2>";
        echo "<p><strong>Email:</strong> {$adminEmail}</p>";
        echo "<p><strong>Password:</strong> {$adminPassword}</p>";
        echo "<p style='color: red;'><strong>IMPORTANT:</strong> Please delete this file (create_admin.php) after logging in!</p>";
        echo "<p><a href='index.php?page=login'>Go to Login Page</a></p>";
    } else {
        echo "<h2>Error creating admin user!</h2>";
        echo "<p>Please check your database connection and try again.</p>";
    }
}
?>

