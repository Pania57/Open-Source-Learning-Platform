<?php
require_role('admin');
$user = current_user();
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo e($user['name']); ?>. From here you will manage students, instructors, classes, subjects and content.</p>

<div class="card-grid">
    <a class="card-link" href="#">Manage Students</a>
    <a class="card-link" href="#">Manage Instructors</a>
    <a class="card-link" href="#">Manage Classes &amp; Subjects</a>
    <a class="card-link" href="#">Approve Notes &amp; Videos</a>
    <a class="card-link" href="#">Activity Logs</a>
    <a class="card-link" href="#">Website Settings</a>
</div>


