
<?php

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

</body>

</html>
