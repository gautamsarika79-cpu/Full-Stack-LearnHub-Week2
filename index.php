
<?php
// Load reusable PHP functions.
require_once 'functions.php';
require_once 'functions.php'; // Testing require_once: no duplicate function error.

// FEATURED COURSES ARRAY
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and web design fundamentals to build modern websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer displaying programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Understand SQL, database management, relationships and data organization.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database and computer technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],
    [
        "title" => "Academic Writing",
        "description" => "Improve essay writing, referencing, research and communication skills.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=600",
        "alt" => "Notebook and pen for academic writing",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Develop problem-solving skills through algebra, statistics and calculations.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Mathematical equations written on a board",
        "category" => [
            "Level" => "Advanced",
            "Length" => 4
        ]
    ]
];

// TASK 3: BUILT-IN ARRAY FUNCTIONS

// Keep only Beginner courses.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create course summaries.
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time.
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="LearnHub provides free courses, study materials and educational resources for students.">

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header" id="home">
        <div class="container header-container">

            <a href="#home" class="brand">
                <span class="brand-icon">📚</span>
                <div>
                    <h1>LearnHub</h1>
                    <p>Learn Today, Lead Tomorrow</p>
                </div>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#media">Media</a></li>
                    <li><a href="#announcements">News</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

        </div>
    </header>


    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container hero-container">

            <div class="hero-content">

                <span class="eyebrow">
                    YOUR LEARNING JOURNEY STARTS HERE
                </span>

                <h2>
                    Discover Knowledge.
                    <br>
                    Build Your <span>Future.</span>
                </h2>

                <p>
                    Explore quality educational resources, online courses,
                    tutorials and study materials designed to help you
                    achieve academic success.
                </p>

                <div class="hero-buttons">
                    <a href="#courses" class="btn btn-primary">
                        Explore Courses →
                    </a>

                    <a href="#resources" class="btn btn-outline">
                        Browse Resources
                    </a>
                </div>

            </div>

            <figure class="hero-image">

                <img
                    src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=900"
                    alt="Books arranged in a university library">

                <figcaption>
                    Knowledge is the foundation of success.
                </figcaption>

            </figure>

        </div>
    </section>


    <!-- MAIN LAYOUT -->
    <div class="container main-layout">

        <main>

            <!-- INTRODUCTION -->
            <section class="intro section-spacing">

                <span class="section-label">
                    WELCOME TO LEARNHUB
                </span>

                <h2>Everything You Need to Learn in One Place</h2>

                <p>
                    LearnHub is a student-focused educational platform
                    providing easy access to academic resources,
                    learning materials and multimedia tutorials.
                    Our goal is to make learning accessible,
                    organized and enjoyable for everyone.
                </p>

            </section>


            <!-- COURSES SECTION -->
            <section class="section-spacing" id="courses">

                <div class="section-heading">

                    <div>
                        <span class="section-label">
                            EXPLORE AND LEARN
                        </span>

                        <h2>Popular Courses</h2>
                    </div>

                    <a href="#resources" class="text-link">
                        Explore resources →
                    </a>

                </div>


                <!-- TASK 2: FOREACH LOOP -->
                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <div class="card-content">

                                <span class="course-category">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p>
                                    <strong>Duration:</strong>
                                    <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                </p>

                                <a href="#resources">
                                    Explore course →
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- TASK 3.1: ARRAY_FILTER -->
            <section class="section-spacing">

                <div class="section-heading">

                    <div>
                        <span class="section-label">
                            START YOUR JOURNEY
                        </span>

                        <h2>Beginner Courses</h2>
                    </div>

                </div>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <div class="card-content">

                                <span class="course-category">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p>
                                    <strong>Duration:</strong>
                                    <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                </p>

                                <a href="#resources">
                                    Explore course →
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- TASK 3.2: ARRAY_MAP -->
            <section class="section-spacing">

                <div class="section-heading">

                    <div>
                        <span class="section-label">
                            COURSE INFORMATION
                        </span>

                        <h2>Course at a Glance</h2>
                    </div>

                </div>

                <div class="resource-card">

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li>
                                <?= htmlspecialchars($summary) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            </section>


            <!-- TASK 3.3: ARRAY_REDUCE -->
            <section class="section-spacing">

                <div class="resource-card">

                    <span class="section-label">
                        TOTAL LEARNING TIME
                    </span>

                    <h2>
                        Total Study Time:
                        <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                    </h2>

                    <p>
                        This is the combined duration of all
                        <?= count($featuredCourses) ?> featured courses.
                    </p>

                </div>

            </section>


            <!-- RESOURCES SECTION -->
            <section class="section-spacing" id="resources">

                <div class="section-heading">

                    <div>
                        <span class="section-label">
                            STUDY SMARTER
                        </span>

                        <h2>Learning Resources</h2>
                    </div>

                </div>

                <div class="resource-grid">

                    <article class="resource-card">

                        <div class="resource-icon">💻</div>

                        <h3>Web Development Starter Pack</h3>

                        <p>
                            Begin your web development journey
                            with these essential learning materials.
                        </p>

                        <ul>
                            <li>HTML5 fundamentals</li>
                            <li>CSS Flexbox and Grid</li>
                            <li>Responsive web design</li>
                            <li>Website development exercises</li>
                        </ul>

                        <a href="https://developer.mozilla.org/en-US/docs/Learn"
                           target="_blank" rel="noopener">
                            Start learning →
                        </a>

                    </article>


                    <article class="resource-card">

                        <div class="resource-icon">📖</div>

                        <h3>Lecture Notes</h3>

                        <p>
                            Helpful references for your studies.
                        </p>

                        <ul>

                            <li>
                                <a href="https://www.w3schools.com/html/"
                                   target="_blank" rel="noopener">
                                    HTML Tutorials
                                </a>
                            </li>

                            <li>
                                <a href="https://www.w3schools.com/css/"
                                   target="_blank" rel="noopener">
                                    CSS Tutorials
                                </a>
                            </li>

                            <li>
                                <a href="https://developer.mozilla.org/"
                                   target="_blank" rel="noopener">
                                    MDN Documentation
                                </a>
                            </li>

                        </ul>

                    </article>


                    <article class="resource-card">

                        <div class="resource-icon">✍️</div>

                        <h3>Practice Platforms</h3>

                        <p>
                            Improve your skills with practical exercises.
                        </p>

                        <ol>

                            <li>
                                <a href="https://codepen.io/"
                                   target="_blank" rel="noopener">
                                    CodePen
                                </a>
                            </li>

                            <li>
                                <a href="https://flexboxfroggy.com/"
                                   target="_blank" rel="noopener">
                                    Flexbox Froggy
                                </a>
                            </li>

                            <li>
                                <a href="https://cssgridgarden.com/"
                                   target="_blank" rel="noopener">
                                    Grid Garden
                                </a>
                            </li>

                        </ol>

                    </article>

                </div>

            </section>


            <!-- STUDY TIPS -->
            <section class="study-banner section-spacing">

                <div>

                    <span class="section-label">
                        STUDENT SUCCESS
                    </span>

                    <h2>Small Steps, Big Achievements</h2>

                    <p>
                        Consistent learning and regular practice
                        are the keys to academic success.
                    </p>

                </div>

                <div class="study-tip">
                    <span>🎯</span>
                    <h3>Set Goals</h3>
                    <p>Create achievable daily learning targets.</p>
                </div>

                <div class="study-tip">
                    <span>📅</span>
                    <h3>Stay Organized</h3>
                    <p>Manage your study time effectively.</p>
                </div>

                <div class="study-tip">
                    <span>💡</span>
                    <h3>Keep Practicing</h3>
                    <p>Practice regularly to strengthen your skills.</p>
                </div>

            </section>


            <!-- MULTIMEDIA SECTION -->
            <section class="section-spacing" id="media">

                <div class="section-heading">

                    <div>
                        <span class="section-label">
                            WATCH AND LISTEN
                        </span>

                        <h2>Multimedia Learning</h2>
                    </div>

                </div>

                <div class="media-grid">

                    <!-- EDUCATIONAL VIDEO -->
                    <article class="media-card">

                        <div class="media-heading">

                            <span>🎬</span>

                            <div>
                                <h3>Effective Study Techniques</h3>
                                <p>
                                    Learn how to remember information better.
                                </p>
                            </div>

                        </div>

                        <video controls preload="metadata"
                               playsinline width="100%">

                            <source
                                src="https://sites.dartmouth.edu/teachingsciencefellows/files/2020/09/TSF-Study-Tips-Videos-Retrieval.mp4"
                                type="video/mp4">

                            Your browser does not support HTML5 video.

                        </video>

                        <p class="media-caption">
                            Learn about retrieval practice and self-testing
                            to improve your learning.
                        </p>

                        <p>
                            <a
                                href="https://sites.dartmouth.edu/teachingsciencefellows/files/2020/09/TSF-Study-Tips-Videos-Retrieval.mp4"
                                target="_blank" rel="noopener">
                                Open video directly →
                            </a>
                        </p>

                    </article>


                    <!-- STUDY MUSIC AUDIO -->
                    <article class="media-card">

                        <div class="media-heading">

                            <span>🎧</span>

                            <div>
                                <h3>Study Motivation</h3>
                                <p>
                                    Positive background music for study sessions.
                                </p>
                            </div>

                        </div>

                        <div class="audio-content">

                            <span class="audio-icon">🎵</span>

                            <h4>Educational Learning Music</h4>

                            <p>
                                Stay focused, relaxed and motivated.
                            </p>

                            <audio controls preload="metadata">

                                <source
                                    src="audio/study-motivation.mp3"
                                    type="audio/mpeg">

                                Your browser does not support HTML5 audio.

                            </audio>

                            <p class="audio-note">
                                Take a moment, focus and keep learning!
                            </p>

                        </div>

                    </article>

                </div>

            </section>

        </main>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <section class="sidebar-card" id="announcements">

                <span class="section-label">
                    LATEST UPDATES
                </span>

                <h2>Announcements</h2>

                <article class="announcement">

                    <span class="announcement-date">
                        DEC 05, 2026
                    </span>

                    <h3>Workshop Submission</h3>

                    <p>Week 1 workshop submissions are due.</p>

                </article>

                <article class="announcement">

                    <span class="announcement-date">
                        DEC 12, 2026
                    </span>

                    <h3>New Database Module</h3>

                    <p>Explore new database learning materials.</p>

                </article>

                <article class="announcement">

                    <span class="announcement-date">
                        DEC 20, 2026
                    </span>

                    <h3>Revision Week</h3>

                    <p>Prepare for upcoming academic assessments.</p>

                </article>

            </section>


            <section class="sidebar-card">

                <span class="section-label">
                    QUICK ACCESS
                </span>

                <h2>Quick Links</h2>

                <ul class="quick-links">
                    <li><a href="#courses">📚 Browse Courses</a></li>
                    <li><a href="#resources">📄 Study Materials</a></li>
                    <li><a href="#media">🎥 Video Lessons</a></li>
                    <li><a href="#contact">✉ Contact Us</a></li>
                </ul>

            </section>


            <section class="sidebar-quote">

                <span>❝</span>

                <p>
                    Education is the most powerful weapon
                    which you can use to change the world.
                </p>

                <strong>— Nelson Mandela</strong>

            </section>

        </aside>

    </div>


    <!-- FOOTER -->
    <footer class="site-footer" id="contact">

        <div class="container">

            <div class="footer-grid">

                <section class="footer-about">

                    <h2>📚 LearnHub</h2>

                    <p>
                        Empowering students through accessible
                        educational resources and quality learning
                        materials.
                    </p>

                </section>


                <section>

                    <h3>Explore</h3>

                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#courses">Courses</a></li>
                        <li><a href="#resources">Resources</a></li>
                        <li><a href="#media">Media</a></li>
                    </ul>

                </section>


                <section>

                    <h3>Useful Links</h3>

                    <ul>

                        <li>
                            <a href="https://www.w3schools.com/"
                               target="_blank" rel="noopener">
                                W3Schools
                            </a>
                        </li>

                        <li>
                            <a href="https://developer.mozilla.org/"
                               target="_blank" rel="noopener">
                                MDN Web Docs
                            </a>
                        </li>

                        <li>
                            <a href="https://github.com/"
                               target="_blank" rel="noopener">
                                GitHub
                            </a>
                        </li>

                    </ul>

                </section>


                <section>

                    <h3>Contact Information</h3>

                    <p>Email: support@learnhub.example</p>
                    <p>Location: Kathmandu, Nepal</p>
                    <p>Student Learning Community</p>

                </section>

            </div>


            <div class="footer-bottom">

                <p>
                    &copy; 2026 LearnHub. All rights reserved.
                </p>

                <a href="#home">Back to top ↑</a>

            </div>

        </div>

    </footer>

</body>
</html>
