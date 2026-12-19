<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LevelID, LengthWeeks, ImagePath, ThumbnailFile
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$errors      = [];
$title       = $course['Title'];
$description = $course['Description'];
$levelId     = (int) $course['LevelID'];
$lengthInput = (string) $course['LengthWeeks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelId     = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);
    $lengthInput = trim($_POST['length_weeks'] ?? '');
    $lengthWeeks = filter_var($lengthInput, FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }
    if ($lengthWeeks === false || $lengthWeeks < 1 || $lengthWeeks > 104) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 104.';
    }
    if ($levelId === false || $levelId < 1) {
        $errors[] = 'Please choose a valid level.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Level WHERE LevelID = :id');
        $check->execute(['id' => $levelId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing level.';
        }
    }

    // ---------- Secure image upload ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath  = null;
    $mime          = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description,
                     LevelID = :level, LengthWeeks = :length,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'level'       => $levelId,
                'length'      => $lengthWeeks,
                'thumbnail'   => $thumbnailFile, // NULL = keep the current image
                'id'          => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($course['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The levels for the dropdown
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$currentImage = courseImageSrc($course);

$pageTitle = 'Edit course - AbhiEdu';
require __DIR__ . '/header.php';
?>

<main class="page">
  <section>
    <h2>Edit course</h2>
    <?php
      $buttonText = 'Save changes';
      require __DIR__ . '/course_form.php';
    ?>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
