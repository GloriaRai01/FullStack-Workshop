<?php

require_once 'session_config.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {

    header('Location: login-admin.php');
    exit;

}