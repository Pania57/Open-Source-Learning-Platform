<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

$page = $_GET['page'] ?? 'home';

// Simple routing
switch ($page) {
    case 'login':
        $view = 'login.php';
        $title = 'Login';
        break;
    case 'register':
        $view = 'register.php';
        $title = 'Register';
        break;
    case 'logout':
        // Proper logout - clear session data
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Unset all session variables
        $_SESSION = array();
        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        // Destroy the session
        session_destroy();
        // Redirect to login page
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    case 'dashboard':
        require_login();
        $user = current_user();
        $role = $user['role'] ?? 'student';
        // Redirect to role-specific dashboard
        if ($role === 'admin') {
            $view = 'admin.php';
        } elseif ($role === 'instructor') {
            $view = 'instructor.php';
        } else {
            $view = 'student.php';
        }
        $title = 'Dashboard';
        break;
    // Admin pages
    case 'admin_users':
        require_role('admin');
        $view = 'users1.php';
        $title = 'Manage Users';
        break;
    case 'admin_notes':
        require_role('admin');
        $view = 'notes1.php';
        $title = 'Approve Notes';
        break;
    // Instructor pages
    case 'instructor_notes':
        require_role('instructor');
        $view = 'notes2.php';
        $title = 'My Notes';
        break;
    // Student pages
    case 'student_notes':
        require_role('student');
        $view = 'notes3.php';
        $title = 'Browse Notes';
        break;
    default:
        $view = 'home.php';
        $title = 'E-Learning Home';
        break;
}

include __DIR__ . '/header.php';
include __DIR__ . '/' . $view;
include __DIR__ . '/footer.php';


