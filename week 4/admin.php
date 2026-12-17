<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Retrieve courses with provider and category information
$stmt = $pdo->prepare(
    "SELECT
        c.course_id,
        c.course_title,
        c.course_image,
        c.image_alt,
        c.rating,
        c.difficulty_level,
        c.duration_weeks,
        c.badge,

        p.provider_name,
        p.provider_logo,
        p.logo_alt,

        cat.category_name

    FROM wp_courses c

    LEFT JOIN wp_providers p
        ON c.provider_id = p.provider_id

    LEFT JOIN wp_categories cat
        ON c.category_id = cat.category_id

    ORDER BY c.course_id DESC"
);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Courses | Coursera</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <nav>

        <div class="nav-left">

            <a href="index.php">
                <img
                    src="media/logo.png"
                    class="logo"
                    alt="Coursera logo"
                >
            </a>

            <ul class="nav-links">

                <li>
                    <a href="index.php">Explore</a>
                </li>

                <li>
                    <a href="index.php#discount-offers">Offers</a>
                </li>

                <li>
                    <a href="index.php#Resources">Resources</a>
                </li>

            </ul>

        </div>

    </nav>

</header>


<main>

    <section class="admin-container">

        <h2 class="admin-heading">
            Manage Courses
        </h2>

        <p class="admin-subtitle">
            Add, edit and manage the courses displayed on your website.
        </p>


        <div class="admin-course-grid">

            <!-- Add New Course Card -->

            <a href="add.php" class="add-course-card">

                <div class="add-icon">+</div>

                <h3>Add a New Course</h3>

                <p>Create another course</p>

            </a>


            <!-- Display Existing Courses -->

            <?php foreach ($courses as $course): ?>

                <article class="admin-card">

                    <!-- Course Image -->

                    <?php if (!empty($course['course_image'])): ?>

                        <img
                            src="<?= htmlspecialchars($course['course_image']) ?>"
                            alt="<?= htmlspecialchars($course['image_alt'] ?? $course['course_title']) ?>"
                        >

                    <?php else: ?>

                        <div class="admin-image-placeholder">
                            No image available
                        </div>

                    <?php endif; ?>


                    <div class="admin-card-content">

                        <!-- Course Title -->

                        <h3>
                            <?= htmlspecialchars($course['course_title']) ?>
                        </h3>


                        <!-- Provider Information -->

                        <p>
                            <strong>Provider:</strong>

                            <?= htmlspecialchars($course['provider_name'] ?? 'Not specified') ?>
                        </p>

                        <?php if (!empty($course['provider_logo'])): ?>

                            <img
                                src="<?= htmlspecialchars($course['provider_logo']) ?>"
                                alt="<?= htmlspecialchars($course['logo_alt'] ?? 'Provider logo') ?>"
                                class="company-logo"
                            >

                        <?php endif; ?>


                        <!-- Category -->

                        <p>
                            <strong>Category:</strong>

                            <?= htmlspecialchars($course['category_name'] ?? 'Not specified') ?>
                        </p>


                        <!-- Difficulty Level -->

                        <p>
                            <strong>Level:</strong>

                            <?= htmlspecialchars($course['difficulty_level'] ?? 'N/A') ?>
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

                                <?= htmlspecialchars($course['badge']) ?>
                            </p>

                        <?php endif; ?>


                        <!-- Edit and Delete Buttons -->

                        <div class="admin-card-actions">

                            <a
                                href="edit.php?id=<?= (int)$course['course_id'] ?>"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?= (int)$course['course_id'] ?>"
                                class="delete-btn"
                            >
                                Delete
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>


        </div>

    </section>

</main>


<footer>

    <p>© 2026 Coursera Inc. All rights reserved.</p>

</footer>

</body>

</html>
