<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];

$title = '';
$type = '';
$provider = '';
$category = '';
$rating = '';
$rating_count = '';
$level = '';
$length = '';
$image = '';
$alt = '';
$badge = '';
$trending_category = '';

// Get providers
$providers = $pdo->query(
    "SELECT provider_id, provider_name FROM wp_providers ORDER BY provider_name"
)->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$categories = $pdo->query(
    "SELECT category_id, category_name FROM wp_categories ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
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

    // Validate course type
    $tables = [
        'ai' => 'wp_ai_courses',
        'google' => 'wp_google_courses',
        'trending' => 'wp_trending_courses'
    ];

    if (!isset($tables[$type])) {
        $errors[] = 'Please select a valid course type.';
    }

    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required and must be under 150 characters.';
    }

    // Validate provider
    if ($type !== 'ai' && $provider === '') {
        $errors[] = 'Please select a provider.';
    }

    // Validate category
    if (!filter_var($category, FILTER_VALIDATE_INT)) {
        $errors[] = 'Please select a valid category.';
    }

    // Validate rating
    if ($rating !== '' && (!is_numeric($rating) || $rating < 0 || $rating > 5)) {
        $errors[] = 'Rating must be between 0 and 5.';
    }

    // Validate rating count
    if ($rating_count !== '' && filter_var($rating_count, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Rating count must be a whole number.';
    }

    // Validate level
    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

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

    if (!$errors) {

        try {

            $pdo->beginTransaction();

            $providerValue = $provider === '' ? null : (int)$provider;
            $ratingValue = $rating === '' ? null : $rating;
            $ratingCountValue = $rating_count === '' ? null : (int)$rating_count;
            $badgeValue = $badge === '' ? null : $badge;

            // Insert into main courses table
            $stmt = $pdo->prepare("
                INSERT INTO wp_courses
                (
                    course_title,
                    provider_id,
                    category_id,
                    course_image,
                    image_alt,
                    rating,
                    rating_count,
                    difficulty_level,
                    duration_weeks,
                    badge
                )
                VALUES
                (
                    :title, :provider, :category, :image,
                    :alt, :rating, :rating_count, :level,
                    :length, :badge
                )
            ");

            $stmt->execute([
                'title' => $title,
                'provider' => $providerValue,
                'category' => $category,
                'image' => $image,
                'alt' => $alt,
                'rating' => $ratingValue,
                'rating_count' => $ratingCountValue,
                'level' => $level,
                'length' => $lengthValue,
                'badge' => $badgeValue
            ]);

            // Get newly created course ID
            $courseId = $pdo->lastInsertId();

            // Insert into selected section table
            $sectionTable = $tables[$type];

            if ($type === 'trending') {

                $sectionStmt = $pdo->prepare("
                    INSERT INTO $sectionTable
                    (
                        course_id, course_title, provider_id,
                        category_id, course_image, image_alt,
                        rating, rating_count, difficulty_level,
                        duration_weeks, badge, trending_category
                    )
                    VALUES
                    (
                        :course_id, :title, :provider, :category,
                        :image, :alt, :rating, :rating_count,
                        :level, :length, :badge, :trending
                    )
                ");

                $sectionStmt->execute([
                    'course_id' => $courseId,
                    'title' => $title,
                    'provider' => $providerValue,
                    'category' => $category,
                    'image' => $image,
                    'alt' => $alt,
                    'rating' => $ratingValue,
                    'rating_count' => $ratingCountValue,
                    'level' => $level,
                    'length' => $lengthValue,
                    'badge' => $badgeValue,
                    'trending' => $trending_category
                ]);

            } else {

                $sectionStmt = $pdo->prepare("
                    INSERT INTO $sectionTable
                    (
                        course_id, course_title, provider_id,
                        category_id, course_image, image_alt,
                        rating, rating_count, difficulty_level,
                        duration_weeks, badge
                    )
                    VALUES
                    (
                        :course_id, :title, :provider, :category,
                        :image, :alt, :rating, :rating_count,
                        :level, :length, :badge
                    )
                ");

                $sectionStmt->execute([
                    'course_id' => $courseId,
                    'title' => $title,
                    'provider' => $providerValue,
                    'category' => $category,
                    'image' => $image,
                    'alt' => $alt,
                    'rating' => $ratingValue,
                    'rating_count' => $ratingCountValue,
                    'level' => $level,
                    'length' => $lengthValue,
                    'badge' => $badgeValue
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
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<main class="admin-form">

    <h1>Add New Course</h1>
    <p>Enter the details of the new course below.</p>

    <?php if ($errors): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <label for="type">Course Section</label>
        <select name="type" id="type" required>
            <option value="">Select Section</option>
            <option value="ai" <?= $type === 'ai' ? 'selected' : '' ?>>AI Courses</option>
            <option value="google" <?= $type === 'google' ? 'selected' : '' ?>>Google Courses</option>
            <option value="trending" <?= $type === 'trending' ? 'selected' : '' ?>>Trending Courses</option>
        </select>

        <label for="title">Course Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>" required>

        <label for="provider">Company</label>
        <select name="provider" id="provider">
            <option value="">Select Provider (optional for AI)</option>

            <?php foreach ($providers as $p): ?>
                <option value="<?= (int)$p['provider_id'] ?>"
                    <?= (string)$provider === (string)$p['provider_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['provider_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="category">Category</label>
        <select name="category" id="category" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['category_id'] ?>"
                    <?= (string)$category === (string)$c['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="rating">Rating</label>
        <input type="number" id="rating" name="rating"
               min="0" max="5" step="0.1"
               value="<?= htmlspecialchars($rating) ?>">

        <label for="rating_count">Rating Count</label>
        <input type="number" id="rating_count" name="rating_count"
               min="0" step="1"
               value="<?= htmlspecialchars($rating_count) ?>">

        <label for="level">Course Level</label>
        <select id="level" name="level" required>
            <option value="">Select Level</option>
            <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
        </select>

        <label for="length">Duration (weeks)</label>
        <input type="number" id="length" name="length"
               min="1" value="<?= htmlspecialchars($length) ?>" required>

        <label for="image">Course Image Path</label>
        <input type="text" id="image" name="image"
               value="<?= htmlspecialchars($image) ?>" required>

        <label for="alt">Image Alt Text</label>
        <input type="text" id="alt" name="alt"
               value="<?= htmlspecialchars($alt) ?>">

        <label for="badge">Badge (optional)</label>
        <input type="text" id="badge" name="badge"
               value="<?= htmlspecialchars($badge) ?>">

        <div id="trending-field">

            <label for="trending_category">Trending Category</label>

            <select name="trending_category" id="trending_category">
                <option value="">Select Trending Category</option>

                <option value="Most Popular" <?= $trending_category === 'Most Popular' ? 'selected' : '' ?>>
                    Most Popular
                </option>

                <option value="Hot New Releases" <?= $trending_category === 'Hot New Releases' ? 'selected' : '' ?>>
                    Hot New Releases
                </option>

                <option value="In-Demand AI Skills" <?= $trending_category === 'In-Demand AI Skills' ? 'selected' : '' ?>>
                    In-Demand AI Skills
                </option>
            </select>

        </div>

        <button type="submit">Add Course</button>
        <a href="admin.php">Cancel</a>

    </form>

</main>

<script>
const typeSelect = document.getElementById('type');
const trendingField = document.getElementById('trending-field');
const trendingSelect = document.getElementById('trending_category');

function updateTrendingField() {
    const isTrending = typeSelect.value === 'trending';

    trendingField.style.display = isTrending ? 'block' : 'none';
    trendingSelect.required = isTrending;
}

typeSelect.addEventListener('change', updateTrendingField);
updateTrendingField();
</script>

</body>
</html>
