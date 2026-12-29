<?php

require_once 'session_config.php';
require_once 'connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check empty fields
    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (strlen($username) > 50) {

        $error = 'Username must not exceed 50 characters.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            "SELECT id FROM wp_users WHERE username = ?"
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Register new user with normal user role
            $stmt = $pdo->prepare(
                "INSERT INTO wp_users (username, password, role)
                 VALUES (?, ?, 'user')"
            );

            $stmt->execute([
                $username,
                $hash
            ]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Coursera</title>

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
            <a href="login.php">Login</a>
        </div>
    </nav>
</header>

<main>

    <section class="register-section">

        <h2>Create Your Account</h2>

        <p>Join Coursera and start learning today.</p>

        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="register.php">

            <input
                type="text"
                name="username"
                placeholder="Username"
                maxlength="50"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </section>

</main>

<footer>
    <p>© 2026 Coursera Inc. All rights reserved.</p>
</footer>

</body>
</html>