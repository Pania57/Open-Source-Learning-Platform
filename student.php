<?php
require_role('student');
$user = current_user();
?>

<h2>Student Dashboard</h2>
<p>Welcome, <?php echo e($user['name']); ?>. Browse notes and videos for your class.</p>

<div class="card-grid">
    <a class="card-link" href="#">Browse Notes</a>
    <a class="card-link" href="#">Watch Videos</a>
    <a class="card-link" href="#">My Downloads</a>
    <a class="card-link" href="#">Profile</a>
</div>


