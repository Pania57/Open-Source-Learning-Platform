<?php
require_role('student');
require_once __DIR__ . '/database.php';

$pdo = get_db_connection();
$classId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$subjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

// Load classes
$classes = $pdo->query('SELECT id, name FROM classes ORDER BY id')->fetchAll();

// Load subjects for selected class (or first one)
$subjects = [];
if ($classId === 0 && !empty($classes)) {
    $classId = $classes[0]['id'];
}
if ($classId > 0) {
    $stmt = $pdo->prepare('SELECT id, name FROM subjects WHERE class_id = :class_id ORDER BY name');
    $stmt->execute(['class_id' => $classId]);
    $subjects = $stmt->fetchAll();
}

if ($subjectId === 0 && !empty($subjects)) {
    $subjectId = $subjects[0]['id'];
}

// Load approved notes
$notes = [];
if ($classId > 0 && $subjectId > 0) {
    $stmt = $pdo->prepare(
        'SELECT n.*, u.name AS instructor_name
         FROM notes n
         JOIN users u ON n.instructor_id = u.id
         WHERE n.class_id = :class_id
           AND n.subject_id = :subject_id
           AND n.status = "approved"
         ORDER BY n.created_at DESC'
    );
    $stmt->execute([
        'class_id'   => $classId,
        'subject_id' => $subjectId,
    ]);
    $notes = $stmt->fetchAll();
}
?>

<h2>Browse Notes</h2>
<p>Select class and subject to view approved notes.</p>

<form method="get" class="form-card" style="margin-bottom:1.5rem;">
    <input type="hidden" name="page" value="student_notes">
    <label>
        Class
        <select name="class_id" onchange="this.form.submit()">
            <?php foreach ($classes as $c): ?>
                <option value="<?php echo (int)$c['id']; ?>" <?php echo $classId === (int)$c['id'] ? 'selected' : ''; ?>>
                    <?php echo e($c['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Subject
        <select name="subject_id" onchange="this.form.submit()">
            <?php foreach ($subjects as $s): ?>
                <option value="<?php echo (int)$s['id']; ?>" <?php echo $subjectId === (int)$s['id'] ? 'selected' : ''; ?>>
                    <?php echo e($s['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
</form>

<table class="table">
    <thead>
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Instructor</th>
        <th>File</th>
        <th>Uploaded</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($notes as $note): ?>
        <tr>
            <td><?php echo e($note['title']); ?></td>
            <td><?php echo e($note['description']); ?></td>
            <td><?php echo e($note['instructor_name']); ?></td>
            <td><a href="<?php echo UPLOAD_NOTES_URL . $note['file_path']; ?>" target="_blank">Download</a></td>
            <td><?php echo e($note['created_at']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


