<?php
// upload_photo.php?number=T001 — staff upload a student's photo (Week 11).
// The photo is a FILE in uploads/photos/; the database stores only its name.
require_once __DIR__ . '/includes/require_staff.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/db_functions.php';

// ---------- A. Which student?
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}
$student = find_student($pdo, $number);
if ($student === false) {
    http_response_code(404);
    exit('No student has that number.');
}

$uploadError = '';

// ---------- B. Form sent? Token first, then: is there a file, is it small?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php';

    $maxBytes = 1024 * 1024;                                // 1 MB
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'Choose a photo to upload (JPG or PNG, up to 1 MB).';
    } elseif ($_FILES['photo']['size'] > $maxBytes) {
        $uploadError = 'The photo must be 1 MB or smaller.';
    }

    // ---------- C. What is REALLY inside? Never trust the name or the browser
    $extension = '';
    if ($uploadError === '') {
        $tmpFile = $_FILES['photo']['tmp_name'];
        $type = mime_content_type($tmpFile);                // reads the file itself
        if ($type === 'image/jpeg') {
            $extension = '.jpg';
        } elseif ($type === 'image/png') {
            $extension = '.png';
        } else {
            $uploadError = 'Only JPG or PNG photos are allowed.';
        }
    }
    if ($uploadError === '' && getimagesize($tmpFile) === false) {
        $uploadError = 'That file is not a real picture.';
    }

    // ---------- D. OUR random name, move the file, save the name
    if ($uploadError === '') {
        $newName = bin2hex(random_bytes(16)) . $extension;
        $target  = __DIR__ . '/uploads/photos/' . $newName;
        if (move_uploaded_file($tmpFile, $target)) {
            $sql = 'UPDATE students SET photo_file = :file WHERE student_id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':file', $newName);
            $stmt->bindValue(':id', $student['student_id'], PDO::PARAM_INT);
            $stmt->execute();
            header('Location: view_student.php?number=' . urlencode($number)
                   . '&photo=1');
            exit;
        }
        $uploadError = 'The photo could not be saved. Tell your teacher.';
    }
}

$pageTitle = 'Upload photo';
include __DIR__ . '/includes/header.php';
?>
<h1>Photo for <?= htmlspecialchars($student['full_name']) ?></h1>
<p class="hint">JPG or PNG, up to 1 MB.
    Synthetic pictures only — never a real person.</p>

<?php if ($uploadError !== ''): ?>
    <p class="error"><?= htmlspecialchars($uploadError) ?></p>
<?php endif; ?>

<form action="upload_photo.php?number=<?= urlencode($number) ?>"
      method="post" enctype="multipart/form-data">
    <?php include __DIR__ . '/includes/csrf_field.php'; ?>

    <label for="photo">Photo</label>
    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">

    <p><button type="submit">Upload</button>
       <a href="view_student.php?number=<?= urlencode($number) ?>">Cancel</a></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
