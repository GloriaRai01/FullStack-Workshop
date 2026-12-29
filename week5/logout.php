<?php

require_once 'session_config.php';

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Remove the session cookie
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );

}

// Return to login page
header('Location: login.php');
exit;