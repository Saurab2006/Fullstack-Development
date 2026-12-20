<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';
$errors = [];
$name = $description = $level = $weeks = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$name, $description, $level, $weeks] = readCourseForm($errors);
    $image = !$errors ? saveCourseImage($errors) : null;
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO Course (CourseName, Description, CourseImage, CourseLevel, DurationWeeks) VALUES (:name, :description, :image, :level, :weeks)');
        $stmt->execute(['name' => $name, 'description' => $description, 'image' => $image, 'level' => $level, 'weeks' => $weeks]);
        header('Location: index.php#resources');
        exit;
    }
}
$button = 'Add course';
require __DIR__ . '/form-header.php';
?>
<h2>Add Course</h2>
<?php require __DIR__ . '/course-form.php'; require __DIR__ . '/form-footer.php'; ?>
