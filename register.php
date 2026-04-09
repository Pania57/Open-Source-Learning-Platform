<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/UserRepository.php';

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/index.php?page=dashboard');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'student';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!in_array($role, ['student', 'instructor'], true)) {
        $error = 'Invalid role selected.';
    } elseif (UserRepository::findByEmail($email)) {
        $error = 'This email is already registered.';
    } else {
        $userId = UserRepository::create($name, $email, $password, $role);
        if ($userId) {
            $success = 'Account created. You can now log in.';
        } else {
            $error = 'Unable to create account. Please try again.';
        }
    }
}
?>

<h2>Register</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo e($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert" style="background:#dcfce7;color:#166534;"><?php echo e($success); ?></div>
<?php endif; ?>

<form method="post" class="form-card">
    <label>
        Name
        <input type="text" name="name" required value="<?php echo isset($name) ? e($name) : ''; ?>">
    </label>
    <label>
        Email
        <input type="email" name="email" required value="<?php echo isset($email) ? e($email) : ''; ?>">
    </label>
    <label>
        Password
        <input type="password" name="password" required>
    </label>
    <label>
        Role
        <select name="role" required>
            <option value="student">Student</option>
            <option value="instructor">Instructor</option>
        </select>
    </label>
    <button type="submit" class="btn primary">Create Account</button>
</form>


