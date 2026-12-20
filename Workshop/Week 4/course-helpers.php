<?php
function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function courseId() {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        header('Location: index.php#resources');
        exit;
    }
    return $id;
}
function findCourse($pdo, $id) {
    $stmt = $pdo->prepare('SELECT CourseID, CourseName, Description, CourseImage, CourseLevel, DurationWeeks FROM Course WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    $course = $stmt->fetch();
    if (!$course) {
        http_response_code(404);
        exit('Course not found.');
    }
    return $course;
}
function readCourseForm(&$errors) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = filter_var($_POST['weeks'] ?? '', FILTER_VALIDATE_INT);
    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Choose a course level.';
    }
    if ($weeks === false || $weeks < 1 || $weeks > 65535) {
        $errors[] = 'Duration must be a whole number of weeks from 1 to 65535.';
    }
    // Use character counts when mbstring is available.
    $length = function ($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); };
    if ($name === '' || $length($name) > 100) {
        $errors[] = 'Course name is required and must be at most 100 characters.';
    }
    if ($description === '' || $length($description) > 255) {
        $errors[] = 'Description is required and must be at most 255 characters.';
    }
    return [$name, $description, $level, $weeks];
}
function saveCourseImage(&$errors) {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES['image'];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Choose an image of at most 2 MB.';
        return null;
    }
    $info = getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) {
        $errors[] = 'Choose a JPG, PNG or WebP image.';
        return null;
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $filename)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $filename;
}

function courseImageUrl($image) {
    if (str_starts_with($image, 'https://')) {
        return $image;
    }
    return 'uploads/' . rawurlencode($image);
}
