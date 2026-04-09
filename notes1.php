<?php
require_role('admin');
require_once __DIR__ . '/database.php';

$pdo = get_db_connection();

// Approve / Reject action
if (isset($_GET['note_id'], $_GET['set_status'])) {
    $noteId = (int)$_GET['note_id'];
    $status = $_GET['set_status'] === 'approved' ? 'approved' : 'rejected';

    $stmt = $pdo->prepare('UPDATE notes SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $status, 'id' => $noteId]);

    header('Location: ' . BASE_URL . '/index.php?page=admin_notes');
    exit;
}

$stmt = $pdo->query(
    'SELECT n.id, n.title, n.status, n.created_at,
            c.name AS class_name, s.name AS subject_name, u.name AS instructor_name
     FROM notes n
     JOIN classes c ON n.class_id = c.id
     JOIN subjects s ON n.subject_id = s.id
     JOIN users u ON n.instructor_id = u.id
     ORDER BY n.created_at DESC'
);
$notes = $stmt->fetchAll();
?>

<h2>Approve Notes</h2>
<p>Approve or reject uploaded notes.</p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Class</th>
        <th>Subject</th>
        <th>Instructor</th>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($notes as $note): ?>
        <tr>
            <td><?php echo e($note['id']); ?></td>
            <td><?php echo e($note['title']); ?></td>
            <td><?php echo e($note['class_name']); ?></td>
            <td><?php echo e($note['subject_name']); ?></td>
            <td><?php echo e($note['instructor_name']); ?></td>
            <td><?php echo e($note['status']); ?></td>
            <td><?php echo e($note['created_at']); ?></td>
            <td>
                <a class="btn primary"
                   href="<?php echo BASE_URL; ?>/index.php?page=admin_notes&note_id=<?php echo (int)$note['id']; ?>&set_status=approved">
                    Approve
                </a>
                <a class="btn secondary"
                   href="<?php echo BASE_URL; ?>/index.php?page=admin_notes&note_id=<?php echo (int)$note['id']; ?>&set_status=rejected">
                    Reject
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


