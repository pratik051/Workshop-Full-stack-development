
<?php
require_once 'functions.php';
require_once 'functions.php'; // second call is ignored - no "function already defined" error

// BrainBridge course data
$featuredCourses = [
    [
        "title" => "Computer Science",
        "description" => "Learn computer fundamentals, programming logic and problem-solving skills.",
        "image" => "https://www.learncomputerscienceonline.com/wp-content/uploads/2023/05/Introduction-To-Computer-Science-CS-Major.jpg",
        "alt" => "Students learning computer science",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build modern websites.",
        "image" => "https://media.geeksforgeeks.org/wp-content/cdn-uploads/20221222184908/web-development1.png",
        "alt" => "Students working together",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Business Studies",
        "description" => "Understand business management, marketing and basic accounting.",
        "image" => "https://www.adobe.com/acrobat/hub/media_1af3c051cf3362980b5537ddfcbf216ecc71931b3.jpg?width=1200&format=pjpg&optimize=medium",
        "alt" => "Study books and materials",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Information Technology",
        "description" => "Explore computer networks, databases and information systems.",
        "image" => "https://miro.medium.com/1*yMApqCa2hwm5WV-A-IfkKg.jpeg",
        "alt" => "Students studying information technology",
        "category" => [
            "Level" => "Advanced",
            "Length" => "3 weeks"
        ]
    ]
];

// PHP array functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BrainBridge | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header id="home">

    <nav aria-label="Main navigation">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner courses</a>
        <a href="#summary">Course overview</a>
        <a href="#notes">Study Notes</a>
        <a href="#tutorials">Tutorials</a>
    </nav>

    <h1>Welcome to BrainBridge</h1>

    <p>Your Student Learning Resource Platform</p>

</header>

<main id="main-content">

    <div class="content">

        <!-- About Section -->
        <section id="about">

            <h2>About BrainBridge</h2>

            <p>
                BrainBridge is an online learning platform that provides
                students with access to courses, study materials,
                educational resources, tutorials, and useful academic
                information.
            </p>

            <figure>

                <img
                    src="https://img.magnific.com/free-photo/group-college-students-working-together-school-library_662251-1226.jpg?semt=ais_hybrid&w=740&q=80"
                    alt="Students studying together in a college">

                <figcaption>
                    Students learning and working together.
                </figcaption>

            </figure>

            <article>

                <h3>Latest Learning Resources</h3>

                <p>
                    Explore new learning materials, educational
                    resources, and tutorials to improve your knowledge.
                </p>

            </article>

        </section>


        <!-- All Courses Section -->
        <section id="courses">

            <h2>Our Courses</h2>

            <p>
                We offer a variety of courses designed to provide
                quality education and develop practical skills.
            </p>

            <div class="course-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course['image']) ?>"
                            alt="<?= htmlspecialchars($course['alt']) ?>">

                        <h3>
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['description']) ?>
                        </p>

                        <span class="course-level">
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </span>

                        <span class="course-duration">
                            <?= htmlspecialchars($course['category']['Length']) ?>
                        </span>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Beginner Courses: array_filter -->
        <section id="beginner">

            <h2>Beginner Courses</h2>

            <p>
                These courses are suitable for students who are
                starting their learning journey.
            </p>

            <div class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= htmlspecialchars($course['image']) ?>"
                            alt="<?= htmlspecialchars($course['alt']) ?>">

                        <h3>
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['description']) ?>
                        </p>

                        <span class="course-level">
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </span>

                        <span class="course-duration">
                            <?= htmlspecialchars($course['category']['Length']) ?>
                        </span>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course Summary: array_map -->
        <section id="summary">

            <h2>Course at a Glance</h2>

            <p>Here is a quick overview of our available courses.</p>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time: array_reduce -->
        <section id="study-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <strong><?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong>
            </p>

        </section>


        <!-- Study Notes -->
        <section id="notes">

            <h2>Study Notes</h2>

            <p>
                Access study materials, class notes, and important
                learning resources in one place.
            </p>

            <img
                src="https://www.adobe.com/acrobat/hub/media_1af3c051cf3362980b5537ddfcbf216ecc71931b3.jpg?width=1200&format=pjpg&optimize=medium"
                alt="Books and study materials on a desk">

            <ul>
                <li>Programming Notes</li>
                <li>Computer Fundamentals</li>
                <li>Web Development Notes</li>
                <li>Business Study Materials</li>
            </ul>

        </section>


        <!-- Tutorials -->
        <section id="tutorials">

            <h2>Video Tutorials</h2>

            <p>
                Explore easy-to-follow tutorials and educational
                videos to improve your knowledge and skills.
            </p>

            <video controls preload="metadata" aria-label="BrainBridge video tutorial">

                <source src="video.mp4" type="video/mp4">

                Your browser does not support video.

            </video>

            <h3>Audio Learning</h3>

            <p>
                Listen to educational audio materials and improve
                your learning experience.
            </p>

            <audio controls preload="metadata" aria-label="BrainBridge audio lesson">

                <source src="audio.mp3" type="audio/mpeg">

                Your browser does not support audio.

            </audio>

        </section>

    </div>


    <!-- Sidebar -->
    <aside>

        <h2>Quick Information</h2>

        <h3>Announcements</h3>

        <p>
            New courses and learning materials are available
            for students.
        </p>

        <h3>Useful Websites</h3>

        <ul>

            <li>
                <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">
                    W3Schools
                </a>
            </li>

            <li>
                <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                    MDN Web Docs
                </a>
            </li>

        </ul>

        <h3>Learning Tips</h3>

        <p>
            Practice regularly, explore new topics, and
            improve your skills every day.
        </p>

    </aside>

</main>


<footer>

    <p>
        Copyright &copy; 2026 BrainBridge.
        All Rights Reserved.
    </p>

</footer>

</body>
</html>
