
<?php
require_once 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';


// =====================================
// AVAILABLE COURSE TABLES
// =====================================

$tables = [
    'ai' => 'wp_ai_courses',
    'google' => 'wp_google_courses',
    'trending' => 'wp_trending_courses'
];

// =====================================
// GET COURSE ID AND TYPE
// =====================================

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

$type = $_GET['type'] ?? '';

// Validate ID and type

if ($id === false || $id < 1 || !isset($tables[$type])) {

    header('Location: admin.php');
    exit;

}

$sectionTable = $tables[$type];

// =====================================
// GET COURSE INFORMATION
// =====================================

$stmt = $pdo->prepare("
    SELECT
        course_id,
        course_title,
        course_image
    FROM $sectionTable
    WHERE id = :id
");

$stmt->execute([
    'id' => $id
]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {

    exit('Course not found.');

}

$courseId = (int)$course['course_id'];

$error = '';


// =====================================
// HANDLE DELETE CONFIRMATION
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $pdo->beginTransaction();

        // Delete from selected section table

        $del = $pdo->prepare("
            DELETE FROM $sectionTable
            WHERE id = :id
        ");

        $del->execute([
            'id' => $id
        ]);


        // Delete from main courses table

        $del = $pdo->prepare("
            DELETE FROM wp_courses
            WHERE course_id = :course_id
        ");

        $del->execute([
            'course_id' => $courseId
        ]);


        // Commit database changes

        $pdo->commit();


        // =====================================
        // DELETE UPLOADED IMAGE FILE
        // =====================================

        $imagePath = $course['course_image'] ?? '';

        // Only delete images inside uploads/
        // Do not delete original media/ images

        if (strpos($imagePath, 'uploads/') === 0) {

            $filename = basename($imagePath);

            $filePath = __DIR__ . '/uploads/' . $filename;

            if (is_file($filePath)) {

                unlink($filePath);

            }

        }


        // Redirect to admin page

        header('Location: admin.php');
        exit;


    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {

            $pdo->rollBack();

        }

        error_log($e->getMessage());

        $error = 'This course could not be deleted. Please try again.';

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Delete Course</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>
<header>
        <nav>
            <div class="nav-left">
                <figure>
                <a href="" ><img src="media/logo.png" class="logo" alt="logo"></a>
            </figure>
                <ul class="nav-links">
                        <li><a href="#Trending">Explore</a></li>
                        <li><a href="#discount-offers">Offers</a></li>
                        <li><a href="#Resources">Resources</a></li>
                        <li><a href="admin.php">Admin</a></li>
                </ul>

                <form class="search-bar" method="GET" action="index.php">

    <input
        type="search"
        name="search"
        placeholder="What do you want to learn?"
        id="text-bar"
        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
    >

    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</form>
            </div>

            <div class="nav-icons">
                    <a href=""><i class="fa-regular fa-bell"></i></a>
                    <!-- <div class="notification-box">
                        <h3>Notifications</h3>
                        <p>No new notifications</p>

                        <button class="outline-btn">Mark as read</button>
                        <button class="blue-filled-btn">Delete</button>
                    </div> -->

                    <a href=""><i class="fa-regular fa-circle-user"></i></a>
            </div>

        </nav>
    </header>
<main class="admin-form">

    <h1>Delete Course</h1>

    <p>
        Are you sure you want to delete

        <strong>
            <?= htmlspecialchars(
                $course['course_title'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </strong>?
    </p>

    <p>This action cannot be undone.</p>


    <?php if ($error !== ''): ?>

        <div class="error-messages">

            <p>
                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

        </div>

    <?php endif; ?>


    <form method="post">

        <button type="submit">
            Yes, Delete Course
        </button>

        <a href="admin.php">
            Cancel
        </a>

    </form>

</main>
<footer>
        <p>© 2026 Coursera Inc. All rights reserved.</p>
        <ul class="social-links">
                <li><a href="https://www.facebook.com/"><i class="fa-brands fa-square-facebook"></i></a></li>
                <li><a href="https://www.linkedin.com/login/"><i class="fa-brands fa-linkedin"></i></a></li>
                <li><a href="https://x.com/?lang=en"><i class="fa-brands fa-square-x-twitter"></i></a></li>
                <li><a href="https://www.youtube.com/"><i class="fa-brands fa-square-youtube"></i></a></li>
                <li><a href="https://www.instagram.com/?hl=en"><i class="fa-brands fa-square-instagram"></i></a></li>
            </ul>
    </footer>
</body>

</html>
