<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';
require __DIR__ . '/image-link.php';
$id = courseId();
$course = findCourse($pdo, $id);
$name = $course['CourseName'];
$description = $course['Description'];
$level = $course['CourseLevel'] ?? '';
$weeks = $course['DurationWeeks'] ?? '';
$errors = [];
$imageLink = str_starts_with($course['CourseImage'] ?? '', 'https://') ? $course['CourseImage'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$name, $description, $level, $weeks] = readCourseForm($errors);
    $imageLink = readImageLink($errors);
    $newImage = $imageLink !== '' ? $imageLink : (!$errors ? saveCourseImage($errors) : null);
    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE Course SET CourseName = :name, Description = :description, CourseImage = :image, CourseLevel = :level, DurationWeeks = :weeks WHERE CourseID = :id');
        $stmt->execute(['name' => $name, 'description' => $description, 'image' => $newImage ?? $course['CourseImage'], 'level' => $level, 'weeks' => $weeks, 'id' => $id]);
        header('Location: index.php#resources');
        exit;
    }
}
$button = 'Save changes';
require __DIR__ . '/form-header.php';
?>
<h2>Edit Course</h2>
<?php require __DIR__ . '/course-form.php'; require __DIR__ . '/form-footer.php'; ?>
