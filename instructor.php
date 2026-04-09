<?php
require_role('instructor');
$user = current_user();
?>

<h2>Instructor Dashboard</h2>
<p>Welcome, <?php echo e($user['name']); ?>. Upload and manage your notes and video lectures.</p>

<div class="card-grid">
    <a class="card-link" href="#">Upload Notes</a>
    <a class="card-link" href="#">Upload Videos</a>
    <a class="card-link" href="#">My Content</a>
    <a class="card-link" href="#">Profile</a>
</div>


