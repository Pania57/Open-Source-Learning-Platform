<?php
/**
 * Script to create default users (Admin, Student, Instructor)
 * Run this file once: http://localhost/ler/create_users.php
 * Then delete this file for security!
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/UserRepository.php';

$pdo = get_db_connection();

// Default users to create
$users = [
    [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'admin123',
        'role' => 'admin'
    ],
    [
        'name' => 'John Student',
        'email' => 'student@example.com',
        'password' => 'student123',
        'role' => 'student'
    ],
    [
        'name' => 'Jane Instructor',
        'email' => 'instructor@example.com',
        'password' => 'instructor123',
        'role' => 'instructor'
    ]
];

echo "<!DOCTYPE html><html><head><title>Create Users</title>";
echo "<style>body{font-family:Arial,sans-serif;max-width:600px;margin:50px auto;padding:20px;}";
echo "h2{color:#2563eb;} .user{background:#f0f9ff;padding:15px;margin:10px 0;border-radius:8px;border-left:4px solid #2563eb;}";
echo ".success{background:#dcfce7;padding:15px;margin:10px 0;border-radius:8px;color:#166534;}";
echo ".error{background:#fee2e2;padding:15px;margin:10px 0;border-radius:8px;color:#b91c1c;}</style></head><body>";
echo "<h2>Create Default Users</h2>";

$created = 0;
$skipped = 0;

foreach ($users as $userData) {
    // Check if user already exists
    $existing = UserRepository::findByEmail($userData['email']);
    
    if ($existing) {
        echo "<div class='user'>";
        echo "<strong>User already exists:</strong><br>";
        echo "Email: <strong>{$userData['email']}</strong><br>";
        echo "Password: <strong>{$userData['password']}</strong><br>";
        echo "Role: <strong>" . ucfirst($userData['role']) . "</strong>";
        echo "</div>";
        $skipped++;
    } else {
        // Create user
        $hash = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role, status) 
             VALUES (:name, :email, :password, :role, :status)'
        );
        
        $success = $stmt->execute([
            'name'     => $userData['name'],
            'email'    => $userData['email'],
            'password' => $hash,
            'role'     => $userData['role'],
            'status'   => 'active',
        ]);
        
        if ($success) {
            echo "<div class='success'>";
            echo "✓ <strong>User created successfully!</strong><br>";
            echo "Email: <strong>{$userData['email']}</strong><br>";
            echo "Password: <strong>{$userData['password']}</strong><br>";
            echo "Role: <strong>" . ucfirst($userData['role']) . "</strong>";
            echo "</div>";
            $created++;
        } else {
            echo "<div class='error'>";
            echo "✗ Error creating user: {$userData['email']}";
            echo "</div>";
        }
    }
}

echo "<hr style='margin:30px 0;'>";
echo "<h3>Login Credentials Summary</h3>";
echo "<div style='background:#f9fafb;padding:20px;border-radius:8px;margin-top:20px;'>";
echo "<table style='width:100%;border-collapse:collapse;'>";
echo "<tr style='background:#e5e7eb;'><th style='padding:10px;text-align:left;'>Role</th><th style='padding:10px;text-align:left;'>Email</th><th style='padding:10px;text-align:left;'>Password</th></tr>";

foreach ($users as $userData) {
    echo "<tr style='border-bottom:1px solid #e5e7eb;'>";
    echo "<td style='padding:10px;'><strong>" . ucfirst($userData['role']) . "</strong></td>";
    echo "<td style='padding:10px;'>{$userData['email']}</td>";
    echo "<td style='padding:10px;'>{$userData['password']}</td>";
    echo "</tr>";
}

echo "</table>";
echo "</div>";

echo "<div style='background:#fef3c7;padding:15px;margin-top:20px;border-radius:8px;border-left:4px solid #f59e0b;'>";
echo "<strong>⚠️ IMPORTANT:</strong> Please delete this file (create_users.php) after creating users for security!";
echo "</div>";

echo "<p style='margin-top:30px;'><a href='index.php?page=login' style='background:#2563eb;color:#fff;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;'>Go to Login Page</a></p>";

echo "</body></html>";
?>

