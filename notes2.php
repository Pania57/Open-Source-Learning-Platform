<?php
require_role('instructor');
require_once __DIR__ . '/database.php';

$pdo = get_db_connection();
$instructor = current_user();
$error = '';
$success = '';

// Load classes and subjects for dropdowns
$classes = $pdo->query('SELECT id, name FROM classes ORDER BY id')->fetchAll();
$subjects = [];
if (!empty($classes)) {
    $firstClassId = $classes[0]['id'];
    $stmt = $pdo->prepare('SELECT id, name FROM subjects WHERE class_id = :class_id ORDER BY name');
    $stmt->execute(['class_id' => $firstClassId]);
    $subjects = $stmt->fetchAll();
}

// Handle file upload + save note
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $classId = (int)($_POST['class_id'] ?? 0);
    $subjectId = (int)($_POST['subject_id'] ?? 0);

    if ($title === '' || $classId <= 0 || $subjectId <= 0 || empty($_FILES['file']['name'])) {
        $error = 'Please fill all required fields and choose a file.';
    } else {
        $allowedExt = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $fileName = $_FILES['file']['name'];
        $fileTmp = $_FILES['file']['tmp_name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt, true)) {
            $error = 'Invalid file type. Allowed: pdf, doc, docx, jpg, jpeg, png.';
        } else {
            if (!is_dir(UPLOAD_NOTES_DIR)) {
                mkdir(UPLOAD_NOTES_DIR, 0777, true);
            }

            $newName = uniqid('note_') . '.' . $ext;
            $targetPath = UPLOAD_NOTES_DIR . '/' . $newName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $relativePath = '/notes/' . $newName;
                $stmt = $pdo->prepare(
                    'INSERT INTO notes (title, description, class_id, subject_id, file_path, instructor_id, status)
                     VALUES (:title, :description, :class_id, :subject_id, :file_path, :instructor_id, :status)'
                );
                $ok = $stmt->execute([
                    'title'         => $title,
                    'description'   => $description,
                    'class_id'      => $classId,
                    'subject_id'    => $subjectId,
                    'file_path'     => $relativePath,
                    'instructor_id' => $instructor['id'],
                    'status'        => 'pending',
                ]);

                if ($ok) {
                    $success = 'Note uploaded successfully and is pending approval.';
                } else {
                    $error = 'Unable to save note.';
                }
            } else {
                $error = 'Error uploading file.';
            }
        }
    }
}

// Load instructor notes
$stmt = $pdo->prepare(
    'SELECT n.*, c.name AS class_name, s.name AS subject_name 
     FROM notes n
     JOIN classes c ON n.class_id = c.id
     JOIN subjects s ON n.subject_id = s.id
     WHERE n.instructor_id = :instructor_id
     ORDER BY n.created_at DESC'
);
$stmt->execute(['instructor_id' => $instructor['id']]);
$notes = $stmt->fetchAll();
?>

<h2>My Notes</h2>
<p>Upload notes for students. Files will be available after admin approval.</p>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo e($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert" style="background:#dcfce7;color:#166534;"><?php echo e($success); ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-card" style="margin-bottom:1.5rem;">
    <label>
        Title
        <input type="text" name="title" required>
    </label>
    <label>
        Description
        <input type="text" name="description">
    </label>
    <label>
        Class
        <select name="class_id" required>
            <option value="">Select class</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?php echo (int)$c['id']; ?>"><?php echo e($c['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Subject
        <select name="subject_id" required>
            <option value="">Select subject</option>
            <?php foreach ($subjects as $s): ?>
                <option value="<?php echo (int)$s['id']; ?>"><?php echo e($s['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        File (PDF, DOC, Image)
        <input type="file" name="file" required>
    </label>
    <button type="submit" class="btn primary">Upload Note</button>
</form>

<h3>Your Uploaded Notes</h3>
<table class="table">
    <thead>
    <tr>
        <th>Title</th>
        <th>Class</th>
        <th>Subject</th>
        <th>Status</th>
        <th>Uploaded</th>
        <th>File</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($notes as $note): ?>
        <tr>
            <td><?php echo e($note['title']); ?></td>
            <td><?php echo e($note['class_name']); ?></td>
            <td><?php echo e($note['subject_name']); ?></td>
            <td><?php echo e($note['status']); ?></td>
            <td><?php echo e($note['created_at']); ?></td>
            <td>
                <a href="<?php echo UPLOAD_NOTES_URL . $note['file_path']; ?>" target="_blank">View</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


