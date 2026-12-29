<?php
require_once 'auth_check.php';
require __DIR__ . '/connect.php';

// Available course section tables
$tables = [
    'ai' => 'wp_ai_courses',
    'google' => 'wp_google_courses',
    'trending' => 'wp_trending_courses'
];

// Get ID and type from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$type = $_GET['type'] ?? '';

// Validate ID and type
if ($id === false || $id < 1 || !isset($tables[$type])) {
    header('Location: admin.php');
    exit;
}

$sectionTable = $tables[$type];

// Get course from selected section
$stmt = $pdo->prepare("
    SELECT * FROM $sectionTable WHERE id = :id
");
$stmt->execute(['id' => $id]);

$sectionCourse = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sectionCourse) {
    exit('Course not found.');
}

$courseId = $sectionCourse['course_id'];

// Get main course information
$stmt = $pdo->prepare("
    SELECT * FROM wp_courses WHERE course_id = :id
");
$stmt->execute(['id' => $courseId]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found in main course table.');
}

// Get providers
$providers = $pdo->query("
    SELECT provider_id, provider_name
    FROM wp_providers
    ORDER BY provider_name
")->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$categories = $pdo->query("
    SELECT category_id, category_name
    FROM wp_categories
    ORDER BY category_name
")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

// Existing values
$title = $course['course_title'];
$provider = $course['provider_id'] ?? '';
$category = $course['category_id'];
$rating = $course['rating'] ?? '';
$rating_count = $course['rating_count'] ?? '';
$level = $course['difficulty_level'];
$length = $course['duration_weeks'];
$image = $course['course_image'];
$alt = $course['image_alt'];
$badge = $course['badge'] ?? '';
$trending_category = $sectionCourse['trending_category'] ?? '';


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $provider = $_POST['provider'] ?? '';
    $category = $_POST['category'] ?? '';
    $rating = trim($_POST['rating'] ?? '');
    $rating_count = trim($_POST['rating_count'] ?? '');
    $level = $_POST['level'] ?? '';
    $length = trim($_POST['length'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $badge = trim($_POST['badge'] ?? '');
    $trending_category = $_POST['trending_category'] ?? '';

    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required and must be under 150 characters.';
    }

    // Validate provider
    if ($type !== 'ai' && !filter_var($provider, FILTER_VALIDATE_INT)) {
        $errors[] = 'Please select a provider.';
    }

    // Validate category
    $validCategories = array_map(
        'intval',
        array_column($categories, 'category_id')
    );

    if (!in_array((int)$category, $validCategories, true)) {
        $errors[] = 'Please select a valid category.';
    }

    // Validate rating
    if ($rating !== '' &&
        (!is_numeric($rating) || $rating < 0 || $rating > 5)) {
        $errors[] = 'Rating must be between 0 and 5.';
    }

    // Validate rating count
    if ($rating_count !== '' &&
        (!ctype_digit($rating_count))) {
        $errors[] = 'Rating count must be a whole number.';
    }

    // Validate level
    $allowedLevels = [
        'Beginner',
        'Intermediate',
        'Advanced'
    ];

    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    $lengthValue = filter_var($length, FILTER_VALIDATE_INT);

    if ($lengthValue === false || $lengthValue < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Validate image
    if ($image === '') {
        $errors[] = 'Please enter the course image path.';
    }

    // Validate trending category
    $allowedTrending = [
        'Most Popular',
        'Hot New Releases',
        'In-Demand AI Skills'
    ];

    if ($type === 'trending' &&
        !in_array($trending_category, $allowedTrending, true)) {
        $errors[] = 'Please select a valid trending category.';
    }

    // Update database
    if (!$errors) {

        try {

            $pdo->beginTransaction();

            $providerValue = $type === 'ai'
                ? null
                : (int)$provider;

            $ratingValue = $rating === ''
                ? null
                : $rating;

            $ratingCountValue = $rating_count === ''
                ? null
                : (int)$rating_count;

            $badgeValue = $badge === ''
                ? null
                : $badge;

            // Update main course table
            $stmt = $pdo->prepare("
                UPDATE wp_courses
                SET course_title = :title,
                    provider_id = :provider,
                    category_id = :category,
                    course_image = :image,
                    image_alt = :alt,
                    rating = :rating,
                    rating_count = :rating_count,
                    difficulty_level = :level,
                    duration_weeks = :length,
                    badge = :badge
                WHERE course_id = :id
            ");

            $stmt->execute([
                'title' => $title,
                'provider' => $providerValue,
                'category' => (int)$category,
                'image' => $image,
                'alt' => $alt,
                'rating' => $ratingValue,
                'rating_count' => $ratingCountValue,
                'level' => $level,
                'length' => $lengthValue,
                'badge' => $badgeValue,
                'id' => $courseId
            ]);

            // Update selected section table
            if ($type === 'trending') {

                $stmt = $pdo->prepare("
                    UPDATE $sectionTable
                    SET course_title = :title,
                        provider_id = :provider,
                        category_id = :category,
                        course_image = :image,
                        image_alt = :alt,
                        rating = :rating,
                        rating_count = :rating_count,
                        difficulty_level = :level,
                        duration_weeks = :length,
                        badge = :badge,
                        trending_category = :trending
                    WHERE id = :id
                ");

                $stmt->execute([
                    'title' => $title,
                    'provider' => $providerValue,
                    'category' => (int)$category,
                    'image' => $image,
                    'alt' => $alt,
                    'rating' => $ratingValue,
                    'rating_count' => $ratingCountValue,
                    'level' => $level,
                    'length' => $lengthValue,
                    'badge' => $badgeValue,
                    'trending' => $trending_category,
                    'id' => $id
                ]);

            } else {

                $stmt = $pdo->prepare("
                    UPDATE $sectionTable
                    SET course_title = :title,
                        provider_id = :provider,
                        category_id = :category,
                        course_image = :image,
                        image_alt = :alt,
                        rating = :rating,
                        rating_count = :rating_count,
                        difficulty_level = :level,
                        duration_weeks = :length,
                        badge = :badge
                    WHERE id = :id
                ");

                $stmt->execute([
                    'title' => $title,
                    'provider' => $providerValue,
                    'category' => (int)$category,
                    'image' => $image,
                    'alt' => $alt,
                    'rating' => $ratingValue,
                    'rating_count' => $ratingCountValue,
                    'level' => $level,
                    'length' => $lengthValue,
                    'badge' => $badgeValue,
                    'id' => $id
                ]);
            }

            $pdo->commit();

            header('Location: admin.php');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Course</title>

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

    <h1>Edit Course</h1>

    <p>Update the course information below.</p>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Course Section</label>

        <input
            type="text"
            value="<?= htmlspecialchars(ucfirst($type)) ?>"
            disabled
        >

        <label for="title">Course Title</label>

        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <?php if ($type !== 'ai'): ?>

            <label for="provider">Company</label>

            <select name="provider" id="provider" required>

                <option value="">Select Provider</option>

                <?php foreach ($providers as $p): ?>

                    <option
                        value="<?= (int)$p['provider_id'] ?>"
                        <?= (string)$provider === (string)$p['provider_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($p['provider_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        <?php endif; ?>

        <label for="category">Category</label>

        <select name="category" id="category" required>

            <option value="">Select Category</option>

            <?php foreach ($categories as $c): ?>

                <option
                    value="<?= (int)$c['category_id'] ?>"
                    <?= (string)$category === (string)$c['category_id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($c['category_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label for="rating">Rating</label>

        <input
            type="number"
            id="rating"
            name="rating"
            min="0"
            max="5"
            step="0.1"
            value="<?= htmlspecialchars((string)$rating) ?>"
        >

        <label for="rating_count">Rating Count</label>

        <input
            type="number"
            id="rating_count"
            name="rating_count"
            min="0"
            step="1"
            value="<?= htmlspecialchars((string)$rating_count) ?>"
        >

        <label for="level">Course Level</label>

        <select id="level" name="level" required>

            <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>
                Beginner
            </option>

            <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                Intermediate
            </option>

            <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>
                Advanced
            </option>

        </select>

        <label for="length">Duration (weeks)</label>

        <input
            type="number"
            id="length"
            name="length"
            min="1"
            step="1"
            value="<?= htmlspecialchars((string)$length) ?>"
            required
        >

        <p>Current Course Image:</p>

<?php if (!empty($image)): ?>

    <img
        src="<?= htmlspecialchars($image) ?>"
        alt="Current course image"
        width="150"
    >

<?php endif; ?>

<label for="file">Upload New Image (optional, maximum 2 MB)</label>

<input
    type="file"
    id="file"
    name="file"
    accept="image/jpeg,image/png,image/webp"
>

        <label for="alt">Image Alt Text</label>

        <input
            type="text"
            id="alt"
            name="alt"
            value="<?= htmlspecialchars($alt) ?>"
        >

        <label for="badge">Badge</label>

        <input
            type="text"
            id="badge"
            name="badge"
            value="<?= htmlspecialchars($badge) ?>"
        >

        <?php if ($type === 'trending'): ?>

            <label for="trending_category">Trending Category</label>

            <select
                name="trending_category"
                id="trending_category"
                required
            >

                <option value="Most Popular"
                    <?= $trending_category === 'Most Popular' ? 'selected' : '' ?>>
                    Most Popular
                </option>

                <option value="Hot New Releases"
                    <?= $trending_category === 'Hot New Releases' ? 'selected' : '' ?>>
                    Hot New Releases
                </option>

                <option value="In-Demand AI Skills"
                    <?= $trending_category === 'In-Demand AI Skills' ? 'selected' : '' ?>>
                    In-Demand AI Skills
                </option>

            </select>

        <?php endif; ?>

        <button type="submit">Update Course</button>

        <a href="admin.php">Cancel</a>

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
