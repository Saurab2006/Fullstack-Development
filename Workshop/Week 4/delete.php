<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';
$id = courseId();
$course = findCourse($pdo, $id);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        header('Location: index.php#resources');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
require __DIR__ . '/form-header.php';
?>
<h2>Delete Course</h2>
<?php if ($error): ?><p class="errors"><?= escape($error) ?></p><?php endif; ?>
<p>Are you sure you want to delete <strong><?= escape($course['CourseName']) ?></strong>?</p>
<form method="post">
<button type="submit">Yes, delete</button>
<a href="index.php#resources">Cancel</a>
</form>
<?php require __DIR__ . '/form-footer.php'; ?>