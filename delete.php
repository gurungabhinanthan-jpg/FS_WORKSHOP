<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, ThumbnailFile FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$error = '';

// Deleting only happens on a POST request (the "Yes, delete" button),
// never from a plain link.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // Remove the image file too
        if (!empty($course['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

$pageTitle = 'Delete course - AbhiEdu';
require __DIR__ . '/header.php';
?>

<main class="page">
  <section>
    <h2>Delete course</h2>

    <?php if ($error): ?>
      <p class="error"><?= h($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
      <strong><?= h($course['Title']) ?></strong>?</p>

    <form method="post">
      <button type="submit" class="danger">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
