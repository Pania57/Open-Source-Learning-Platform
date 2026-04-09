<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($title) ? e($title) : 'E-Learning'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            <a href="<?php echo BASE_URL; ?>/index.php">eLEARNING</a>
        </div>
        <nav class="main-nav">
            <a href="<?php echo BASE_URL; ?>/index.php">HOME</a>
            <a href="<?php echo BASE_URL; ?>/index.php">ABOUT</a>
            <a href="<?php echo BASE_URL; ?>/index.php?page=student_notes">COURSES</a>
            <a href="<?php echo BASE_URL; ?>/index.php?page=dashboard">PAGES</a>
            <a href="<?php echo BASE_URL; ?>/index.php">CONTACT</a>
            <?php if (!is_logged_in()): ?>
                <a href="<?php echo BASE_URL; ?>/index.php?page=register" class="btn-header">Get Started →</a>
            <?php else: ?>
                <?php $navUser = current_user(); ?>
                <?php if ($navUser): ?>
                    <span class="nav-welcome">Welcome, <?php echo e($navUser['name']); ?></span>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=dashboard">Dashboard</a>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=logout">Logout</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="site-main">
<?php 
// Don't add container for home page (full-width hero section)
if (!isset($view) || $view !== 'home.php'): 
?>
    <div class="container">
<?php endif; ?>


