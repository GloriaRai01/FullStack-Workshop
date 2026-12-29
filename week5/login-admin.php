<?php

require_once 'session_config.php';
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find administrator account only
    $stmt = $pdo->prepare(
        "SELECT * FROM wp_users
         WHERE username = ? AND role = 'admin'"
    );

    $stmt->execute([$username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify administrator password
    if (
        $admin &&
        password_verify($password, $admin['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'];

        // Redirect to admin dashboard
        header('Location: admin.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';

    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Coursera</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>
    <nav>
        <div class="nav-left">
            <a href="index.php">
                <img src="media/logo.png" class="logo" alt="Coursera logo">
            </a>
        </div>

        <div class="nav-icons">
            <a href="login.php">User Login</a>
        </div>
    </nav>
</header>

<main>

    <section class="login-section">

        <h2>Administrator Login</h2>

        <p>Login to access the Coursera administration dashboard.</p>

        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login-admin.php">

            <input
                type="text"
                name="username"
                placeholder="Admin Username"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Admin Password"
                required
            >

            <button type="submit">
                Admin Login
            </button>

        </form>

        <p>
            Not an administrator?
            <a href="login.php">User Login</a>
        </p>

    </section>

</main>

<footer>
    <p>© 2026 Coursera Inc. All rights reserved.</p>
</footer>

</body>
</html>