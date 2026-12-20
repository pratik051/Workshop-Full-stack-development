<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// ---- 1. Read the search, filter and page from the URL (GET) ----
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;   // tip: set to 2 while testing so you can see page links

// Only allow real levels, anything else is ignored
if (!in_array($filter, COURSE_LEVELS, true)) {
    $filter = '';
}

// ---- 2. Build the WHERE part. Values go in $params, never into the SQL text ----
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses m';

// ---- 3. Count the matching rows, then work out the pages ----
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// ---- 4. Fetch only the rows for this page ----
$sql = 'SELECT m.course_id, m.title, m.description, m.level,
               m.duration_weeks, m.image_path, m.image_alt'
     . $fromSql . $whereSql
     . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// ---- 5. The overview sections use ALL courses, not just this page ----
$allCourses = $pdo->query(
    'SELECT course_id, title, description, level, duration_weeks, image_path, image_alt
     FROM courses ORDER BY course_id DESC'
)->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$pageTitle = 'BrainBridge | Student Learning Platform';
require __DIR__ . '/header.php';
?>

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


        <section id="courses">

            <h2>Our Courses</h2>

            <p>
                We offer a variety of courses designed to provide
                quality education and develop practical skills.
            </p>

            <form method="get" action="index.php#courses" class="search-form">
                <input type="search" name="q" placeholder="Search courses"
                       aria-label="Search courses by title"
                       value="<?= e($search) ?>">

                <select name="filter" aria-label="Filter by level">
                    <option value="">All levels</option>
                    <?php foreach (COURSE_LEVELS as $level): ?>
                        <option value="<?= e($level) ?>" <?= $filter === $level ? 'selected' : '' ?>>
                            <?= e($level) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Search</button>
                <a href="index.php#courses">Reset</a>
            </form>

            <div class="course-grid">

                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $course): ?>

                    <?php $showActions = true; require __DIR__ . '/_card.php'; ?>

                <?php endforeach; ?>

            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                        $current = $i === $page ? ' class="current" aria-current="page"' : '';
                        echo '<a' . $current . ' href="' . e($url) . '">' . $i . '</a> ';
                    }
                    ?>
                </div>
            <?php endif; ?>

        </section>


        <section id="beginner">

            <h2>Beginner Courses</h2>

            <p>
                These courses are suitable for students who are
                starting their learning journey.
            </p>

            <div class="course-grid">

                <?php if (!$beginnerCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($beginnerCourses as $course): ?>

                    <?php $showActions = false; require __DIR__ . '/_card.php'; ?>

                <?php endforeach; ?>

            </div>

        </section>
 
        <section id="summary">

            <h2>Course at a Glance</h2>

            <p>Here is a quick overview of our available courses.</p>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= e($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>

        <section id="study-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <strong><?= e(formatDuration($totalWeeks)) ?></strong>
            </p>

        </section>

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



<?php require __DIR__ . '/footer.php'; ?>
