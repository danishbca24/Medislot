<?php
/**
 * logout.php - Destroys session and redirects to login
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Destroy the session
session_start();
session_unset();
session_destroy();

// Redirect with success message (stored in new session)
session_start();
flashMessage('success', 'You have been logged out successfully.');
redirect(BASE_URL . '/login.php');
