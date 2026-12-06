<?php
require_once __DIR__ . '/functions.php';
// Task 2: Store repeated course content in a PHP array
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer displaying web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Artificial Intelligence",
        "description" => "Learn the basic concepts and technologies of AI.",
        "image" => "https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600",
        "alt" => "Artificial intelligence technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Cloud Systems",
        "description" => "Understand cloud computing and online services.",
        "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=600",
        "alt" => "Cloud computing network",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];


// Task 3: Use built-in array functions
// 3.1 Filter beginner courses
$beginnerCourses = array_filter(
    $featuredCourses,
    fn($course) => $course["category"]["Level"] === "Beginner"
);
// 3.2 Map courses into summary lines
$courseSummaries = array_map(
    fn($course) => $course["title"] . " (" .
        $course["category"]["Length"] . ")",
    $featuredCourses
);
// 3.3 Calculate total study time
$totalWeeks = array_reduce(
    $featuredCourses,
    fn($total, $course) =>
        $total + (int) $course["category"]["Length"],
    0
);
// Task 4: Use reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
        <a href="#beginner">Beginner Courses</a>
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

                <p>Explore our available learning courses:</p>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course["image"]); ?>"
                                alt="<?php echo htmlspecialchars($course["alt"]); ?>">

                            <h3>
                                <?php echo htmlspecialchars($course["title"]); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course["description"]); ?>
                            </p>

                            <span>
                                <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                            </span>

                            <p>
                                Duration:
                                <?php echo htmlspecialchars(
                                    formatDuration((int) $course["category"]["Length"])
                                ); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

                <h3>Useful Websites</h3>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/html/">HTML Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/">CSS Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/js/">JavaScript Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/">Khan Academy</a>
                    </li>
                </ul>

            </section>


            <!-- Beginner Courses: array_filter -->
            <section id="beginner">

                <h2>Beginner Courses</h2>

                <p>Courses suitable for beginner students:</p>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course["image"]); ?>"
                                alt="<?php echo htmlspecialchars($course["alt"]); ?>">

                            <h3>
                                <?php echo htmlspecialchars($course["title"]); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course["description"]); ?>
                            </p>

                            <span>Beginner</span>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Course at a Glance: array_map -->
            <section id="course-summary">

                <h2>Course at a Glance</h2>

                <p>Quick overview of all available courses:</p>

                <ul class="summary-list">

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?php echo htmlspecialchars($summary); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- Total Study Time: array_reduce -->
            <section id="total-time">

                <h2>Total Study Time</h2>

                <p class="total-weeks">

                    Total study time:
                    <strong>
                        <?php echo $totalWeeks; ?> weeks
                    </strong>

                </p>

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
