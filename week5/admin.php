
<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require_once 'admin_check.php';

// =====================================
// SEARCH, FILTER AND PAGINATION
// =====================================

$search = trim($_GET['q'] ?? '');

$type = $_GET['type'] ?? '';

$allowedTypes = ['ai', 'google', 'trending'];

if (!in_array($type, $allowedTypes, true)) {
    $type = '';
}

$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;


// =====================================
// COMBINE ALL THREE COURSE TABLES
// =====================================

$baseSql = "

    SELECT *
    FROM (

        SELECT
            s.id AS section_id,
            s.course_id,
            s.course_title,
            s.course_image,
            s.image_alt,
            s.rating,
            s.difficulty_level,
            s.duration_weeks,
            s.badge,
            'ai' AS type,
            p.provider_name,
            p.provider_logo,
            p.logo_alt,
            cat.category_name

        FROM wp_ai_courses AS s

        LEFT JOIN wp_providers AS p
            ON s.provider_id = p.provider_id

        LEFT JOIN wp_categories AS cat
            ON s.category_id = cat.category_id


        UNION ALL


        SELECT
            s.id AS section_id,
            s.course_id,
            s.course_title,
            s.course_image,
            s.image_alt,
            s.rating,
            s.difficulty_level,
            s.duration_weeks,
            s.badge,
            'google' AS type,
            p.provider_name,
            p.provider_logo,
            p.logo_alt,
            cat.category_name

        FROM wp_google_courses AS s

        LEFT JOIN wp_providers AS p
            ON s.provider_id = p.provider_id

        LEFT JOIN wp_categories AS cat
            ON s.category_id = cat.category_id


        UNION ALL


        SELECT
            s.id AS section_id,
            s.course_id,
            s.course_title,
            s.course_image,
            s.image_alt,
            s.rating,
            s.difficulty_level,
            s.duration_weeks,
            s.badge,
            'trending' AS type,
            p.provider_name,
            p.provider_logo,
            p.logo_alt,
            cat.category_name

        FROM wp_trending_courses AS s

        LEFT JOIN wp_providers AS p
            ON s.provider_id = p.provider_id

        LEFT JOIN wp_categories AS cat
            ON s.category_id = cat.category_id

    ) AS all_courses

";


// =====================================
// BUILD SEARCH CONDITIONS
// =====================================

$where = [];

$params = [];

if ($search !== '') {

    $where[] = "course_title LIKE :search";

    $params['search'] = '%' . $search . '%';

}

if ($type !== '') {

    $where[] = "type = :type";

    $params['type'] = $type;

}

$whereSql = '';

if (!empty($where)) {

    $whereSql = ' WHERE ' . implode(' AND ', $where);

}


// =====================================
// COUNT TOTAL RECORDS
// =====================================

$countSql = "
    SELECT COUNT(*)
    FROM ($baseSql) AS counted_courses
    $whereSql
";

$countStmt = $pdo->prepare($countSql);

$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();


// =====================================
// CALCULATE TOTAL PAGES
// =====================================

$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


// =====================================
// FETCH COURSES FOR CURRENT PAGE
// =====================================

$sql = "
    $baseSql
    $whereSql
    ORDER BY course_id DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);


// Bind search and filter parameters

foreach ($params as $key => $value) {

    $stmt->bindValue(':' . $key, $value);

}

$stmt->bindValue(
    ':limit',
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================
// Functions of week 2
// =====================================

    $beginnerCourses = array_filter(
        $featuredCourses,
        fn($course) => $course["level"] === "Beginner"
    );

    $courseSummaries = array_map(
        fn($course) => $course["title"] . " (" . $course["length"] . ")",
        $featuredCourses
    );

    
    $totalWeeks = array_reduce(
        $featuredCourses,
        fn($total, $course) => $total + (int) $course["length"],
        0
    );
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Courses | Coursera</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://kit.fontawesome.com/8acce1427f.js"
    crossorigin="anonymous"></script>

</head>

<body>

<header>

    <nav>

        <div class="nav-left">

            <figure>
                <a href="index.php">
                    <img src="media/logo.png"
                         class="logo"
                         alt="logo">
                </a>
            </figure>

            <ul class="nav-links">

                <li><a href="index.php#Trending">Explore</a></li>

                <li><a href="index.php#discount-offers">Offers</a></li>

                <li><a href="index.php#Resources">Resources</a></li>

                <li><a href="admin.php">Admin</a></li>

            </ul>

        </div>

        <div class="nav-icons">

            <a href="">
                <i class="fa-regular fa-bell"></i>
            </a>

            <a href="">
                <i class="fa-regular fa-circle-user"></i>
            </a>

        </div>

    </nav>

</header>


<main>
  
<section id="beginner-courses">

    <h2 class="section-heading">Beginner Courses</h2>

    <div class="cards">

        <?php if (count($beginnerCourses) > 0): ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <div class="card3">

                    <img src="media/C11.png"
                         alt="<?= e($course['title']) ?>">

                    <article>

                        <h4 class="heading">
                            <?= e($course['title']) ?>
                        </h4>

                        <p class="description">
                            <?= e($course['category']) ?>
                        </p>

                        <p>
                            Level: <?= e($course['level']) ?>
                        </p>

                        <p>
                            Length: <?= e($course['length']) ?>
                        </p>

                    </article>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No records found</p>

        <?php endif; ?>

    </div>

</section>



<section id="course-glance">

    <h2 class="section-heading">Course at a Glance</h2>

    <?php if (count($courseSummaries) > 0): ?>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li>
                    <?= e($summary['title']) ?>
                    (<?= e($summary['length']) ?>)
                </li>

            <?php endforeach; ?>

        </ul>

    <?php else: ?>

        <p>No records found</p>

    <?php endif; ?>

</section>


        
<section id="total-study-time">

    <h2 class="section-heading">Total Study Time</h2>

    <p>
        Total study time: <?= e($totalWeeks) ?> weeks
    </p>

</section>

    <section class="admin-container">

        <h2 class="admin-heading">
            Manage Courses
        </h2>

        <p class="admin-subtitle">
            Add, edit and manage the courses displayed on your website.
        </p>


        <!-- =====================================
             SEARCH AND FILTER FORM
        ====================================== -->

        <form method="get"
              action="admin.php"
              class="admin-search-form">

            <input
                type="search"
                name="q"
                placeholder="Search courses by title..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            >

            <select name="type">

                <option value="">All Sections</option>

                <option value="ai"
                    <?= $type === 'ai' ? 'selected' : '' ?>>
                    AI Courses
                </option>

                <option value="google"
                    <?= $type === 'google' ? 'selected' : '' ?>>
                    Google Courses
                </option>

                <option value="trending"
                    <?= $type === 'trending' ? 'selected' : '' ?>>
                    Trending Courses
                </option>

            </select>

            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
                Search
            </button>

            <a href="admin.php">
                Reset
            </a>

        </form>


        <!-- =====================================
             COURSE GRID
        ====================================== -->

        <div class="admin-course-grid">


            <!-- Add New Course Card -->

            <a href="add.php" class="add-course-card">

                <div class="add-icon">+</div>

                <h3>Add a New Course</h3>

                <p>Create another course</p>

            </a>


            <!-- Display Existing Courses -->

            <?php if (empty($courses)): ?>

                <p class="no-results">
                    No courses found.
                </p>

            <?php else: ?>

                <?php foreach ($courses as $course): ?>

                    <article class="admin-card">

                        <!-- Course Image -->

                        <?php if (!empty($course['course_image'])): ?>

                            <img
                                src="<?= htmlspecialchars($course['course_image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($course['image_alt'] ?? $course['course_title'], ENT_QUOTES, 'UTF-8') ?>"
                            >

                        <?php else: ?>

                            <div class="admin-image-placeholder">
                                No image available
                            </div>

                        <?php endif; ?>


                        <div class="admin-card-content">

                            <!-- Course Title -->

                            <h3>
                                <?= htmlspecialchars($course['course_title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>


                            <!-- Course Section -->

                            <p>
                                <strong>Section:</strong>

                                <?= htmlspecialchars(ucfirst($course['type'])) ?>
                            </p>


                            <!-- Provider -->

                            <p>
                                <strong>Provider:</strong>

                                <?= htmlspecialchars($course['provider_name'] ?? 'Not specified', ENT_QUOTES, 'UTF-8') ?>
                            </p>


                            <?php if (!empty($course['provider_logo'])): ?>

                                <img
                                    src="<?= htmlspecialchars($course['provider_logo'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($course['logo_alt'] ?? 'Provider logo', ENT_QUOTES, 'UTF-8') ?>"
                                    class="company-logo"
                                >

                            <?php endif; ?>


                            <!-- Category -->

                            <p>
                                <strong>Category:</strong>

                                <?= htmlspecialchars($course['category_name'] ?? 'Not specified', ENT_QUOTES, 'UTF-8') ?>
                            </p>


                            <!-- Difficulty -->

                            <p>
                                <strong>Level:</strong>

                                <?= htmlspecialchars($course['difficulty_level'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>
                            </p>


                            <!-- Duration -->

                            <p>
                                <strong>Duration:</strong>

                                <?= htmlspecialchars((string)($course['duration_weeks'] ?? 'N/A')) ?>

                                <?php if ($course['duration_weeks'] !== null): ?>
                                    weeks
                                <?php endif; ?>

                            </p>


                            <!-- Rating -->

                            <p>
                                <strong>Rating:</strong>

                                <?= htmlspecialchars((string)($course['rating'] ?? 'N/A')) ?>
                            </p>


                            <!-- Badge -->

                            <?php if (!empty($course['badge'])): ?>

                                <p>
                                    <strong>Badge:</strong>

                                    <?= htmlspecialchars($course['badge'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            <?php endif; ?>


                            <!-- Edit and Delete -->

                            <div class="admin-card-actions">

                                <a
                                    href="edit.php?id=<?= (int)$course['section_id'] ?>&type=<?= urlencode($course['type']) ?>"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="delete.php?id=<?= (int)$course['section_id'] ?>&type=<?= urlencode($course['type']) ?>"
                                    class="delete-btn"
                                >
                                    Delete
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>


        <!-- =====================================
             PAGINATION
        ====================================== -->

        <?php if ($totalRecords > 0 && $totalPages > 1): ?>

            <div class="admin-pagination">

                <!-- Previous Button -->

                <?php if ($page > 1): ?>

                    <?php

                    $previousParams = [
                        'page' => $page - 1,
                        'q' => $search,
                        'type' => $type
                    ];

                    ?>

                    <a href="admin.php?<?= htmlspecialchars(http_build_query($previousParams)) ?>">
                        Previous
                    </a>

                <?php endif; ?>


                <!-- Page Numbers -->

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php

                    $pageParams = [
                        'page' => $i,
                        'q' => $search,
                        'type' => $type
                    ];

                    ?>

                    <a
                        href="admin.php?<?= htmlspecialchars(http_build_query($pageParams)) ?>"
                        class="<?= $page === $i ? 'active' : '' ?>"
                    >
                        <?= $i ?>
                    </a>

                <?php endfor; ?>


                <!-- Next Button -->

                <?php if ($page < $totalPages): ?>

                    <?php

                    $nextParams = [
                        'page' => $page + 1,
                        'q' => $search,
                        'type' => $type
                    ];

                    ?>

                    <a href="admin.php?<?= htmlspecialchars(http_build_query($nextParams)) ?>">
                        Next
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <p class="admin-results-count">

            Showing <?= count($courses) ?> of <?= $totalRecords ?> courses

        </p>


    </section>

</main>


<footer>

    <p>© 2026 Coursera Inc. All rights reserved.</p>

    <ul class="social-links">

        <li><a href="https://www.facebook.com/">
            <i class="fa-brands fa-square-facebook"></i>
        </a></li>

        <li><a href="https://www.linkedin.com/login/">
            <i class="fa-brands fa-linkedin"></i>
        </a></li>

        <li><a href="https://x.com/?lang=en">
            <i class="fa-brands fa-square-x-twitter"></i>
        </a></li>

        <li><a href="https://www.youtube.com/">
            <i class="fa-brands fa-square-youtube"></i>
        </a></li>

        <li><a href="https://www.instagram.com/?hl=en">
            <i class="fa-brands fa-square-instagram"></i>
        </a></li>

    </ul>

</footer>

</body>
</html>
