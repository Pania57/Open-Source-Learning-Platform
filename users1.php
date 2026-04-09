<?php
require_role('admin');
require_once __DIR__ . '/database.php';

$pdo = get_db_connection();

// Simple toggle status action
if (isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $stmt = $pdo->prepare('UPDATE users SET status = IF(status = "active","blocked","active") WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: ' . BASE_URL . '/index.php?page=admin_users');
    exit;
}

$stmt = $pdo->query('SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>

<h2>Manage Users</h2>
<p>View and block/unblock students, instructors, and admins.</p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo e($user['id']); ?></td>
            <td><?php echo e($user['name']); ?></td>
            <td><?php echo e($user['email']); ?></td>
            <td><?php echo e(ucfirst($user['role'])); ?></td>
            <td><?php echo e($user['status']); ?></td>
            <td>
                <?php if ((int)$user['id'] !== (int)current_user()['id']): ?>
                    <a class="btn secondary"
                       href="<?php echo BASE_URL; ?>/index.php?page=admin_users&toggle_id=<?php echo (int)$user['id']; ?>">
                        <?php echo $user['status'] === 'active' ? 'Block' : 'Unblock'; ?>
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


