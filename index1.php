<?php
require_login();
$user = current_user();
$role = $user['role'] ?? 'student';

// Redirect to role-specific dashboard
if ($role === 'admin') {
    include __DIR__ . '/admin.php';
} elseif ($role === 'instructor') {
    include __DIR__ . '/instructor.php';
} else {
    include __DIR__ . '/student.php';
}
?>



