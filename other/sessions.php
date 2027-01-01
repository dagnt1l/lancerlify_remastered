<?php

// If there's user informations session
if (isset($_SESSION['user_informations'])) {
    // Set user informations session inside variable
    $userInformations = $_SESSION['user_informations'];

    if ($userInformations['role'] == 'banned' && basename($_SERVER['REQUEST_URI']) != 'banned.php' && basename($_SERVER['REQUEST_URI']) != 'logout.php') {
        // Redirect the user to band page
        header('location: banned.php');
        // Kill next process
        die();
    }

    // Get notifications from database
    $result = getQuery('SELECT id, user FROM notifications WHERE user = ? LIMIT 1;', 'all', true, (int) $userInformations['id']);
}

// If there's user fields session
if (isset($_SESSION['user_fields'])) {
    // User fields session
    $userFields = $_SESSION['user_fields'];
}
