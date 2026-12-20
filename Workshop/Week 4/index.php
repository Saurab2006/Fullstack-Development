<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';

$search = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
$filter = trim(is_string($_GET['filter'] ?? null) ? $_GET['filter'] : '');
$levels = ['Beginner', 'Intermediate', 'Advanced'];
if (!in_array($filter, $levels, true)) {
    $filter = '';
}
$page = max(1, (int) (is_scalar($_GET['page'] ?? null) ? $_GET['page'] : 1));
$perPage = 3;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM Course' . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT CourseID, CourseName, Description, CourseImage, CourseLevel, DurationWeeks FROM Course'
     . $whereSql . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biratnagar International College</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <img src="college-logo.png.jpeg" alt="College Logo">

        <div>
            <h1>Student Learning Resource Platform</h1>
            <p>Biratnagar International College</p>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#home">Home</a>
        <a href="#modules">Modules</a>
        <a href="#resources">Resources</a>
        <a href="add.php">Add Course</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <!-- Main Content -->
    <main>

        <div class="content">

            <!-- Home Section -->
            <section id="home">
                <h2>Welcome to the Learning Platform</h2>

                <p>
                    This platform helps students find module information,
                    learning materials and useful study resources.
                </p>

                <img
                    class="banner"
                    src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1200&q=80"
                    alt="Students learning together">
            </section>

            <!-- Course Modules -->
            <section id="modules">
                <h2>Course Modules</h2>
                <p>Modules for the current study period:</p>

                <div class="table-scroll">
                    <table>
                        <tr>
                            <th>Module</th>
                            <th>Module Name</th>
                            <th>Period</th>
                            <th>Level</th>
                            <th>Occurrence</th>
                        </tr>

                        <tr>
                            <td>5CS019</td>
                            <td>Object-Oriented Design and Programming</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>

                        <tr>
                            <td>5CS024</td>
                            <td>Collaborative Development</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>

                        <tr>
                            <td>5CS037</td>
                            <td>Concepts and Technologies of AI</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>

                        <tr>
                            <td>5CS045</td>
                            <td>Full Stack Development</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>

                        <tr>
                            <td>5CS046</td>
                            <td>Algorithms and Concurrency</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>

                        <tr>
                            <td>5CS048</td>
                            <td>Cloud Systems</td>
                            <td>OSEAI</td>
                            <td>ML1</td>
                            <td>5N</td>
                        </tr>
                    </table>
                </div>
            </section>

            <!-- Learning Resources -->
            <section id="resources">
                <h2>Learning Resources</h2>
                <p>Explore our available learning courses.</p>
                <p><a class="button" href="add.php">Add Course</a></p>
                <form class="course-search" method="get" action="index.php#resources">
                    <label for="q">Search courses</label>
                    <input id="q" type="search" name="q" placeholder="Course name" value="<?= escape($search) ?>">
                    <label for="filter">Level</label>
                    <select id="filter" name="filter">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $level): ?>
                            <option value="<?= escape($level) ?>" <?= $filter === $level ? 'selected' : '' ?>><?= escape($level) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php#resources">Reset</a>
                </form>
                <div class="course-container">
                <?php if (!$courses): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($courses as $course): ?>
                    <article class="course-card">
                        <?php if (!empty($course['CourseImage'])): ?>
                            <img src="<?= escape(courseImageUrl($course['CourseImage'])) ?>" <?= $course['CourseName'] === 'Web Development' ? 'onerror="this.onerror=null;this.src=\'images/web-development.svg\'"' : '' ?> alt="<?= escape($course['CourseName']) ?>">
                        <?php endif; ?>
                        <h3><?= escape($course['CourseName']) ?></h3>
                        <p><?= escape($course['Description']) ?></p>
                        <?php if (!empty($course['CourseLevel'])): ?>
                            <span class="course-level"><?= escape($course['CourseLevel']) ?></span>
                        <?php endif; ?>
                        <p>Duration: <?= $course['DurationWeeks'] !== null
                            ? escape($course['DurationWeeks']) . ((int) $course['DurationWeeks'] === 1 ? ' week' : ' weeks')
                            : 'Not set' ?></p>
                        <p><a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                           <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a></p>
                    </article>
                <?php endforeach; ?>
                </div>

                <nav class="pagination" aria-label="Course pages">
                    <?php for ($i = 1; $i <= $totalPages; $i++):
                        $query = http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]);
                    ?>
                        <a href="index.php?<?= escape($query) ?>#resources" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
                
                <h3>Useful Websites</h3>
                <ul>
                    <li><a href="https://www.w3schools.com/html/">HTML Tutorials</a></li>
                    <li><a href="https://www.w3schools.com/css/">CSS Tutorials</a></li>
                    <li><a href="https://www.w3schools.com/js/">JavaScript Tutorials</a></li>
                    <li><a href="https://www.khanacademy.org/">Khan Academy</a></li>
                </ul>
            </section>

            <!-- Video and Audio -->
            <section id="media">
                <h2>Video and Audio Learning</h2>

                <h3>Students Walking at the Campus</h3>

                <video controls>
                    <source
                        src="https://videos.pexels.com/video-files/7969427/7969427-uhd_2160_3840_30fps.mp4"
                        type="video/mp4">
                    Your browser does not support video.
                </video>

                <p>
                    A video showing students walking and spending time
                    on a college campus.
                </p>

                <h3>Study Audio</h3>

                <audio controls>
                    <source
                        src="https://www.learningcontainer.com/wp-content/uploads/2020/02/Kalimba.mp3"
                        type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </section>

            <!-- About -->
            <section id="about">
                <h2>About Us</h2>

                <p>
                    The Student Learning Resource Platform provides
                    students with easy access to course details,
                    useful websites and multimedia learning materials.
                </p>
            </section>

        </div>

        <!-- Sidebar -->
        <aside>
            <h2>Student Corner</h2>

            <img
                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80"
                alt="Students studying">

            <h3>Study Tips</h3>

            <ul>
                <li>Make a study timetable.</li>
                <li>Take notes during lessons.</li>
                <li>Practice coding every day.</li>
                <li>Ask questions when unsure.</li>
            </ul>

            <h3>Announcements</h3>

            <p>
                Keep up with your studies and course information.
            </p>
        </aside>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Biratnagar International College</p>
    </footer>

</body>
</html>
