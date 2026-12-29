<?php

require_once 'session_config.php';
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM wp_users WHERE username = ? AND role = 'user'"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        $user &&
        password_verify($password, $user['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header('Location: index.php');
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

    <title>Login | Coursera</title>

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
            <a href="register.php">Register</a>
        </div>
    </nav>
</header>

<main>

    <section class="login-section">

        <h2>Welcome Back</h2>

        <p>Login to continue your learning journey.</p>

        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

        <p>
            Administrator?
            <a href="login-admin.php">Admin Login</a>
        </p>

    </section>

</main>

<footer>
    <p>© 2026 Coursera Inc. All rights reserved.</p>
</footer>

</body>
</html>